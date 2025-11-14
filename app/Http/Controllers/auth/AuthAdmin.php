<?php

namespace App\Http\Controllers\auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginAd;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthAdmin extends Controller
{
    public function admin(){
        return view('admin.auth_admin');
     }

     public function doLogin(LoginAd $request){
     
        $credentiel= $request->validated();
        if (Auth::attempt($credentiel)) {
           $request->session()->regenerate();
           $user=Auth::user();
           if($user->isAdmin()){

            return redirect()->route('list.payement');
           }else{
            return redirect()->route('layout.admin');
        }
    }
    dd("tonga");
        return back()->withErrors(['email'=>'verifier'],['password'=>'verifier'])->onlyInput();
     }

     public function insertionAd(){
      $user =User::create([
         'nom'=>'admin',
         'email'=>'admin@gmail.com',
         'password'=>Hash::make('admin'),
         'is_admin'=>true,
      ]);
      Auth::login($user);
      return redirect('/');
   }

}