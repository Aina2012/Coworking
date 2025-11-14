<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Espace extends Model
{
    use HasFactory;

    public static function getEspace(){
        return DB::table('espace_travaille')->get();
    }
}