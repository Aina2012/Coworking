<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Admin extends Model
{
    use HasFactory;

    public function getPayement(){
        return DB::table('reservation')->where('statut',3)->get();
    }

    public function validation_pay($id_reservation){
          return DB::update('update reservation set statut=? where id_reservation=? ',[4,$id_reservation]);
    }
    public function chiffre_a_faire($date){
        $resultat =[];
        $chiffre_a_faire=0;


        $condition=DB::select('select *from v_mes_reservation where date_reservation=?',[$date]);
        foreach($condition as $stat){
                if($stat->statut=='fait' || $stat->statut=='paye'){
                    $chiffre_a_faire+=$stat->montant;
                }
        }
        return $resultat=[
            ' chiffre_a_faire'=>$chiffre_a_faire,
            'date'=>$date,
            'deatail_reservation'=>$condition

        ];
    }


    public function histograme($date){
        return DB::select('SELECT * FROM v_statistique WHERE date_reservation = ?', [$date]);

    }

    public function details_montant(){
        $stat=DB::select('select*from v_mes_reservation ');
        $resultat=[];
        $total_paye=0;
        $total_a_paye=0;
        foreach($stat as $statistique){
            if($statistique->statut=='a payer' || $statistique->statut=='en attente'){
                $total_a_paye +=$statistique->montant;
            }

            if ($statistique->statut=='paye' || $statistique->statut=='fait' ?? 0) {
                $total_paye +=$statistique->montant;
            }
        }

        return $resultat=[
            'total_paye'=>$total_paye,
            'total_a_paye'=>$total_a_paye,

        ];
    }

}