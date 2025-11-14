<?php

namespace App\Http\Controllers;

use App\Models\ResetBase;
use Illuminate\Http\Request;

class ResetController extends Controller
{
    public function index(){
        return view('reinsitilisation');
    }

       public function reset_database(){
        $reset=new ResetBase();
        $re=$reset->resetBase();

        return redirect()->intended('/admin/list_paye');
       }
}