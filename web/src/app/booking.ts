import {Component,inject,input,signal} from '@angular/core';
import {FormBuilder,ReactiveFormsModule,Validators as V} from '@angular/forms';
import {House,Info,Catalog} from './house';

@Component({selector:'app-booking',imports:[ReactiveFormsModule],template:`
<section class="wrap split booking">
<div><small>04　 /　 Reservations</small><h2>Reserve <i>a table.</i></h2>
<p>Demo only. Use sample contact details. Your request needs staff approval.</p>
<details class="mt-6"><summary>Opening hours · Casablanca</summary>@for(h of hours();track h.day){<p>{{h.day}}　{{h.closed?'Closed':h.opens+' – '+h.closes}}</p>}</details></div>
@if(info().booking){
<form method="post" [formGroup]="form" (ngSubmit)="send()" class="grid gap-5 sm:grid-cols-2">
@for(f of fields;track f[0]){
<label>{{f[1]}}<input [type]="f[2]" [formControlName]="f[0]" [attr.min]="f[2]==='number'?1:null" required>
@if(form.get(f[0])?.touched && form.get(f[0])?.invalid){<span role="alert">Enter a valid {{f[1].toLowerCase()}}.</span>}</label>}
<label class="sm:col-span-2">Special requests (optional)<textarea formControlName="notes" maxlength="500"></textarea></label>
<button class="btn" [disabled]="busy()">{{busy()?'Sending…':'Request a table ↗'}}</button>
<p role="status">{{status()}}</p></form>
}@else{<p>Online reservations are closed.</p>}</section>`})
export class Booking {
 info=input.required<Info>();hours=input.required<Catalog['hours']>();
 house=inject(House);busy=signal(false);status=signal('');
 fields=[['name','Full name','text'],['phone','Phone','tel'],['email','Email','email'],['guests','Guests','number'],['date','Date','date'],['time','Time','time']];
 form=inject(FormBuilder).nonNullable.group({name:['',[V.required,V.minLength(2)]],email:['',[V.required,V.email]],phone:['',[V.required,V.pattern(/^[+0-9 ()-]{7,22}$/)]],date:['',V.required],time:['',V.required],guests:[2,[V.required,V.min(1)]],notes:['']});
 async send(){
 if(this.busy())return;
 if(this.form.invalid){this.form.markAllAsTouched();this.status.set('Check the highlighted fields.');return}
 this.busy.set(true);
 try{await this.house.post('reservations',this.form.getRawValue());this.form.reset();this.status.set('Request received. Awaiting staff confirmation.')}
 catch(e:any){this.status.set(e.error?.message||'Unable to submit. Try again.')}
 finally{this.busy.set(false)}
 }
}