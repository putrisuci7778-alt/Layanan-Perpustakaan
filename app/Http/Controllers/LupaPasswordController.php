<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;

class LupaPasswordController extends Controller
{
    
    use SendsPasswordResetEmails;

    
    public function showLinkRequestForm()
    {
        return view('auth.lupa_password');
    }
}