<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCabangRequest;
use App\Http\Requests\UpdateCabangRequest;
use Illuminate\Validation\ValidationException;

class CabangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cabang = Cabang::with(['antrians' => function($query) {
            $query->where('status', 'menunggu')
              ->whereDate('created_at', now()->toDateString());
        }])->get();

        $cabang->each(function($cabang) {
            $cabang->is_active = $cabang->antrians->isNotEmpty();
        });
        return view('cabang', compact('cabang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create-cabang');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCabangRequest $request)
    {
        try {
            Cabang::create($request->validated());
       
            return redirect()->route('cabang.index')->with('success', 'Cabang created successfully.');
        } 
        catch (\Exception $e) {
            return redirect()->route('cabang.create')->with('error', 'Failed to create Cabang: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cabang $cabang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cabang $cabang)
    {
        return view('edit-cabang', compact('cabang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCabangRequest $request, Cabang $cabang)
    {
        //
        try {
            $cabang->update($request->validated());
            return redirect()->route('cabang.index')->with('success', 'Cabang updated successfully.');
        } 
        catch (\Exception $e) {
            return redirect()->route('cabang.edit', $cabang)->with('error', 'Failed to update Cabang: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cabang $cabang)
    {
        //
    }
}
