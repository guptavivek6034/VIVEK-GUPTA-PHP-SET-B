create database user;

use user;

create table user(id int primary key auto_increment,name varchar(50),email varchar(50),password varchar(255),mobile int,dob date,address varchar(50),city varchar(50),type enum('Individual','Business'),type1 enum('Two wheeler','Four wheeler'));

create table charging_station(stationname varchar(50),stationlocation varchar(50),city varchar(50),connectortype varchar(50),chargingpower int,status varchar(50),technicianname varchar(50),technicianemail varchar(50),date date);
