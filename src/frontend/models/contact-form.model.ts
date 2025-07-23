import { UntypedFormControl } from "@angular/forms";

export interface ContactFormInterface {
    id: string;
    unit: string;
    label: string;
    desc?: string;
    type: string;
    control: UntypedFormControl;
    required: boolean;
    display: boolean;
    filling: boolean;
    values: { id: string, label: string } []
}