create database if not exists aula_reservas;
use aula_reservas;

create table if not exists usuarios(
    id_usuario      int not null auto_increment,
    nombre_usuario  varchar(30) not null unique ,
    pass            varchar(70) not null,
    primary key (id_usuario)
);

create table if not exists salas(
    id_sala         int not null auto_increment,
    nombre_sala     varchar(100) not null unique,
    capacidad       int not null,
    equipamiento    varchar(255) default '' not null,
    primary key (id_sala)
);

drop database if exists aula_reservas;