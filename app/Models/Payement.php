<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Payement extends Model
{
    use HasFactory;
    protected $table='payement';
    protected $priamaryKey='id_payement';
    public $timestamps=false;
    protected $fillable=[
        'reference_paiement',
        'reference_reservation',
        'date_payement',
    ];

    public function insertPayement($reference_payement,$id_reservation){
        $reservation=DB::table('reservation')->where('id_reservation',$id_reservation)->first();

        DB::update('update reservation set statut=? where id_reservation=? ',[3,$id_reservation]);

        return DB::table('payement')->insert([
            'reference_paiement'=>$reference_payement,
            'reference_reservation'=>$reservation->reference_reservation,
        ]);


    }
}
