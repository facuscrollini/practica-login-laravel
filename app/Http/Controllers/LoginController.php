<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    //
       public function index(Request $request){
        
        $email = $request->input("email");
        $password = $request->input("password");
        $message = "";
        $query = Customer::query();

        if($request->filled("email") && $request->filled("password")){
            $query->where("email", "like", $email)
                ->where("password","like", $password);

                
                $logged = $query->exists();
                if($logged === true){
                    $message = "Bienvenido cuatrero";
                }else{
                    $message = "Intenta otra vez";
                }
        }

        

        return view('login', ["message"=> $message]);
    }
}
