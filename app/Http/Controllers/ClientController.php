<?php

namespace App\Http\Controllers;

use App\Models\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Reservation;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Exception;


use App\Models\ResetBase;

class ClientController extends Controller
{
   public function reservation($id_espace,$date){
       $espace=DB::table('espace_travaille')->where('id_espace',$id_espace)->first();
        $id_client=DB::table('client')->get();
        $options=DB::table('options')->get();
        $client=Session::get('client');
        return view('reservation',
                    [
                        'options'=>$options,
                        'date'=>$date,
                        'espace'=>$espace,
                        'id_espace'=>$id_espace,
                        'client'=>$id_client,
                        'id_client'=>$client,
                    ]

                );
   }

   public function insert_reservation(Request $request,$id_espace,$date){
        $request->validate([
            'heure_debut'=>'required',
            'duree' =>'required',
            'client'=>'',
        ]);

        $option= new Options();
        $options=$option->getOptions();

        $reservation= new Reservation();
        $horaire=$reservation->getReservation($date,$id_espace);

            $opti=$request->input('options',[]);
            $heure_debut=intval($request->input('heure_debut'));
            $duree=intval($request->input('duree'));
            $autre_client= $request->input('client');
            $res = $reservation->getDispo($horaire,$heure_debut,$duree);
            $id_client=Session::get('client');
        $rese=new Reservation();
    try{
        $rese->insertReservation2($id_client,$date,$id_espace,$opti,$heure_debut,$duree,$autre_client);
    }
    catch (Exception $e){

                Session::flash('errerur',"il y une erreur");
                return back()->withErrors(['heure_debut' => 'Cette heure est déjà réservée. Veuillez choisir un autre créneau.'])->withInput();
            }
            return redirect(route('reservation'));

   }


}
