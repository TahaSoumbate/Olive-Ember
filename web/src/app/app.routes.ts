import {Component,inject,RESPONSE_INIT} from '@angular/core';
import {Routes, RouterLink} from '@angular/router';
import {House} from './house';

@Component({imports:[RouterLink],template:`<section class="wrap error"><small>404 / Olive & Ember</small><h1>Page not found</h1><p>We couldn’t find this address.</p><a class="btn" routerLink="/">Return home</a> <a class="btn line" routerLink="/menu">Explore the menu</a></section>`})
export class Missing {
 constructor(){const res=inject(RESPONSE_INIT); if(res)res.status=404}
}
export const routes:Routes=[
 {path:'',loadComponent:()=>import('./home').then(m=>m.Home)},
 {path:'menu',title:'The Menu · Olive & Ember',loadComponent:()=>import('./menu').then(m=>m.Menu)},
 {path:':entry',canMatch:[(_,s)=>inject(House).check(s[0].path)],loadComponent:()=>import('./staff').then(m=>m.Staff)},
 {path:'**',component:Missing}
];