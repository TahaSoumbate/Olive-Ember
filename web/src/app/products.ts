import {Component,input,signal} from '@angular/core';
import {Product} from './house';
@Component({selector:'app-products',template:`
<div class="products mt-8" [class.faves]="featured()">
@for(p of items();track p.id){
<article><button (click)="choice.set(p);quantity.set(1);extra.set(0);modal.showModal()" aria-haspopup="dialog">
<div class="crop"><img loading="lazy" [src]="cardPhoto(p)" [alt]="p.alt" [attr.srcset]="sizesFor(cardPhoto(p))" sizes="(max-width: 640px) 88vw, (max-width: 950px) 44vw, 28vw"></div>
<h3>{{p.name}}</h3><p>{{p.description}}</p>
<strong>{{p.price}} MAD</strong> · {{p.available?'Available':'Sold out'}}<u>View details ↗</u>
</button></article>
}@empty{<p>No dishes available for this selection.</p>}</div>
<dialog #modal aria-labelledby="dish" (click)="$event.target===modal && modal.close()">
@if(choice();as p){<div><button class="close" aria-label="Close" (click)="modal.close()">×</button>
<img [src]="p.photo" [alt]="p.alt"><div class="p-6"><small>{{p.available?'Available':'Sold out'}} · {{p.price}} MAD</small><h3 id="dish">{{p.name}}</h3>
<p>{{p.description}}</p><p>Ingredients · {{p.ingredients}}</p>
<p>Allergens · {{p.allergens||'Please check with staff'}}<br>Dietary information · {{p.diet||'Unverified'}}</p>
@if(p.options.length){<label>Options & extras<select (change)="extra.set(+$any($event.target).value)"><option value="0">Standard</option>@for(o of p.options;track o.name){<option [value]="o.price">{{o.name}} +{{o.price}} MAD</option>}</select></label>}
<div class="flex gap-4 mt-5 items-center"><button aria-label="Decrease" [disabled]="quantity()<=1" (click)="quantity.set(quantity()-1)">−</button>{{quantity()}}<button aria-label="Increase" (click)="quantity.set(quantity()+1)">+</button><strong>{{((+p.price+extra())*quantity()).toFixed(2)}} MAD</strong></div></div></div>}
</dialog>`})
export class Products {items=input.required<Product[]>();featured=input(false);choice=signal<Product|null>(null);quantity=signal(1);extra=signal(0);
 cardPhoto(p:Product){return this.featured()&&p.featured_photo?p.featured_photo:p.photo}
 sizesFor(photo:string){
  return /^\/photos\/\d+\.webp$/.test(photo)?photo.replace('.webp','-sm.webp')+' 400w, '+photo+' 800w':null
 }
}