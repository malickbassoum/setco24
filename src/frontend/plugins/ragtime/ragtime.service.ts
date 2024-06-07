import { Injectable } from '@angular/core';
import { BehaviorSubject, Subject } from 'rxjs';

@Injectable({
    providedIn: 'root',
})
export class RagtimeService {
    private resId: string | null = null;
    
    private closeSidenavSubject = new Subject<void>();
    closeSidenav$ = this.closeSidenavSubject.asObservable();
  
    closeSidenav() {
        console.debug('2-this.closeSidenavSubject.next()');
        this.closeSidenavSubject.next();
    }

    private logoVisibilitySubject = new BehaviorSubject<boolean>(false);
    logoVisibility$ = this.logoVisibilitySubject.asObservable();
  
    showLogo() {
        this.logoVisibilitySubject.next(true);
    }
  
    hideLogo() {
        this.logoVisibilitySubject.next(false);
    }

    setResId(resId: string): void {
        this.resId = resId;
    }

    getResId(): string | null {
        return this.resId;
    }

    clearResId(): void {
        this.resId = null;
    }
}
