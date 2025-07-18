import { ComponentFixture, TestBed } from '@angular/core/testing';
import {
    SignatureProfileComponent
} from '@appRoot/administration/goodflag/signature-profile/signature-profile.component';

describe('SignatureProfileComponent', () => {
    let component: SignatureProfileComponent;
    let fixture: ComponentFixture<SignatureProfileComponent>;

    beforeEach(() => {
        TestBed.configureTestingModule({
            declarations: [SignatureProfileComponent]
        });
        fixture = TestBed.createComponent(SignatureProfileComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
