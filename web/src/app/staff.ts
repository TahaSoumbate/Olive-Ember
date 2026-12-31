import {Component,inject,signal,afterNextRender} from '@angular/core';
import {FormsModule} from '@angular/forms';
import {HttpClient} from '@angular/common/http';
import {firstValueFrom} from 'rxjs';
import {House} from './house';

type Row=Record<string,string|number|boolean>;
const fields:Record<string,string[]>={
 business:['headline','story','address','email','phone','map','social','capacity','minutes','booking'],
 music:['genre','description','format','starts','ends','performer','alt','published'],
 hours:['opens','closes','closed'],
 products:['name','description','category_id','ingredients','price','alt','allergens','diet','available','published'],
 categories:['name'],staff:['name','email','role_id','password'],inquiries:['resolved']
};
@Component({host:{ngSkipHydration:'true'},imports:[FormsModule],templateUrl:'./staff.html',styles:[`
section{padding-top:150px;min-height:100vh}button{padding:10px 14px;border:1px solid #ffffff42}button.active{background:var(--gold);color:black}article{padding:18px 0;border-bottom:1px solid #fff3;overflow-wrap:anywhere}form{max-width:660px;display:grid;gap:14px}label{text-transform:capitalize}.panel{display:grid;grid-template-columns:1fr 1fr;gap:5vw;margin-top:32px}@media(max-width:780px){.panel{grid-template-columns:1fr}.edit{grid-row:1}}.feedback{position:sticky;top:0;background:#171d13;color:var(--gold);z-index:1}
`]})
export class Staff {
 ready=signal(false); constructor(){afterNextRender(()=>this.ready.set(true))} house=inject(House);http=inject(HttpClient);module=signal('');rows=signal<Row[]>([]);message=signal('');busy=signal(false);
 edit:Row={};editing=false;image?:File;fields=fields;options:{name:string;price:string}[]=[];
 roles=['Owner','Manager','Reservations','Menu'];
 type(key:string){return ['capacity','minutes','price'].includes(key)?'number':['starts','ends','opens','closes'].includes(key)?'time':['email','password'].includes(key)?key:['closed','booking','published','available','resolved'].includes(key)?'checkbox':'text'}
 async load(module:string){
 this.module.set(module);this.rows.set([]);this.message.set('Loading…');this.editing=false;
 try{const rows=await firstValueFrom(this.http.get<Row[]>('/api/manage/'+module));
 if(this.module()===module){this.rows.set(rows);this.message.set('')}}
 catch{this.message.set('Access expired or data unavailable. Reload to sign in again.')}
 }
 start(item:Row={}){
 this.edit={...item};this.image=undefined;this.editing=true;
 this.options=structuredClone((item as unknown as {options?:{name:string;price:string}[]}).options||[]);
 setTimeout(()=>document.querySelector('.edit')?.scrollIntoView({block:'start'}))
 }
 async save(action:string,change:Row={}){
 if(this.busy())return;
 this.busy.set(true);this.message.set('Saving…');
 try{
 const body=new FormData();
 if(this.edit['id'])body.set('id',String(this.edit['id']));
 for(const k of action==='login'?['email','password']:fields[this.module()]||[]){
 let v=this.edit[k];body.set(k,this.type(k)==='checkbox'?(v?'1':'0'):String(v??''))
 }
 this.options.forEach((o,i)=>{body.set('options['+i+'][name]',o.name);body.set('options['+i+'][price]',o.price)});
 if(this.image)body.set('image',this.image);
 for(const [k,v] of Object.entries(change))body.set(k,String(v));
 await this.house.post(action||'manage/'+this.module(),body);
 if(action){location.replace(action==='login'?'/staff':'/');return}
 await this.load(this.module());this.house.refresh();this.message.set('Changes saved.')
 }catch(e:any){this.message.set(e.error?.message||'Could not save. Please try again.')}
 finally{this.busy.set(false)}
 }
 remove(){if(confirm('Delete this product permanently?'))this.save('',{delete:1})}
}
