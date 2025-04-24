import { Component, OnDestroy, OnInit } from '@angular/core';
import { MatLegacyDialog as MatDialog } from '@angular/material/legacy-dialog';
import { HttpClient } from '@angular/common/http';
import { ActivatedRoute, Router } from '@angular/router';
import { FormControl, UntypedFormGroup, Validators } from '@angular/forms';
import { catchError, tap } from 'rxjs/operators';
import { AuthService } from '@service/auth.service';
import { NotificationService } from '@service/notification/notification.service';
import { environment } from '@environments/environment';
import { lastValueFrom, of, Subscription } from 'rxjs';
import { HeaderService } from '@service/header.service';
import { FunctionsService } from '@service/functions.service';
import { TimeLimitPipe } from '@plugins/timeLimit.pipe';
import { TranslateService } from '@ngx-translate/core';
import { LocalStorageService } from '@service/local-storage.service';
import { SignatureBookService } from "@appRoot/signatureBook/signature-book.service";
import { PluginManagerService } from "@service/plugin-manager.service";
import { SessionStorageService } from "@service/session-storage.service";

@Component({
    templateUrl: 'login.component.html',
    styleUrls: ['login.component.scss'],
    providers: [TimeLimitPipe]
})
export class LoginComponent implements OnInit, OnDestroy {
    loginForm: UntypedFormGroup;

    loading: boolean = false;
    showForm: boolean = true;
    environment: any;
    applicationName: string = '';
    loginMessage: string = '';
    hidePassword: boolean = true;

    private queryParamsSubscription: Subscription;

    constructor(
        public translate: TranslateService,
        public router: Router,
        public authService: AuthService,
        public dialog: MatDialog,
        private http: HttpClient,
        private headerService: HeaderService,
        private localStorage: LocalStorageService,
        private functionsService: FunctionsService,
        private notify: NotificationService,
        private timeLimit: TimeLimitPipe,
        private signatureBookService: SignatureBookService,
        private pluginManagerService: PluginManagerService,
        private sessionStorage: SessionStorageService,
        private _activatedRoute: ActivatedRoute
    ) {
        this.loginForm = new UntypedFormGroup({
            login: new FormControl(null, Validators.required),
            password: new FormControl(null, Validators.required)
        });
    }

    async ngOnInit(): Promise<void> {

        this.headerService.hideSideBar = true;

        this.environment = environment;
        this.initConnection();
    }

    ngOnDestroy(): void {
        if (this.queryParamsSubscription) {
            this.queryParamsSubscription.unsubscribe();
        }
    }

    onSubmit(ssoToken = null) {
        this.loading = true;

        let url = '../rest/authenticate';

        if (ssoToken !== null) {
            url += ssoToken;
        }

        const body: {
            login: string,
            password: string,
            mode?: string,
            code?: string,
            nonce?: string,
            state?: string
        } = {
            login: this.loginForm.get('login').value,
            password: this.loginForm.get('password').value,
            mode: '',
            code: '',
            nonce: '',
            state: ''
        }

        if (!this.functionsService.empty(this.sessionStorage.get('maarch_proconnect_code'))) {
            body.mode = 'proconnect';
            body.code = this.sessionStorage.get('maarch_proconnect_code');
            body.nonce = this.sessionStorage.get('maarch_proconnect_nonce');
            body.state = this.sessionStorage.get('maarch_proconnect_state');

            delete body.login;
            delete body.password;
        } else {
            delete body.mode;
            delete body.code;
            delete body.nonce;
            delete body.state;
        }

        this.http.post(url, body, { observe: 'response' }).pipe(
            tap(async (data: any) => {
                this.localStorage.resetLocal();
                this.authService.saveTokens(data.headers.get('Token'), data.headers.get('Refresh-Token'));
                if (this.sessionStorage.get('maarch_proconnect_code') && this.isProConnectEnabled()) {
                    this.localStorage.save('Proconnect-idToken', data.headers.get('Proconnect-idToken'));
                }
                await lastValueFrom(this.authService.getCurrentUserInfo());
                await this.signatureBookService.getInternalSignatureBookConfig();
                await this.pluginManagerService.fetchPlugins()
                if (this.authService.getCachedUrl()) {
                    this.router.navigateByUrl(this.authService.getCachedUrl());
                    this.authService.cleanCachedUrl();
                } else if (!this.functionsService.empty(this.authService.getToken()?.split('.')[1]) && !this.functionsService.empty(this.authService.getUrl(JSON.parse(atob(data.headers.get('Token').split('.')[1])).user.id))) {
                    this.router.navigate([this.authService.getUrl(JSON.parse(atob(data.headers.get('Token').split('.')[1])).user.id)]);
                } else {
                    this.router.navigate(['/home']);
                }
            }),
            catchError((err: any) => {
                this.loading = false;
                if (err.error.errors === 'Authentication Failed') {
                    this.notify.error(this.translate.instant('lang.wrongLoginPassword'));
                } else if (err.error.errors === 'Account Locked') {
                    this.notify.error(this.translate.instant('lang.accountLocked') + ' ' + this.timeLimit.transform(err.error.date));
                } else if (this.authService.authMode === 'sso' && err.error.errors === 'Authentication Failed : login not present in header' && !this.functionsService.empty(this.authService.authUri)) {
                    window.location.href = this.authService.authUri;
                } else if (this.authService.authMode === 'azure_saml' && err.error.errors === 'Authentication Failed : not logged') {
                    window.location.href = err.error.authUri;
                } else {
                    this.notify.handleSoftErrors(err);
                }
                return of(false);
            })
        ).subscribe();
    }

