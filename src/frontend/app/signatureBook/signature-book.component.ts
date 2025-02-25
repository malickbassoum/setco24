import { Component, HostListener, OnDestroy, ViewChild } from '@angular/core';
import { ActionsService } from '@appRoot/actions/actions.service';
import { HttpClient } from '@angular/common/http';
import { ActivatedRoute, Router } from '@angular/router';
import { NotificationService } from '@service/notification/notification.service';
import { filter, tap, catchError, of, map, finalize } from 'rxjs';
import { Subscription } from 'rxjs';
import { MatDrawer } from '@angular/material/sidenav';
import { Attachment } from '@models/attachment.model';
import { MessageActionInterface } from '@models/actions.model';
import { SignatureBookService } from './signature-book.service';
import { ResourcesListComponent } from './resourcesList/resources-list.component';
import { TranslateService } from '@ngx-translate/core';
import { FunctionsService } from '@service/functions.service';
import { UserStampInterface } from '@models/user-stamp.model';
import { SelectedAttachment, SignatureBookDataReturnInterface } from "@models/signature-book.model";
import { SignatureBookActionsComponent } from "@appRoot/signatureBook/actions/signature-book-actions.component";
import { MaarchSbContentComponent } from '@appRoot/signatureBook/content/signature-book-content.component';
import { mapAttachment } from './signature-book.utils';
import { MaarchSbTabsComponent } from './tabs/signature-book-tabs.component';

@Component({
    templateUrl: 'signature-book.component.html',
    styleUrls: ['signature-book.component.scss']
})
export class SignatureBookComponent implements OnDestroy {

    @ViewChild('drawerStamps', { static: true }) stampsPanel: MatDrawer;
    @ViewChild('drawerResList', { static: false }) drawerResList: MatDrawer;
    @ViewChild('resourcesList', { static: false }) resourcesList: ResourcesListComponent;
    @ViewChild('actionsList', { static: false }) actionsList: SignatureBookActionsComponent;
    @ViewChild('signatureBookContent', { static: false }) signatureBookContent: MaarchSbContentComponent;
    @ViewChild('maarchSbTabsLeft', { static: false }) maarchSbTabsLeft: MaarchSbTabsComponent;

    loadingAttachments: boolean = true;
    loadingDocsToSign: boolean = true;
    loading: boolean = true;

    resId: number = 0;
    basketId: number;
    groupId: number;
    userId: number;

    attachments: Attachment[] = [];
    docsToSign: Attachment[] = [];

    subscription: Subscription;
    defaultUserStamp: UserStampInterface;

    processActionSubscription: Subscription;

    canGoToNext: boolean = false;
    canGoToPrevious: boolean = false;
    hidePanel: boolean = true;

    constructor(
        public http: HttpClient,
        public signatureBookService: SignatureBookService,
        public translate: TranslateService,
        public functions: FunctionsService,
        private route: ActivatedRoute,
        private router: Router,
        private notify: NotificationService,
        private actionsService: ActionsService,
    ) {

        this.initParams();

        this.subscription = this.actionsService.catchActionWithData().pipe(
            filter((data: MessageActionInterface) => data.id === 'selectedStamp'),
            tap(() => {
                this.stampsPanel?.close();
            })
        ).subscribe();

        // Event after process action
        this.processActionSubscription = this.actionsService.catchAction().subscribe(() => {
            this.processAfterAction();
        });
    }

    @HostListener('window:unload', [ '$event' ])
    async unloadHandler(): Promise<void> {
        this.unlockResource();
        this.signatureBookService.resetSelection();
    }

