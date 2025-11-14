<?php

namespace App\Http\Controllers;

use App\Models\Mes_reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class Mes_ReserveController extends Controller
{
    public function mes_reservation(){
        $id_client = Session::get('client');
        $mes_reserve = new Mes_reservation();
        $mes_re=$mes_reserve->mes_reservation($id_client);
        return view('client.mes_reservation',['mes_re'=>$mes_re]);
    }

    public function anullation($id_reservation){
        $mes_reservation= new Mes_reservation();
        $mes_reservation->annuller_reservation($id_reservation);
        return redirect(route('mes.reservation'));
    }
}