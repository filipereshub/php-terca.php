create database sistema_filiais; 
use sistema_filiais; 
create table usuarios(
id int auto_increment primary key, 
ususario varchar(50) not null unique, 
senha varchar(6) not null,
email varchar(30) not null
); 
create table filiais( 
id_filial int auto_increment primary key,
numero_filial varchar(20) not null,
endereco varchar(40) not null,
dono varchar(50) not null, 
telefone varchar(20)
); 
 