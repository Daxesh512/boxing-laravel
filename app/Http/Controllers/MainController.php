<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MainController extends Controller
{
  
    public function index()
    {
        $users = User::query();
        return view('index',['users'=>$users]);
    }

    public function ufcwar(){
        return view('ufcwar');
    }
}
