<?php

namespace App\Http\Controllers;

use App\Models\logo;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::get(['*']);
        return view('admin.dashboard', ['users' => $users]);
    }

    public function logo()
    {
        $logoImage = logo::get(['*']);
        return view('admin.logo-edit')->with([
            'logoImage' => $logoImage]);
    }
    public function logoPost(Request $request)
    {

        $request->validate([
            'logo-brand' => 'required|image'
        ]);

        if ($request->hasFile('logo-brand')) {
            $path = $request->file('logo-brand')->store('logo-edit', 'public');
        }

        logo::create(
            [
                'logo-brand' => $path ?? null
            ]
        );

        return redirect()->route('logo');

    }

}
