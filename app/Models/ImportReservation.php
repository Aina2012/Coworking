<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use SplFileObject;
use Exception;

class ImportReservation
{
    private const CSV_DIRECTORY = 'csv_files';
    private const EXPECTED_COLUMNS = 7;

    public function processCSVFile($file)
    {
        try {
            // Création du répertoire si nécessaire
            $directory = storage_path('app/' . self::CSV_DIRECTORY);
            if (!file_exists($directory)) {
                mkdir($directory, 0775, true);
            }

            // Déplacement du fichier
            $filePath = $directory . '/' . $file->getClientOriginalName();
            $file->move($directory, $file->getClientOriginalName());
            Log::info("Fichier déplacé à : " . $filePath);

            // Lecture et validation du CSV
            $data = $this->readAndValidateCSV($filePath);

            if (empty($data)) {
                throw new Exception('Le fichier CSV est vide.');
            }

            // Traitement des données
            return $this->importData($data);
        } catch (Exception $e) {
            Log::error('Erreur lors du traitement du fichier : ' . $e->getMessage());
            throw $e;
        }
    }

    private function readAndValidateCSV(string $filePath): array
    {
        $file = new SplFileObject($filePath);
        $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);

        $data = [];
        $file->rewind();
        $file->next(); // Skip header

        foreach ($file as $row) {
            if (isset($row[0]) && count($row) === self::EXPECTED_COLUMNS) {
                $data[] = $row;
            }
        }
    array_shift($data);
        return $data;
    }

    private function importData(array $data): array
    {
        DB::beginTransaction();
        try {
            foreach ($data as $row) {
                DB::table('maka_reservation')->insert([
                    'ref' => trim($row[0]),
                    'espace' => trim($row[1]),
                    'client' => trim($row[2]),
                    'date' => date('Y-m-d', strtotime(str_replace('/', '-', $row[3]))),
                    'heure_debut' => trim($row[4]),
                    'duree' => intval($row[5]),
                    'option' => trim($row[6]),
                ]);
            }



            // Insertion dans la table client
            DB::statement("
              INSERT INTO client (numero)
            SELECT DISTINCT client::INTEGER
            FROM maka_reservation
            WHERE client ~ '^[0-9]+$';

                        ");
            // Insertion dans la table reservation
            DB::statement("
                INSERT INTO reservation (reference_reservation, id_espace, id_client, autre_client, date_reservation, heure_debut, duree, statut)
                SELECT
                    ref,
                    e.id_espace,
                    cl.id_client,
                    cl.id_client,
                    TO_DATE(date, 'YYYY-MM-DD') AS date,
                    split_part(heure_debut, ':', 1)::int as heure_debut,
                    cast(duree as integer),
                    2
                FROM maka_reservation mr
                JOIN client cl ON cl.numero = cast(mr.client as integer)
                JOIN espace_travaille e ON e.nom = mr.espace;
            ");

            // Insertion dans la table reservation_options
            DB::statement("
                INSERT INTO reservation_options (id_reservation, id_options)
                SELECT
                    r.id_reservation,
                    o.id_options
                FROM v_maka_reservation mr
                JOIN reservation r ON mr.ref = r.reference_reservation
                JOIN options o ON LOWER(o.code) = LOWER(mr.option);
            ");

            DB::commit();

            return [
                'status' => 'success',
                'message' => 'Données importées avec succès.',
                'count' => count($data)
            ];
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'insertion : ' . $e->getMessage());
            throw $e;
        }
    }
}