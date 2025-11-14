<?php

namespace App\Http\Controllers\import;

use Illuminate\Http\Request;
use SplFileObject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class UploadPaiementController extends Controller
{
    public function uploadPaiement(Request $request)
    {
        if ($request->hasFile('payement')) {
            // Récupérer le fichier téléchargé
            $file = $request->file('payement');

            // Vérifier si le dossier csv_files existe, sinon le créer
            $directory = storage_path('app/csv_files');
            if (!file_exists($directory)) {
                mkdir($directory, 0775, true);
            }

            // Déplacer le fichier téléchargé dans le dossier csv_files
            $file->move($directory, $file->getClientOriginalName());
            $filePath = $directory . '/' . $file->getClientOriginalName();

            Log::info("Fichier déplacé à : " . $filePath);

            // Ouvrir le fichier CSV
            try {
                $file = new SplFileObject($filePath);
                $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);

                $data = [];

                // Lire chaque ligne du fichier CSV
                foreach ($file as $row) {
                    if (isset($row[0]) && count($row) === 3) {
                        $data[] = $row;
                    }
                }

                // Vérifier si des données existent
                if (empty($data)) {
                    return redirect()->back()->with('error', 'Le fichier CSV est vide.');
                }

                // Exclure l'entête du CSV
                array_shift($data);

                // Vérifier les données après suppression de l'en-tête
                Log::info("Données nettoyées : " . json_encode($data));

                // Démarrer la transaction DB
                DB::beginTransaction();

                try {
                    foreach ($data as $row) {
                        Log::info("Insertion en base : " . json_encode($row));

                        // Nettoyer les valeurs
                        $reference_paiement = trim($row[0]);
                        $reference_reservation = trim($row[1]);

                        // Vérifier et convertir la date (Format attendu : JJ/MM/AAAA)
                        try {
                            $date = Carbon::createFromFormat('d/m/Y', trim($row[2]))->format('Y-m-d');
                        } catch (\Exception $e) {
                            throw new Exception("Date invalide : " . $row[2]);
                            dd($e);
                        }

                        try {
                            DB::table('import_payement')->insert([
                                'ref_paiement' => $reference_paiement,
                                'ref' => $reference_reservation,
                                'date' => $date,
                            ]);
                        } catch (\Throwable $th) {
                            dd($th,"sfaa");
                        }
                        // Insérer les données dans la table "paiement"

                        try {
                            DB::statement("
                           INSERT INTO payement (reference_paiement, reference_reservation, date_payement)
                                SELECT ip.ref_paiement, re.reference_reservation, ip.date
                                FROM import_payement ip
                                JOIN reservation re ON ip.ref = re.reference_reservation
                                ON CONFLICT (reference_paiement) DO NOTHING;
                            ");

                            DB::statement("
                            update reservation set statut=4  WHERE reference_reservation IN (SELECT reference_reservation FROM payement)                            ");
                        } catch (\Throwable $th) {
                           dd($th);
                        }




                    }

                    DB::commit();
                    return redirect()->back()->with('success', 'Paiements importés avec succès.');
                } catch (Exception $e) {
                    DB::rollBack();
                    Log::error('Erreur lors de l\'insertion : ' . $e->getMessage());
                    return redirect()->back()->with('error', 'Erreur lors de l\'importation des paiements: ' . $e->getMessage());
                }
            } catch (Exception $e) {
                Log::error('Erreur lors de l\'ouverture du fichier CSV : ' . $e->getMessage());
                return redirect()->back()->with('error', 'Erreur lors de l\'ouverture du fichier CSV: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Aucun fichier n\'a été téléchargé.');
        }
    }
}
