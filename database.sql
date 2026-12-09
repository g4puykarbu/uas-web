create database if not exists uas_web;

use uas_web;

create table users (
    id int auto_increment primary key,
    username varchar(50) not null unique,
    password varchar(255) not null,
    role enum('admin', 'user') not null default 'user',
    created_at timestamp default current_timestamp
);

create table profil (
    id int auto_increment primary key,
    user_id int not null unique,
    nama_lengkap varchar(100),
    alamat text,
    foreign key (user_id) references users(id)
    on delete cascade
);

create table kontak (
    id int auto_increment primary key,
    user_id int not null unique,
    email varchar(100),
    no_hp varchar(20),
    foreign key (user_id) references users(id)
    on delete cascade
);
