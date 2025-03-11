import { Component, Input, OnInit, ViewChild } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { NotificationService } from '@service/notification/notification.service';
import { TranslateService } from '@ngx-translate/core';
import { FunctionsService } from '@service/functions.service';
import { HeaderService } from '@service/header.service';
import { MatLegacyTableDataSource as MatTableDataSource } from '@angular/material/legacy-table';
import { MatLegacyPaginator as MatPaginator } from '@angular/material/legacy-paginator';
import { MatSort } from '@angular/material/sort';

@Component({
    selector: 'app-profile-history',
    templateUrl: './history.component.html',
    styleUrls: ['./history.component.scss'],
})

export class ProfileHistoryComponent implements OnInit {
    @Input() userId: number = null;
    @Input() adminMode: boolean = false;

    @ViewChild('paginatorHistory', { static: false }) paginatorHistory: MatPaginator;
    @ViewChild('tableHistorySort', { static: false }) sortHistory: MatSort;

    displayedColumns = ['event_date', 'record_id', 'info'];

    dataSource: any;
    histories: any;

    currentYear: number = new Date().getFullYear();
    currentMonth: number = new Date().getMonth() + 1;
    minDate: Date = new Date();

    constructor(
        public translate: TranslateService,
        public http: HttpClient,
        private notify: NotificationService,
        private functions: FunctionsService,
        public headerService: HeaderService,
    ) {}

    ngOnInit(): void {
        if (this.adminMode) {
            this.displayedColumns.push('remote_ip');
        }
        this.getHistories();
    }

    getHistories() {
        if (!this.userId) {
            this.userId = this.headerService.user.id;
        }

        let addAdminMode = '';
        if (this.adminMode) {
            addAdminMode = '?adminMode=true';
        }

        this.http.get('../rest/history/users/' + this.userId + addAdminMode)
            .subscribe((data: any) => {
                this.histories = data.histories;
                this.dataSource = new MatTableDataSource(this.histories);
                this.dataSource.sortingDataAccessor = this.functions.listSortingDataAccessor;
                this.dataSource.paginator = this.paginatorHistory;
                this.dataSource.sort = this.sortHistory;
                if (this.adminMode) {
                    this.minDate = new Date(this.currentYear + '-' + this.currentMonth + '-01');
                    this.filterStartDate();
                }
            }, (err) => {
                this.notify.error(err.error.errors);
            });
    }

    applyFilter(filterValue: string) {
        filterValue = filterValue.trim(); // Remove whitespace
        filterValue = filterValue.toLowerCase(); // MatTableDataSource defaults to lowercase matches
        this.dataSource.filter = filterValue;
    }

    filterStartDate() {
        this.dataSource.filterPredicate = (data: any, filter: string) => {
            const startDate = new Date(this.minDate);
            const eventDate = new Date(data.event_date);
            return eventDate >= startDate;
        };
        this.dataSource.filter = this.minDate;
    }
}
