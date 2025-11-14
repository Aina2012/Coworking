<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Client  extends Authenticatable
{
    use HasFactory;
    protected $table='client';
    protected $primaryKey='id_client';
    public $timestamps=false;

    protected $fillable=['numero'];

}