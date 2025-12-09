import { Component, OnInit } from '@angular/core';
import { DataService } from 'src/app/data.service';

@Component({
  selector: 'app-login-layout',
  templateUrl: './login-layout.component.html',
  standalone: false,
  styleUrls: ['./login-layout.component.css']
})
export class LoginLayoutComponent implements OnInit {
  // public loadingPorcent:any;

  constructor(public dataService:DataService) {
  }

  ngOnInit() {
  }


}
