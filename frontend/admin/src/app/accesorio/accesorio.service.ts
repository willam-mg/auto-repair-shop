import { HttpHeaders, HttpClient, HttpParams } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { of, throwError } from 'rxjs';
import { tap, catchError } from 'rxjs/operators';
import { environment } from '../../environments/environment';
import { Accesorio } from '../models/accesorio';
import { Page } from '../shared/page';
import { User } from '@app/models/user';


const httpHeaders = {
  headers: new HttpHeaders(environment.apiConfig.headers),
  reportProgress: true
}
const path = environment.apiConfig.path;


@Injectable({
  providedIn: 'root'
})
export class AccesorioService {
  accesorios: any;
  page: Page;
  constructor(private http: HttpClient) {
    this.page = new Page();
  }

  public getLocalItem(id: number) {
    let model = new Accesorio();
    if (!this.accesorios) {
      return model;
    }
    model = this.accesorios.data.find((item: any) => {
      return item.id === id;
    });
    return model;
  }

  public create(user: any) {
    return this.http.post(path + '/accesorio/create', user, httpHeaders)
      .pipe(
        tap((data: any) => {
          return of(data);
        }),
        catchError((err) => {
          return throwError(err);
        }),
      );
  }

  public all(filterSearch = null, reload = false) {
    if (this.accesorios && reload === false) {
      return of(this.accesorios);
    }
    let myParams = new HttpParams();
    myParams = myParams.append('page', this.page.index.toString());
    myParams = myParams.append('per_page', this.page.size.toString());
    myParams = myParams.append('filter', JSON.stringify(filterSearch));

    return this.http.get(path + '/accesorio/all', {
      headers: new HttpHeaders(environment.apiConfig.headers),
      reportProgress: true,
      params: myParams
    }).pipe(
      tap((data: any) => {
        this.accesorios = data;
        this.page.setValues(data.current_page, data.total, data.per_page);
        return of(data);
      }),
      catchError((err) => {
        return throwError(err);
      }),
    );
  }

  public show(id: number) {
    return this.http.get(path + '/accesorio/show/' + id, httpHeaders)
      .pipe(
        tap((data: any) => {
          return of(data);
        }),
        catchError((err) => {
          return throwError(err);
        }),
      );
  }

  public update(id: number, user: User) {
    return this.http.put(path + '/accesorio/update/' + id, user, httpHeaders)
      .pipe(
        tap((data: any) => {
          return of(data);
        }),
        catchError((err) => {
          return throwError(err);
        }),
      );
  }

  public delete(id: number) {
    return this.http.delete(path + '/accesorio/delete/' + id, httpHeaders)
      .pipe(
        tap((data: any) => {
          return of(data);
        }),
        catchError((err) => {
          return throwError(err);
        }),
      );
  }

  public restore(id: number) {
    return this.http.delete(path + '/accesorio/restore/' + id, httpHeaders)
      .pipe(
        tap((data: any) => {
          return of(data);
        }),
        catchError((err) => {
          return throwError(err);
        }),
      );
  }
}
