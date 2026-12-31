<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        DB::unprepared(<<<'SQL'
CREATE TABLE roles(id serial primary key,name text unique not null);
CREATE TABLE permissions(id serial primary key,name text unique not null);
CREATE TABLE role_permission(role_id int references roles,permission_id int references permissions,primary key(role_id,permission_id));
ALTER TABLE users ADD role_id int references roles;
CREATE TABLE businesses(id serial primary key,name text not null);
CREATE TABLE business_settings(id serial primary key,business_id int unique references businesses,headline text,story text,address text,email text,phone text,map text,social text,capacity int check(capacity>0),minutes int check(minutes>0),booking boolean default true);
CREATE TABLE opening_hours(id serial primary key,business_id int references businesses,day text unique,opens text,closes text,closed boolean default false);
CREATE TABLE music_events(id serial primary key,genre text,format text,description text,performer text,photo text,alt text,published boolean default true);
CREATE TABLE music_schedule(id serial primary key,day text unique references opening_hours(day),event_id int unique references music_events,starts text,ends text);
CREATE TABLE categories(id serial primary key,name text unique not null);
CREATE TABLE products(id serial primary key,category_id int not null references categories,name text not null,description text,ingredients text,allergens text,diet text,price numeric(10,2) check(price>=0),available boolean default true,published boolean default true,featured int unique check(featured between 1 and 4));
CREATE TABLE product_options(id serial primary key,product_id int references products on delete cascade,name text,price numeric(10,2) check(price>=0));
CREATE TABLE product_images(id serial primary key,product_id int unique references products on delete cascade,photo text,alt text);
CREATE TABLE customers(id serial primary key,name text,email text,phone text);
CREATE TABLE reservations(id serial primary key,customer_id int references customers,starts timestamp not null,ends timestamp not null,guests int check(guests>0),notes text,status text default 'pending' check(status in ('pending','confirmed','rejected','cancelled')),check(ends>starts));
CREATE INDEX seating ON reservations(status,starts,ends);
CREATE TABLE customer_inquiries(id serial primary key,customer_id int references customers,message text,resolved boolean default false);
CREATE TABLE orders(id serial primary key,customer_id int references customers,total numeric(10,2),status text);
CREATE TABLE order_items(id serial primary key,order_id int references orders,product_id int references products,quantity int check(quantity>0),price numeric(10,2));
CREATE TABLE payments(id serial primary key,order_id int references orders,amount numeric(10,2),status text,provider_reference text);
SQL);
        foreach(explode(' ','businesses business_settings opening_hours music_events music_schedule categories products product_options product_images customers reservations customer_inquiries orders order_items payments') as $table){
            DB::statement("ALTER TABLE $table ADD created_at timestamp default now(), ADD updated_at timestamp default now()");
        }
    }
    public function down(): void {
        DB::unprepared('ALTER TABLE users DROP role_id; DROP TABLE payments,order_items,orders,customer_inquiries,reservations,customers,product_images,product_options,products,categories,music_schedule,music_events,opening_hours,business_settings,businesses,role_permission,permissions,roles');
    }
};
