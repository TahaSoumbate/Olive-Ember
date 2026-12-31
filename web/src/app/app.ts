import {Component,inject,signal} from '@angular/core';
import {RouterOutlet,RouterLink} from '@angular/router';
import {House} from './house';
@Component({selector:'app-root',imports:[RouterOutlet,RouterLink],templateUrl:'./app.html'})
export class App {house=inject(House); open=signal(false);year=new Date().getFullYear()}