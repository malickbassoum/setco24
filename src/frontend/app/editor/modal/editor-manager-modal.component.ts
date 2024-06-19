import { Component, Inject } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import {
    MAT_LEGACY_DIALOG_DATA as MAT_DIALOG_DATA,
    MatLegacyDialog as MatDialog,
    MatLegacyDialogRef as MatDialogRef
} from '@angular/material/legacy-dialog';
import { ConfirmComponent } from "@plugins/modal/confirm.component";
import { filter, tap } from "rxjs/operators";

@Component({
    templateUrl: 'editor-manager-modal.component.html',
    styleUrls: ['editor-manager-modal.component.scss'],
})
export class EditorManagerModalComponent {

    title: string = '';

    constructor(
        public translate: TranslateService,
        public dialog: MatDialog,
        public dialogRef: MatDialogRef<EditorManagerModalComponent>,
        @Inject(MAT_DIALOG_DATA) public data: any
    ) { }

    closeModal(id: string) {
        this.dialogRef.close(id);
    }

    closeModalWithConfirm(id: string) {
        const dialogRef: MatDialogRef<ConfirmComponent, any> = this.dialog.open(ConfirmComponent, { panelClass: 'maarch-modal', autoFocus: false, disableClose: true, data: { title: this.translate.instant('lang.close'), msg: this.translate.instant('lang.closeEditorQuestion') } });

        dialogRef.afterClosed().pipe(
            filter((data: string) => data === 'ok'),
            tap(() => {
                this.closeModal(id);
            })
        ).subscribe();
    }
}
