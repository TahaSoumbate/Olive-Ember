import {inject, Injectable, REQUEST, signal, computed, TransferState, makeStateKey} from '@angular/core';
import {HttpClient} from '@angular/common/http';
import {firstValueFrom} from 'rxjs';

export interface Product {id:number;name:string;description:string;ingredients:string;price:string;available:boolean;published:boolean;category_id:number;photo:string;featured_photo:string|null;alt:string;featured:number|null;options:{name:string;price:string}[];allergens:string|null;diet:string|null}
export interface EventDay {id:number;day:string;genre:string;description:string;format:string;starts:string;ends:string;performer:string;photo:string;alt:string;published:boolean}
export interface Info {name:string;address:string;phone:string;email:string;map:string;social:string;story:string;headline:string;capacity:number;minutes:number;booking:boolean}
export interface Catalog {products:Product[];categories:{id:number;name:string}[];music:EventDay[];hours:{day:string;opens:string;closes:string;closed:boolean}[];info:Info;today:string}
const catalogKey=makeStateKey<Catalog|null>('restaurant-catalog');
@Injectable({providedIn:'root'})
export class House {
 private http=inject(HttpClient);
 private request=inject(REQUEST);
 private origin=this.request?'http://127.0.0.1:8205':'';
 data=signal<Catalog|null>(null);
 failed=signal(false);
 access=signal<string[]>([]);
 login=false;
 favourites=computed(()=>this.data()?.products.filter(p=>p.featured).sort((a,b)=>a.featured!-b.featured!)??[]);
 private state=inject(TransferState); constructor(){const initial=this.state.get(catalogKey,null); if(initial){this.data.set(initial);this.state.remove(catalogKey)}else this.refresh()}
 refresh(){
 this.failed.set(false);
 this.http.get<Catalog>(this.origin+'/api/catalog').subscribe({next:d=>{this.data.set(d);if(this.request)this.state.set(catalogKey,d)},error:()=>this.failed.set(true)})
 }
 async check(path:string){
 try{
 const result=await firstValueFrom(this.http.get<{login:boolean;access:string[]}>(this.origin+'/api/access/'+encodeURIComponent(path),{headers:this.request?{Cookie:this.request.headers.get('cookie')??''}:{},transferCache:false}));
 this.access.set(result.access);this.login=result.login;return true
 }catch{return false}
 }
 async post<T>(path:string,value:unknown){
 const {token}=await firstValueFrom(this.http.get<{token:string}>('/api/token'));
 return firstValueFrom(this.http.post<T>('/api/'+path,value,{headers:{'X-CSRF-TOKEN':token}}))
 }
}