    initParams(): void {
        this.route.params.subscribe(async params => {
            this.resetValues();

            this.resId = parseInt(params['resId']);
            this.basketId = parseInt(params['basketId']);
            this.groupId = parseInt(params['groupId']);
            this.userId = parseInt(params['userId']);

            if (!this.signatureBookService.config.isNewInternalParaph) {
                this.router.navigate([`/signatureBook/users/${this.userId}/groups/${this.groupId}/baskets/${this.basketId}/resources/${this.resId}`]);
                return;
            }

            if (this.resId !== undefined) {
                this.actionsService.lockResource(this.userId, this.groupId, this.basketId, [this.resId]);
                this.setNextPrev();
                await this.initDocuments();
            } else {
                this.router.navigate(['/home']);
            }
        });
    }

    setNextPrev() {
        const index: number = this.signatureBookService.resourcesListIds.indexOf(this.resId);
        this.canGoToNext = this.signatureBookService.resourcesListIds[index + 1] !== undefined;
        this.canGoToPrevious = this.signatureBookService.resourcesListIds[index - 1] !== undefined;
    }

    resetValues(): void {
        this.loading = true;
        this.loadingDocsToSign = true;
        this.loadingAttachments = true;

        this.attachments = [];
        this.signatureBookService.docsToSign = [];

        this.subscription?.unsubscribe();
    }

    async initDocuments(event = null): Promise<void>{
        await this.signatureBookService.initDocuments(this.userId, this.groupId, this.basketId, this.resId).then((data: SignatureBookDataReturnInterface) => {
            this.signatureBookService.canUpdateResources = data.canUpdateResources;
            this.signatureBookService.canAddAttachments = data.canAddAttachments;

            this.signatureBookService.selectedAttachment = new SelectedAttachment();
            this.signatureBookService.selectedDocToSign = new SelectedAttachment();

            this.signatureBookService.getCurrentUserIndex(this.resId);

            this.signatureBookService.toolBarActive = data.resourcesAttached.length === 0;
            this.signatureBookService.docsToSign = data.resourcesToSign;

            this.signatureBookService.resourcesAttached = data.resourcesAttached;
            this.attachments = data.resourcesAttached;

            if (event === 'fetchVersions' && this.signatureBookContent?.position === 'right') {
                this.signatureBookContent?.fetchDocumentVersions();
            }

            this.loadingAttachments = false;
            this.loadingDocsToSign = false;
            this.loading = false;
        });
    }

    async processAfterAction() {
        if (this.canGoToNext) {
            this.goToNextUnlockedResource();
        } else {
            this.backToBasket();
        }
    }

    backToBasket(): void {
        const path = '/basketList/users/' + this.userId + '/groups/' + this.groupId + '/baskets/' + this.basketId;
        this.router.navigate([path]);
    }

    ngOnDestroy(): void {
        // unsubscribe to ensure no memory leaks
        this.subscription.unsubscribe();
        this.processActionSubscription.unsubscribe();
        this.unlockResource();
        this.signatureBookService.resetSelection();
        this.signatureBookService.docsToSignWithStamps = [];
    }

    async unlockResource(): Promise<void> {
        const path = '/basketList/users/' + this.userId + '/groups/' + this.groupId + '/baskets/' + this.basketId;
        this.actionsService.stopRefreshResourceLock();
        await this.actionsService.unlockResource(this.userId, this.groupId, this.basketId, [this.resId], path);
    }

    openResListPanel() {
        setTimeout(() => {
            this.drawerResList.open();
        }, 300);
    }

    showPanelContent() {
        this.resourcesList.initViewPort();
    }

    docsToSignUpdated(updatedDocsToSign: Attachment[]): void {
        this.docsToSign = updatedDocsToSign;
    }

    onRefreshVisaWorkflow(): void {
        this.actionsList.getBasketGroupActions();
    }