    /**
     * Initializes the connection process based on the authentication mode configured in the application.
     *
     * Depending on the authentication mode, this method:
     * - Disables the login form and adjusts its validators.
     * - Handles SSO, Azure SAML, CAS, Keycloak, or ProConnect authentication.
     * - Processes tokens or redirects appropriately based on the detected authentication flow.
     *
     * @return {void} No return value. Executes the connection initialization logic.
     */
    initConnection(): void {
        if (['sso', 'azure_saml'].indexOf(this.authService.authMode) > -1) {
            this.loginForm.disable();
            this.loginForm.setValidators(null);
            this.onSubmit();
        } else if (['cas', 'keycloak'].indexOf(this.authService.authMode) > -1) {
            this.loginForm.disable();
            this.loginForm.setValidators(null);
            const regexCas = /ticket=[.]*/g;
            const regexKeycloak = /code=[.]*/g;
            if (window.location.search.match(regexCas) !== null || window.location.search.match(regexKeycloak) !== null) {
                const ssoToken = window.location.search.substring(1, window.location.search.length);

                const regexKeycloakState = /state=[.]*/g;
                if (ssoToken.match(regexKeycloakState) !== null) {
                    const params = new URLSearchParams(window.location.search.substring(1));
                    const keycloakState = this.localStorage.get('keycloakState');
                    const paramState = params.get('state');

                    this.localStorage.save('keycloakState', null);

                    if (keycloakState !== paramState && keycloakState !== null) {
                        window.location.href = this.authService.authUri;

                        return;
                    }
                }

                window.history.replaceState({}, document.title, window.location.pathname + window.location.hash);
                this.onSubmit(`?${ssoToken}`);
            } else {
                window.location.href = this.authService.authUri;

            }
        } else if (this.sessionStorage.get('maarch_proconnect_state') && this.isProConnectEnabled()) {
            const regexCodeProconnect: RegExp = /code=[.]*/g;
            const regexStateProconnect: RegExp = /state=[.]*/g;
            if (window.location.search.match(regexCodeProconnect) !== null && window.location.search.match(regexStateProconnect) !== null) {
                const params = new URLSearchParams(window.location.search.substring(1));
                if (this.sessionStorage.get('maarch_proconnect_state') === params.get('state')) {
                    this.sessionStorage.save('maarch_proconnect_code', params.get('code'));
                    this.onSubmit(null);
                }
            }
        }
    }

    goTo(route: string): void {
        if (this.authService.mailServerOnline) {
            this.router.navigate([route]);
        } else {
            this.notify.error(this.translate.instant('lang.mailServerOffline'));
        }
    }

    isProConnectEnabled(): boolean {
        return this.authService.proConnectConfig.enabled;
    }

    isStandardAuthMode(): boolean {
        return ['cas', 'keycloak', 'sso', 'azure_saml'].indexOf(this.authService.authMode) === -1;
    }

    /**
     * Redirects the user to the ProConnect authorization endpoint with the required parameters for authentication.
     * This method generates unique `state` and `nonce` values to prevent replay attacks, saves them in session storage,
     * and then constructs the authorization URL with the specified parameters. If previous state, nonce, or code values
     * exist in session storage, they are cleared before saving new ones. Finally, the user is redirected to the generated URL.
     *
     * @return {void} Nothing is returned as this method performs a redirection.
     */
    redirectToProConnect(): void {
        this.loading = true;
        const state: string = this.generateRandomBase64String(32);
        const nonce: string = this.generateRandomBase64String(32);

        if (!this.functionsService.empty(this.sessionStorage.get('maarch_proconnect_state'))) {
            this.sessionStorage.remove('maarch_proconnect_state');
        }

        if (!this.functionsService.empty(this.sessionStorage.get('maarch_proconnect_nonce'))) {
            this.sessionStorage.remove('maarch_proconnect_nonce');
        }

        if (!this.functionsService.empty(this.sessionStorage.get('maarch_proconnect_code'))) {
            this.sessionStorage.remove('maarch_proconnect_code');
        }

        this.sessionStorage.save('maarch_proconnect_state', state);
        this.sessionStorage.save('maarch_proconnect_nonce', nonce);

        const baseUrl: string = `${this.authService.proConnectConfig.url}/api/v2/authorize`;
        const params: URLSearchParams = new URLSearchParams();

        params.append('nonce', nonce);
        params.append('state', state);
        params.append('redirect_uri', encodeURI(this.authService.proConnectConfig.redirect_uri));
        params.append('scope', this.authService.proConnectConfig.scope);
        params.append('client_id', this.authService.proConnectConfig.clientId);
        params.append('response_type', 'code');

        window.location.href = `${baseUrl}?${params.toString()}`;
    }

    /**
     * Generates a random Base64 URL-safe string of the specified length.
     *
     * @param {number} length - The length of the random string to be generated.
     * @return {string} A random Base64 URL-safe encoded string.
     */
    private generateRandomBase64String(length: number): string {
        const array: Uint8Array = new Uint8Array(length);
        crypto.getRandomValues(array);
        return btoa(String.fromCharCode(...array))
            .replace(/\+/g, '-')
            .replace(/\//g, '_')
            .replace(/=/g, '');
    }
}
