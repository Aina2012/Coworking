

-- CREATE OR REPLACE VIEW V_mes_reservation AS
-- SELECT
--     res.id_reservation,
--     res.id_client,
--     res.reference_reservation,
--     res.date_reservation,
--     res.heure_debut,
--     (res.heure_debut + res.duree) AS heure_fin,
--     es.nom AS espace,
--     COALESCE(STRING_AGG(op.option, ', '), '') AS options,  -- Concatène les options
--     res.duree,
--     (es.prix_heure * res.duree + COALESCE(SUM(op.prix), 0) * res.duree) AS montant,  -- Correction de l'erreur avec SUM()
--     CASE
--         WHEN res.date_reservation IS NULL THEN 'fait'
--         WHEN NOW() > (res.date_reservation + INTERVAL '1 hour' * res.heure_debut + INTERVAL '1 hour' * res.duree) THEN 'fait'
--         WHEN pa.statut = 3 THEN 'en attente'
--         WHEN pa.statut = 4 THEN 'paye'
--         ELSE 'a payer'
--     END AS statut
-- FROM reservation res
-- JOIN espace_travaille es ON res.id_espace = es.id_espace
-- LEFT JOIN payement pa ON pa.reference_reservation = res.reference_reservation
-- LEFT JOIN reservation_options ro ON ro.id_reservation = res.id_reservation
-- LEFT JOIN options op ON ro.id_options = op.id_options
-- GROUP BY res.id_reservation, res.id_client, res.reference_reservation, res.date_reservation,
--          res.heure_debut, res.duree, es.nom, es.prix_heure, pa.statut;


create or replace view v_maka_reservation AS
SELECT
    ref,
    espace,
    client,
    date,
    heure_debut,
    duree,
    trim(both ' ' from unnest(string_to_array(option, ',')))  AS option
FROM
    maka_reservation;


CREATE OR REPLACE VIEW V_mes_reservation AS
SELECT
    res.id_reservation,
    res.reference_reservation,
    res.date_reservation,
    res.id_client,
    res.heure_debut,
    (res.heure_debut + res.duree) AS heure_fin,
    e.nom AS espace,
    res.autre_client,
    COALESCE(STRING_AGG(op.option, ', '), '') AS options,
    res.duree,
     (e.prix_heure * res.duree + COALESCE(SUM(op.prix), 0) * res.duree) AS montant,
    CASE
        WHEN res.statut = 4
            AND NOW() > (res.date_reservation + INTERVAL '1 hour' * res.heure_debut + INTERVAL '1 hour' * res.duree)
        THEN 'fait'
        WHEN res.statut = 2 THEN 'a payer'
        WHEN res.statut = 3 THEN 'en attente'
        WHEN res.statut = 4 THEN 'paye'
        when res.statut=5 THEN 'annulle'

    END AS statut
FROM reservation res
JOIN espace_travaille e ON e.id_espace = res.id_espace
LEFT JOIN reservation_options ro ON ro.id_reservation = res.id_reservation
LEFT JOIN options op ON ro.id_options = op.id_options
GROUP BY res.id_reservation,
         res.reference_reservation,
         res.date_reservation,
         res.heure_debut,
         res.duree,
         e.nom,
         e.prix_heure;


CREATE OR REPLACE VIEW v_creneaux as
WITH heures AS (
    SELECT generate_series(8, 18) AS heure
)
SELECT h.heure, COUNT(*) AS nombre_reservations
FROM heures h
JOIN reservation r
    ON h.heure >= r.heure_debut
    AND h.heure < r.heure_debut + r.duree
GROUP BY h.heure
ORDER BY nombre_reservations DESC
LIMIT 3;


-- client reserver
SELECT autre_client,
       COUNT(id_reservation) AS total_reservations,
       SUM(duree) AS total_heures_reservees
FROM reservation
GROUP BY autre_client
ORDER BY total_heures_reservees DESC;



--version finale
create or REPLACE view v_statistique as
WITH all_dates AS (
    SELECT DISTINCT date_reservation
    FROM v_mes_reservation
)
SELECT
    e.nom AS espace,
    d.date_reservation,
    COALESCE(SUM(v.montant), 0) AS total_montant_paye
FROM espace_travaille e
CROSS JOIN all_dates d
LEFT JOIN v_mes_reservation v
    ON e.nom = v.espace
    AND v.date_reservation = d.date_reservation
    AND v.statut IN ('fait', 'paye')
GROUP BY e.nom, d.date_reservation
ORDER BY e.nom, d.date_reservation;
