<?php

namespace App\Http\Controllers;

use App\Models\Espace;
use App\Models\Reservation;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
   public function allReservation(Request $request){
    $date=$request->input('date');
    $reservation = new Reservation();
    $id_client = Session::get('client');
    $reserve=$reservation->getStatut_Espace($date);
    return view('liste_reservation',
            [
                'reserve'=>$reserve,
                'date'=>$date,
                'id_client'=>$id_client,
            ]);
   }




}