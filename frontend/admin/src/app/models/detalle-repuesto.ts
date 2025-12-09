import { Repuesto } from './repuesto';

export class DetalleRepuesto {
    id: any;
    orden_id?: number;
    repuesto?: string;
    precio?: number;
    fecha?: string;
    cantidad?: number;
    subtotal?: number;
    constructor() {
        this.id = null;
    }
}
