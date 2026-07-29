<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class PengurusController extends Controller
{
    public function index()
    {
        $penguruses = Pengurus::with('jabatan')->get();
        return view('admin.pengurus.index', compact('penguruses'));
    }

    public function create()
    {
        $jabatans = Jabatan::all();
        return view('admin.pengurus.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jabatan_id' => 'required',
            'name' => 'required|max:100',
            'description' => 'nullable|max:255',
            'salary' => 'required|numeric'
        ]);
        
        Pengurus::create(array_merge($request->all(), ['created_by' => 'Admin']));
        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus ditambahkan.');
    }

    public function edit(Pengurus $pengurus)
    {
        $jabatans = Jabatan::all();
        return view('admin.pengurus.edit', compact('pengurus', 'jabatans'));
    }

    public function update(Request $request, Pengurus $pengurus)
    {
        $request->validate([
            'jabatan_id' => 'required',
            'name' => 'required|max:100',
            'description' => 'nullable|max:255',
            'salary' => 'required|numeric'
        ]);

        $pengurus->update(array_merge($request->all(), ['updated_by' => 'Admin']));
        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus diubah.');
    }

    public function destroy(Pengurus $pengurus)
    {
        $pengurus->delete();
        return redirect()->route('admin.pengurus.index')->with('success', 'Data dihapus.');
    }
}