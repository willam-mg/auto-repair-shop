import { Repuesto } from './repuesto';

export class DetalleRepuesto {
    id?: any;
    orden_id!: number;
    repuesto_id!: number;
    precio!: number;
    fecha!: string;
    repuesto!: Repuesto;
    constructor() {
    }
}
