<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    // 1. Tambahkan fungsi ini agar data dari database bisa tampil di tabel
    public function index() 
    {
        $subs = Subscription::all();
        return view('subscriptions.index', compact('subs'));
    }

    // 2. Menyimpan data baru
    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required',
            'service' => 'required',
            'status' => 'required',
        ]);

        Subscription::create($request->all());

        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }

    // 3. Mengupdate data yang ada
    public function update(Request $request, $id) 
    {
        $sub = Subscription::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'service' => 'required',
            'status' => 'required',
        ]);

        $sub->update($request->all());

        return redirect()->back()->with('success', 'Data berhasil diupdate!');
    }
}