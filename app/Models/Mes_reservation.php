<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mes_reservation extends Model
{
    use HasFactory;

    protected $table = 'v_mes_reservation';

    public function mes_reservation($id_client){
        return DB::table('v_mes_reservation')->where('autre_client',$id_client->id_client)->get();

    }

    public function annuller_reservation($id_reservation){
        return DB::update('update reservation set statut=? where id_reservation=?',[5,$id_reservation]);
    }
}