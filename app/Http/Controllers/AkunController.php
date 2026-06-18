<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAkunRequest;
use App\Http\Requests\UpdateAkunRequest;

class AkunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       
        $akun = User::whereNot('id',Auth::user()->id)->with(['cabang'])->get();
        return view('akun', compact('akun'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $cabang = Cabang::all();
        return view('create-akun', compact('cabang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAkunRequest $request)
    {
        //
        try {
            
            User::create($request->validated());
            return redirect()->route('akun.index')->with('success', 'Akun created successfully.');
        } 
        catch (\Exception $e) {
            return redirect()->route('akun.create')->with('error', 'Failed to create Akun: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $akun)
    {
        //
        $cabang = Cabang::all();
        return view('edit-akun', compact('akun','cabang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAkunRequest $request, $user)
    {
        //
        try {

            $validated = $request->validated();
            if (empty($validated['password'])) {
                unset($validated['password']);
            }
            User::find($user)->update($validated);
            return redirect()->route('akun.index')->with('success', 'Akun updated successfully.');
        } 
        catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', 'Failed to update Akun: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
