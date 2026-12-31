import {describe,it,expect} from 'vitest';
import {TestBed} from '@angular/core/testing';
import {provideHttpClient} from '@angular/common/http';
import {provideHttpClientTesting,HttpTestingController} from '@angular/common/http/testing';
import {House} from './house';
describe('Catalogue',()=>{
 it('sorts the featured dishes and omits unselected products',()=>{
 TestBed.configureTestingModule({providers:[provideHttpClient(),provideHttpClientTesting()]});
 const house=TestBed.inject(House);
 TestBed.inject(HttpTestingController).expectOne('/api/catalog').flush({products:[{featured:2},{featured:null},{featured:1}]});
 expect(house.favourites().map(p=>p.featured)).toEqual([1,2]);
 });
});