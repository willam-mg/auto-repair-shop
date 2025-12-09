import { Component, Inject, OnInit } from '@angular/core';
import { MAT_DIALOG_DATA, MatDialogRef } from '@angular/material/dialog';
import { Accesorio } from 'src/app/models/accesorio';
import { AlertComponent } from 'src/app/shared/alert/alert.component';

@Component({
  selector: 'app-accesorios',
  templateUrl: './accesorios.component.html',
  standalone: false,
  styleUrls: ['./accesorios.component.css']
})
export class AccesoriosComponent implements OnInit {
  accesorios: Array<Accesorio>;

  constructor(
    public dialogRef: MatDialogRef<AlertComponent>,
    @Inject(MAT_DIALOG_DATA) public data: any) {
    this.accesorios = data.accesorios;
  }

  ngOnInit() {
  }

  closeDialog(estadoVehiculoSeleccionado: any) {
    const optionsSelected = estadoVehiculoSeleccionado.selectedOptions.selected.map( (element: any) => {
      return element.value;
    });
    const options = estadoVehiculoSeleccionado.options.map((element: any) => {
      element.value.checked = optionsSelected.some((option: any) => {
        return option.id === element.value.id;
      });
      return element.value;
    });
    this.dialogRef.close(options);
  }
}
