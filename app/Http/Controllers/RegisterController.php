<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    //
       public function index(Request $request){

        $email = $request->input("email");
        $password = $request->input("password");
        $message = "";

        if($request->filled("email") && $request->filled("password")){

            $query = Customer::query();

            $query->where("email", "like", $email);
            

            $exist_customer = $query->exists();

            if($exist_customer === true){
                $message="Customer already exist";

                return view('register', ["message"=> $message]);
            }


            $customer = Customer::create(["email"=>$email, "password"=> $password]);
            
            $message= "$email added to DataBase";

            return view('login', ["message"=>$message]);
        }
        return view("register", ["message" => $message]);

    }
}
