<?php

namespace App\Http\Controllers\auth;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Http\Requests\LoginEtu;
use App\Http\Controllers\Controller;

class AuthEtudiant extends Controller
{
    public function login(){

        return view('client.auth_client');
    }

    public function doLogin(LoginEtu $request){

        $credentiel=$request->validated();

        $client=Client::where('numero',$credentiel['numero'])->first();

       if ($client) {
        session(['client'=>$client]);
        return redirect(route('reservation',['id_client'=>$client]));

       }else {
        Client::create([
            'numero' => $credentiel['numero'],

        ]);

        return redirect(route('reservation'))->withErrors('client not found' , 'ressayer ')->onlyInput('numero');
       }
    }
}