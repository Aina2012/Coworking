<?php

namespace App\Http\Controllers\import;

use Illuminate\Http\Request;
use SplFileObject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Http\Controllers\Controller;

class UploadOptionsController extends Controller
{
    public function uploadOption(Request $request)
    {


        if ($request->hasFile('option')) {
            // Récupérer le fichier téléchargé
            $file = $request->file('option');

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

                        // Vérifier si le prix est bien un nombre valide
                        $prix = str_replace(',', '.', strval($row[2]));
                        if (!is_numeric($prix)) {
                            throw new Exception("Le prix n'est pas valide : " . $row[2]);
                        }

                        // Insérer les données dans la table
                        DB::table('options')->insert([
                            'code' => trim($row[0]),
                            'option' => trim($row[1]),
                            'prix' => floatval($prix),
                        ]);
                    }

                    DB::commit();
                    return redirect()->back()->with('success', 'Options importées avec succès.');
                } catch (Exception $e) {
                    DB::rollBack();
                    Log::error('Erreur lors de l\'insertion : ' . $e->getMessage());
                    return redirect()->back()->with('error', 'Erreur lors de l\'importation des options: ' . $e->getMessage());
                }
            } catch (Exception $e) {
                Log::error('Erreur lors de l\'ouverture du fichier CSV : ' . $e->getMessage());
                return redirect()->back()->with('error', 'Erreur lors de l\'ouverture du fichier CSV: ' . $e->getMessage());
            }
        }
         else {
            return redirect()->back()->with('error', 'Aucun fichier n\'a été téléchargé.');
        }
    }
}