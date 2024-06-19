import { Component, Inject } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { MAT_LEGACY_DIALOG_DATA as MAT_DIALOG_DATA, MatLegacyDialogRef as MatDialogRef } from '@angular/material/legacy-dialog';

@Component({
    templateUrl: 'editor-manager-modal.component.html',
    styleUrls: ['editor-manager-modal.component.scss'],
})
export class EditorManagerModalComponent {

    title: string = '';

    constructor(
        public translate: TranslateService,
        public dialogRef: MatDialogRef<EditorManagerModalComponent>,
        @Inject(MAT_DIALOG_DATA) public data: any
    ) { }

    closeModal(id: string) {
        this.dialogRef.close(id);
    }
}
