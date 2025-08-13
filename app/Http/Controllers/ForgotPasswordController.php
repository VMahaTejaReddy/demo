<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function forgetPassword(){
        return view("resetPassword");
    }

    public function forgotPasswordPost(Request $request){
        
    }
}
