<?php

namespace App\Http\Controllers\import;

use Illuminate\Http\Request;
use SplFileObject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\ImportReservation;

class UploadReservationsController extends Controller
{

    public function uploadReservation(Request $request)
    {

        if ($request->hasFile('reservation')) {
            // Récupérer le fichier téléchargé
            $file = $request->file('reservation');
            $importReservation = new ImportReservation();

            $importReservation ->processCSVFile($file);
            return redirect()->back();
        } else {
            return redirect()->back()->with('error', 'Aucun fichier n\'a été téléchargé.');
        }
    }
}