import {Component,inject,signal,afterNextRender,DestroyRef,ViewContainerRef,viewChild,createEnvironmentInjector,EnvironmentInjector} from '@angular/core';
import {RouterLink} from '@angular/router';
import {House} from './house';
import {Products} from './products';
import {Booking} from './booking';

@Component({imports:[RouterLink,Products,Booking],templateUrl:'./home.html'})
export class Home {
 house=inject(House);
 slide=signal(0);
 selected=signal<number|null>(null);
 scenes=['The dining room','The wood fire','The kitchen'];
 about=['A chandelier above the dining room','Stretching dough by hand','Tomatoes, herbs and garlic','Dinner by candlelight','Finishing a plate of pasta'];
 canvas=viewChild.required('canvas',{read:ViewContainerRef});
 constructor(){
 const destroy=inject(DestroyRef); const parent=inject(EnvironmentInjector);
 afterNextRender(async()=>{
 if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;
 const {gsap}=await import('gsap');
 const {ScrollTrigger}=await import('gsap/ScrollTrigger');
 if(destroy.destroyed)return;
 gsap.registerPlugin(ScrollTrigger);
 const ctx=gsap.context(()=>{
 gsap.from('.intro > *',{y:16,opacity:0,stagger:.06,duration:.65});
 gsap.utils.toArray<HTMLElement>('.story img,section h2').forEach(el=>gsap.from(el,{scrollTrigger:{trigger:el,start:'top 94%',once:true},y:26,clipPath:'inset(0 0 18% 0)',duration:.8}));
 gsap.to('.scene',{yPercent:7,ease:'none',scrollTrigger:{trigger:'.hero',start:'top top',end:'bottom top',scrub:true}})
 });
 destroy.onDestroy(()=>ctx.revert());
 if(innerWidth<900||navigator.hardwareConcurrency<4)return;
 try{
 const gl=document.createElement('canvas').getContext('webgl2');if(!gl)return;
 gl.getExtension('WEBGL_lose_context')?.loseContext();
 const {Embers}=await import('./embers');
 const {provideNgtRenderer}=await import('angular-three/dom'); if(!destroy.destroyed){const environmentInjector=createEnvironmentInjector([provideNgtRenderer()],parent); destroy.onDestroy(()=>environmentInjector.destroy()); this.canvas().createComponent(Embers,{environmentInjector});}
 }catch{/* photography remains the fallback */}
 })
 }
}
