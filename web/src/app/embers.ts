import {Component, CUSTOM_ELEMENTS_SCHEMA, DestroyRef, inject, signal} from '@angular/core';
import {NgtCanvas} from 'angular-three/dom';
import {beforeRender,extend,NgtArgs} from 'angular-three';
import {Group,Mesh} from 'three';
import {GLTFLoader} from 'three/examples/jsm/loaders/GLTFLoader.js';

extend({Group});
@Component({selector:'app-cinders',imports:[NgtArgs],schemas:[CUSTOM_ELEMENTS_SCHEMA],template:`
@if(model();as object){<ngt-primitive *args="[object]" />}`})
class Cinders {
 model=signal<Group|null>(null);
 constructor(){
 const destroy=inject(DestroyRef);
 const clean=(scene:Group)=>scene.traverse(m=>{if(m instanceof Mesh){m.geometry.dispose();m.material.dispose()}});
 new GLTFLoader().load('/embers.glb',({scene})=>{
 if(destroy.destroyed)return clean(scene);
 this.model.set(scene);destroy.onDestroy(()=>clean(scene));
 });
 beforeRender(({clock,pointer})=>{
 const o=this.model();if(!o)return;
 o.rotation.y=pointer.x*.08;
 o.rotation.z=.025*Math.sin(clock.elapsedTime*.25);
 o.position.y=.19*Math.sin(clock.elapsedTime*.36)+pointer.y*.09;
 });
 }
}
@Component({imports:[NgtCanvas,Cinders],styles:[':host{display:block;width:100%;height:100%}'],template:'<ngt-canvas [dpr]="1"><app-cinders *canvasContent /></ngt-canvas>'})
export class Embers {}
