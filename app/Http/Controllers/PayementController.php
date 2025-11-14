<?php

namespace App\Http\Controllers;

use Faker\Provider\ar_EG\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Payement;

class PayementController extends Controller
{
    public function payement($id_reservation){
        $reservation=DB::table('v_mes_reservation')->where('id_reservation',$id_reservation)->get();
        return view('client.payement',['reservation'=>$reservation , 'id_reservation'=>$id_reservation]);
    }

    public function insert_payement(Request $request ,$id_reservation){
        $request->validate([
            'reference'=>'required',
        ]);
        $reference_payement=$request->input('reference');
        $payement=new Payement();
        $payement->insertPayement($reference_payement,$id_reservation);
        return redirect(route('mes.reservation'));
    }
}