    goToNextUnlockedResource(): void {
        const index: number = this.signatureBookService.resourcesListIds.indexOf(this.resId);
        const c: number = this.signatureBookService.resourcesListIds.length;

        const tabRemainResources: number[] = [];
        for (let i = index + 1; i < c; i++) {
            tabRemainResources.push(this.signatureBookService.resourcesListIds[i]);
        }
        this.http.put(`../rest/resourcesList/users/${this.userId}/groups/${this.groupId}/baskets/${this.basketId}/locked`, { resources: tabRemainResources }).pipe(
            tap((data: any) => {
                let nextResId: number = -1;
                for (let j= 0; j < tabRemainResources.length; j++) {
                    if (data.resourcesToProcess.includes(tabRemainResources[j])) {
                        nextResId = tabRemainResources[j];
                        break;
                    }
                }

                if (nextResId !== -1) {
                    const path: string = `/signatureBookNew/users/${this.userId}/groups/${this.groupId}/baskets/${this.basketId}/resources/${nextResId}`;
                    this.router.navigate([path]);
                } else {
                    this.backToBasket();
                }
            }),
            catchError((err: any) => {
                this.notify.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    refreshAttachments(attachments: { resId: number, signable: boolean}[]) {
        this.loading = true;
        const signableAttachments = attachments.filter((attachment) => attachment.signable);
        const nonSignableAttachments = attachments.filter((attachment) => !attachment.signable);
        return new Promise((resolve) => {
            this.http.get(`../rest/signatureBook/users/${this.userId}/groups/${this.groupId}/baskets/${this.basketId}/resources/${this.resId}`).pipe(
                map((data: any) => {
                    const signableAttachmentsResId: number[] = signableAttachments.map((attachment: { resId: number }) => attachment.resId)
                    const nonSignableAttachmentsResId: number[] = nonSignableAttachments.map((attachment: { resId: number }) => attachment.resId)

                    const resourcesToSign: Attachment[] = data?.resourcesToSign.filter((resource: Attachment) =>
                        signableAttachmentsResId.indexOf(resource.resId) > -1
                    ).map(mapAttachment) ?? [];

                    const resourcesAttached: Attachment[] = data?.resourcesAttached.filter((resource: Attachment) =>
                        nonSignableAttachmentsResId.indexOf(resource.resId) > -1
                    ).map(mapAttachment) ?? [];

                    resourcesToSign.forEach((attachment: Attachment) => {
                        attachment.stamps = [];
                    }
                    );

                    return { resourcesToSign, resourcesAttached };
                }),
                tap((data: { resourcesToSign: Attachment[], resourcesAttached: Attachment[] }) => {
                    const isEmpty: boolean = JSON.parse(JSON.stringify(this.signatureBookService.docsToSign.length === 0));
                    data.resourcesToSign.forEach((doc: Attachment) => {
                        if (this.signatureBookService.docsToSign.findIndex((docToSign: Attachment) => docToSign.resId === doc.resId) === -1) {
                            this.signatureBookService.docsToSign.push(doc);
                        }
                    });

                    data.resourcesAttached.forEach((doc: Attachment) => {
                        if (this.attachments.findIndex((attachment: Attachment) => attachment.resId === doc.resId) === -1) {
                            this.attachments.push(doc);
                        }
                    });

                    this.signatureBookService.resourcesAttached = this.attachments;

                    if (isEmpty) {
                        this.signatureBookService.selectedDocToSign.index = 0;
                        this.signatureBookService.selectedDocToSign.attachment = this.signatureBookService.docsToSign[0];
                        this.actionsService.emitActionWithData({
                            id: 'attachmentSelected',
                            data: {
                                attachment: this.signatureBookService.docsToSign[0],
                                position: 'right',
                                resIndex: 0
                            },
                        });
                    }

                    resolve(data);
                }),
                finalize(() => {
                    this.loading = false;
                    this.maarchSbTabsLeft.selectedId = null;
                }),
                catchError((err: any) => {
                    this.notify.handleSoftErrors(err);
                    this.loading = false;
                    resolve(null);
                    return of(false);
                })
            ).subscribe();
        });
    }

    deleteAttachedAttachment(resId: number): void {
        this.loading = true;
        this.signatureBookService.deleteResourcesAttached(resId);
        this.loading = false;
    }
}
