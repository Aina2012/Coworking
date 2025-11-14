INSERT INTO client (numero) VALUES('0349049881'),('0381034567');

INSERT INTO espace_travaille (nom, prix_heure)VALUES('rubis', 65000),('diamant', 55000),('or', 46500),('améthyste', 47000);

INSERT INTO options (reference, nom,prix_heure) VALUES('OPT1', 'Imprimante',50000),('OPT2', 'Appareil photo',35700),('OPT3', 'Vidéo projecteur',86000),('OPT4', 'Laptop',91000);

INSERT INTO reservation ( reference_reservation,id_espace,id_client,date_reservation,heure_debut,duree,statut)
VALUES ('r001',1,1,'11/01/2025','09','1 ',2),('r002',1,2,'14/01/2025','11','3 ',2), ('r003',3,2,'23/03/2025','14','4 ',2);

INSERT INTO reservation_options (id_reservation,id_options) VALUES (1,1),(1,3),(2,4),(3,2),(3,1);

INSERT INTO payement (reference_paiement,reference_reservation,date_payement) VALUES ('190029','r001','11/01/2025'), ('R14355','r002','16/01/2025');


select
    e.nom,
    v.id_reservation,
    sum(v.montant) as montant
from v_mes_reservation v
left join espace_travaille e on e.nom=v.espace
group by e.nom  ,v.id_reservation;
