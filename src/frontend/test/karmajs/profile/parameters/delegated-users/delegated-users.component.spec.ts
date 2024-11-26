import { ComponentFixture, TestBed } from '@angular/core/testing';
import { DelegatedUsersComponent } from '@appRoot/profile/parameters/delegated-users/delegated-users.component';

describe('DelegatedUsersComponent', () => {
    let component: DelegatedUsersComponent;
    let fixture: ComponentFixture<DelegatedUsersComponent>;

    beforeEach(() => {
        TestBed.configureTestingModule({
            declarations: [DelegatedUsersComponent]
        });
        fixture = TestBed.createComponent(DelegatedUsersComponent);
        component = fixture.componentInstance;
        fixture.detectChanges();
    });

    it('should create', () => {
        expect(component).toBeTruthy();
    });
});
