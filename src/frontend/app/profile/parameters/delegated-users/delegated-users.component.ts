import { HttpClient } from '@angular/common/http';
import { Component } from '@angular/core';
import { FunctionsService } from '@service/functions.service';
import { HeaderService } from '@service/header.service';
import { NotificationService } from '@service/notification/notification.service';
import { catchError, of, tap } from 'rxjs';

@Component({
    selector: 'app-delegated-users',
    templateUrl: './delegated-users.component.html',
    styleUrls: ['./delegated-users.component.scss']
})
export class DelegatedUsersComponent {

    delegatedUsers: { id: number, fullName: string, checked: boolean }[] = [];

    constructor(
        public functions: FunctionsService,
        public headerService: HeaderService,
        private notifications: NotificationService,
        private http: HttpClient
    ) {}

    allSelected(): boolean {
        return this.delegatedUsers.every((user: { checked: boolean}) => user.checked);
    }

    toggleAll(): void {
        if (this.allSelected()) {
            this.delegatedUsers.forEach((user: { checked: boolean }) => {
                user.checked = false;
            });
        } else {
            this.delegatedUsers.forEach((user: { checked: boolean }) => {
                user.checked = true;
            });
        }
    }

    oneOrMoreSelected(): boolean {
        return this.delegatedUsers.some((user: { checked: boolean }) => user.checked) && this.delegatedUsers.filter((user: { checked: boolean }) => user.checked).length < this.delegatedUsers.length;
    }

    getDisabledItems(): number[] {
        return [this.headerService.user.id].concat(this.delegatedUsers.filter((user) => user.checked).map((user) => user.id));
    }

    addUser(user: { serialId: number, idToDisplay: string }) {
        this.http.put(`../rest/users/${this.headerService.user.id}/signatorySubstitute`,
            {
                originalOwner: this.headerService.user.id,
                destUser: user.serialId
            } ).pipe(
            tap(() => {
                this.delegatedUsers.push({
                    id: user.serialId,
                    fullName: user.idToDisplay,
                    checked: false
                });
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    removeUser(selectedUser: { id: number, fullName: string, checked: boolean } = null): void {
        let usersIds: number[] = [];
        if (selectedUser !== null) {
            usersIds = [selectedUser.id];
        } else {
            usersIds = this.delegatedUsers.filter((user) => user.checked).map((user) => user.id);
        }
        this.http.delete(`../rest/users/${this.headerService.user.id}/signatorySubstitute`,
            { body: {
                originalOwner: this.headerService.user.id,
                destUsers: usersIds
            } }).pipe(
            tap(() => {
                if (!this.functions.empty(selectedUser)) {
                    const index: number = this.delegatedUsers.indexOf(selectedUser);
                    if (index !== -1) {
                        this.delegatedUsers.splice(index, 1);
                    }
                } else {
                    this.delegatedUsers.forEach((user: { checked: boolean }, index: number) => {
                        if (user.checked) {
                            this.delegatedUsers.splice(index, 1);
                        }
                    });
                }
            }),
            catchError((err: any) => {
                this.notifications.handleSoftErrors(err);
                return of(false);
            })
        ).subscribe();
    }

    atLeastOneDelegated(): boolean {
        return this.delegatedUsers.filter((user) => user.checked).length >= 1;
    }
}
