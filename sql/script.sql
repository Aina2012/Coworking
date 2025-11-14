create DATABASE coworking;
\c coworking;


CREATE TABLE client (
    	id_client SERIAL PRIMARY KEY,
    	numero int not null
);




CREATE TABLE espace_travaille (
    	id_espace SERIAL PRIMARY KEY,
    	nom VARCHAR(100),
    	prix_heure NUMERIC(10, 2)
);


create sequence sequence_option
    increment by 1
    start with 1;
CREATE TABLE options (
    	id_options SERIAL PRIMARY KEY,
        code VARCHAR(255) default  'OPT'|| LPAD(nextval('sequence_option')::text,3,'0') UNIQUE,
    	option VARCHAR(255),
    	prix DECIMAL(10, 2)
);

create sequence sequence_reservation
    increment by 1
    start with 1;

CREATE TABLE reservation (
   	    id_reservation SERIAL PRIMARY KEY,
        reference_reservation VARCHAR(255) default  'r'|| LPAD(nextval('sequence_reservation')::text,3,'0') UNIQUE,
    	id_espace INT  REFERENCES espace_travaille(id_espace),
 	    id_client INT  REFERENCES client(id_client),
    	date_reservation DATE default CURRENT_DATE,
    	heure_debut int,
    	duree INT,
        statut int
);
alter TABLE reservation add column autre_client int REFERENCES client(id_client);

--1 a payer
--2 en attente
--3 paye
--4 annule




CREATE TABLE reservation_options (
    	id_reservation_option SERIAL PRIMARY KEY,
    	id_reservation INT REFERENCES reservation(id_reservation),
    	id_options INT REFERENCES options(id_options)
);

--  2 = recerver non paye
--  3 = en attante
--  4 = paye
--  5 =  fait (paye + date_fin passe)
--  6 = annulle

CREATE TABLE payement (
    	id_payement SERIAL PRIMARY KEY,
        reference_paiement VARCHAR(255) UNIQUE,
        reference_reservation VARCHAR(255),
   	    date_payement DATE  DEFAULT CURRENT_TIMESTAMP,
        statut int default 3
);



CREATE TABLE maka_reservation (
    ref VARCHAR(255),
    espace VARCHAR(255),
	client VARCHAR(255),
	date VARCHAR(255),
	heure_debut VARCHAR(255),
	duree VARCHAR(255),
	option VARCHAR(255)
);
     TRUNCATE TABLE  maka_reservation;


create table import_payement(
    id_payement serial primary key,
    ref_paiement VARCHAR(40) ,
    ref VARCHAR(40) ,
    date date
);
----------- Atao
----------- refa avy my clique anl botton reserver dia alainy
---ny id anl espace sy lay date nataony filtre dia oentiny ao aml le Page de réservation amzay
-------maka ny id anl olona



select
    COUNT(*)
from reservation r where id_client!=autre_client;
