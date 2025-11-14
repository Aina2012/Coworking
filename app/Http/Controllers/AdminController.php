<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function getPayement(){
        $admin= new Admin();
        $payement=$admin->getPayement();
        return view('admin.list_payement',['payement'=>$payement]);
    }

    public function valide_payement($id_reservation){
        $admin= new Admin();
        $admin->validation_pay($id_reservation);
        return redirect(route('list.payement'));

    }

    public function import(){
        return view('admin.import');
    }

    public function stat(){
        $admin= new Admin();
        $date=Carbon::now();
        $statistique=$admin->chiffre_a_faire($date);
        $histograme=$admin->histograme($date);
        return view('admin.statistique',[
            'date'=>$statistique['date'],
            'chiffre_a_faire'=>$statistique[' chiffre_a_faire'],
            'histograme'=>$histograme,
        ]);
    }
    public function statistique(Request $request){
        $admin= new Admin();
        $date=$request->input('date');
        $statistique=$admin->chiffre_a_faire($date);
        $histograme=$admin->histograme($date);

        return view('admin.statistique',[
            'date'=>$statistique['date'],
            'chiffre_a_faire'=>$statistique[' chiffre_a_faire'],
            'histograme'=>$histograme,
        ]);
    }

    public function details_montant(){
        $admin=new Admin();
        $details=$admin->details_montant();
        return view('admin.details_montant',[
            'total_paye'=>$details['total_paye'],
            'total_a_paye'=>$details['total_a_paye'],
        ]);
    }

    public function top_chrono(){
       $tops = DB::select('select*from v_creneaux');
       return  view('admin.top_chrono',[  'top'=>$tops]);

    }



}