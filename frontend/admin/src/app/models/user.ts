import { UserRole } from "@app/shared/enums/user.role.enum";

export class User {
    id:any;
    nombre_completo?:string;
    player_id?:string;
    foto:any;
    email?:string;
    role:string;
    password?:string;
    password_confirmation?:string | null;
    
    constructor(){
        this.id = null;
        this.password_confirmation = null;
        this.role = UserRole.ADMIN;
    }
}
