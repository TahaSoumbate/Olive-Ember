import {Component,inject,computed} from '@angular/core';
import {ActivatedRoute,RouterLink} from '@angular/router';
import {toSignal} from '@angular/core/rxjs-interop';
import {House} from './house';
import {Products} from './products';
@Component({imports:[RouterLink,Products],template:`
<section class="wrap paper menu"><small>Olive & Ember　 /　 Casablanca</small><h1>The <i>Menu</i></h1>
<p>From the wood fire to the last espresso. Sample prices in MAD.</p>
@if(house.data();as d){
<div class="filters"><a routerLink="/menu" [queryParams]="{category:null}" queryParamsHandling="merge" [class.on]="!category()">All Items</a>
@for(c of d.categories;track c.id){<a routerLink="/menu" [queryParams]="{category:c.id}" queryParamsHandling="merge" [class.on]="category()===c.id">{{c.name}}</a>}</div>
<a routerLink="/menu" [queryParams]="{available:available()?null:1}" queryParamsHandling="merge">{{available()?'☑':'☐'}} Available only</a>
<app-products [items]="filtered()"/>
}@else if(!house.failed()){<p role="status">Loading the menu…</p>}</section>`})
export class Menu {
 house=inject(House);
 params=toSignal(inject(ActivatedRoute).queryParamMap);
 category=computed(()=>Number(this.params()?.get('category')));
 available=computed(()=>this.params()?.get('available')==='1');
 filtered=computed(()=>this.house.data()?.products.filter(p=>(!this.category()||p.category_id===this.category())&&(!this.available()||p.available))??[])
}