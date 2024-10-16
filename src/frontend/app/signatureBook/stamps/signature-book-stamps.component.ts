import { HttpClient } from '@angular/common/http';
import { Component, EventEmitter, Input, OnInit, Output } from '@angular/core';
import { ActionsService } from '@appRoot/actions/actions.service';
import { UserStampInterface } from '@models/user-stamp.model';
import { HeaderService } from '@service/header.service';
import { NotificationService } from '@service/notification/notification.service';
import { catchError, map, of, tap } from 'rxjs';
import { SignatureBookService } from '../signature-book.service';

@Component({
    selector: 'app-maarch-sb-stamps',
    templateUrl: 'signature-book-stamps.component.html',
    styleUrls: ['signature-book-stamps.component.scss'],
})
export class SignatureBookStampsComponent implements OnInit {

    @Input() userId: number;

    @Output() stampsLoaded: EventEmitter<UserStampInterface> = new EventEmitter();

    loading: boolean = true;

    constructor(
        public http: HttpClient,
        public signatureBookService: SignatureBookService,
        public headerService: HeaderService,
        private notificationService: NotificationService,
        private actionsService: ActionsService
    ) {}

    async ngOnInit(): Promise<void> {
        await this.getUserSignatures();
    }

    getUserSignatures() {
        /*
        * In case of delegation
        * set the delegated user id
        */
        const userId: number = this.headerService.user.id === this.userId ? this.userId : this.headerService.user.id;
        return new Promise<boolean>((resolve) => {
            this.http.get<UserStampInterface[]>(`../rest/users/${userId}/visaSignatures`).pipe(
                map((signatures: any) => {
                    const stamps : UserStampInterface[] = signatures.map((sign: any) => {
                        return {
                            id: sign.id,
                            userId: sign.user_serial_id,
                            title: sign.signature_label,
                            contentUrl : `../rest/users/${userId}/signatures/${sign.id}/content`
                        }
                    });
                    return stamps;
                }),
                tap((stamps: UserStampInterface[]) => {
                    this.signatureBookService.userStamps = stamps
                    this.stampsLoaded.emit(this.signatureBookService.userStamps[0] ?? null);
                    resolve(true);
                }),
                catchError((err: any) => {
                    this.notificationService.handleSoftErrors(err);
                    return of(false);
                })
            ).subscribe();
        })
    }

    signWithStamp(stamp: UserStampInterface) {
        this.actionsService.emitActionWithData({
            id: 'selectedStamp',
            data: stamp
        });
    }
}
