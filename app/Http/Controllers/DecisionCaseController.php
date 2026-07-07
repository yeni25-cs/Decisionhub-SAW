<?php

namespace App\Http\Controllers;

use App\Models\DecisionCase;
use Illuminate\Http\Request;

class DecisionCaseController extends Controller
{
    public function index()
    {
        $cases = DecisionCase::all();
        return view('cases.index', compact('cases'));
    }

    public function create()
    {
        return view('cases.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kasus' => 'required',
            'deskripsi' => 'nullable',
        ]);

        DecisionCase::create($request->all());

        return redirect()->route('cases.index')
            ->with('success', 'Kasus berhasil ditambahkan');
    }

    public function show(DecisionCase $case)
    {
        //
    }

    public function edit(DecisionCase $case)
    {
        return view('cases.edit', compact('case'));
    }

    public function update(Request $request, DecisionCase $case)
    {
        $request->validate([
            'nama_kasus' => 'required',
            'deskripsi' => 'nullable',
        ]);

        $case->update($request->all());

        return redirect()->route('cases.index')
            ->with('success', 'Kasus berhasil diubah');
    }

    public function destroy(DecisionCase $case)
    {
        $case->delete();

        return redirect()->route('cases.index')
            ->with('success', 'Kasus berhasil dihapus');
    }
}