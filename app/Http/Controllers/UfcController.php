<?php

namespace App\Http\Controllers;

use App\Models\ufcForm;
use Illuminate\Http\Request;

class UfcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.ufc.ufcform');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ufc.ufcform_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'short_content' => 'required',
            'content' => 'required',
            'ufcimage' => 'required|image'
        ]);

        if ($request->hasFile('ufcimage')) {
            $path = $request->file('ufcimage')->store('ufc-image', 'public');
        }

        ufcForm::create([
            'title' => $request->title,
            'short_content' => $request->short_content,
            'content' => $request->content,
            'ufcimage'=>$path ?? null
        ]);


        return redirect()->route('ufcform.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
