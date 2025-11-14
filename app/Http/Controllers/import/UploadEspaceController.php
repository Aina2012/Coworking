<?php

namespace App\Http\Controllers\import;

use Illuminate\Http\Request;
use SplFileObject;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Exception;

class UploadEspaceController extends Controller
{
    public function uploadEspace(Request $request)
    {
        if ($request->hasFile('espace')) {
            $file = $request->file('espace');
            $directory = storage_path('app/csv_files');
            if (!file_exists($directory)) {
                mkdir($directory, 0775, true);
            }
            $file->move($directory, $file->getClientOriginalName());
            $filePath = $directory . '/' . $file->getClientOriginalName();

            Log::info("Fichier déplacé à : " . $filePath);

            try {
                $file = new SplFileObject($filePath);
                $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);

                $data = [];


                foreach ($file as $row) {
                    if (isset($row[0]) && count($row) === 2) {
                        $data[] = $row;
                    }
                }
                if (empty($data)) {
                    return redirect()->back()->with('error', 'Le fichier CSV est vide.');
                }

                array_shift($data);

                Log::info("Données nettoyées : " . json_encode($data));

                DB::beginTransaction();

                try {
                    foreach ($data as $row) {
                        Log::info("Insertion en base : " . json_encode($row));

                        $prix_heure = str_replace(',', '.', strval($row[1]));
                        if (!is_numeric($prix_heure)) {
                            throw new Exception("Le prix_heure n'est pas valide : " . $row[1]);
                        }

                        DB::table('espace_travaille')->insert([
                            'nom' => trim($row[0]),
                            'prix_heure' => floatval($prix_heure),
                        ]);
                    }

                    DB::commit();
                    return redirect()->back()->with('success', 'Espaces importés avec succès.');
                } catch (Exception $e) {
                    DB::rollBack();
                    Log::error('Erreur lors de l\'insertion : ' . $e->getMessage());
                    return redirect()->back()->with('error', 'Erreur lors de l\'importation des espaces: ' . $e->getMessage());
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