import { Component, Input, OnInit } from '@angular/core';
import { Orden } from 'src/app/models/orden';

@Component({
  selector: 'app-reporte-salida',
  templateUrl: './reporte-salida.component.html',
  standalone: false,
  styleUrls: ['./reporte-salida.component.css']
})
export class ReporteSalidaComponent implements OnInit {
  @Input() model: Orden = new Orden();
  constructor() { }

  ngOnInit() {
  }

}
