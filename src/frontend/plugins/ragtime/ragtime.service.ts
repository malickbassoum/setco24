import { Injectable } from '@angular/core';
import { NavigationEnd, Router } from "@angular/router";

@Injectable({
    providedIn: 'root',
})
export class RagtimeService {
    private resId: string | null = null;

    showLogo = false;

    constructor(
        private router: Router
    ) {
        this.router.events.subscribe((val) => {
            if (val instanceof NavigationEnd) {
                if (val.url.includes('/signatureBookNew/users/') || val.url.includes('/signatureBook/users/')) {
                    const resId = val.url.match(/resources\/[0-9]*/)[0].split('/')[1];
                    this.setResId(resId);
                    this.showLogo = true;
                } else if (val.url.includes('/process/users/')) {
                    const resId = val.url.match(/resId\/[0-9]*/)[0].split('/')[1];
                    this.setResId(resId);
                } else {
                    this.showLogo = false;
                }
            }
        });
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
