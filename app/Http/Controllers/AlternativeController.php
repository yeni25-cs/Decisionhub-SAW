<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\DecisionCase;
use Illuminate\Http\Request;

class AlternativeController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::with('decisionCase')->get();

        return view('alternatives.index', compact('alternatives'));
    }

    public function create()
    {
        $cases = DecisionCase::all();

        return view('alternatives.create', compact('cases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'decision_case_id' => 'required',
            'kode' => 'required',
            'nama' => 'required',
        ]);

        Alternative::create($request->all());

        return redirect()->route('alternatives.index')
            ->with('success','Alternatif berhasil ditambahkan');
    }

    public function show(Alternative $alternative)
    {
        //
    }

    public function edit(Alternative $alternative)
    {
        $cases = DecisionCase::all();

        return view('alternatives.edit', compact('alternative','cases'));
    }

    public function update(Request $request, Alternative $alternative)
    {
        $request->validate([
            'decision_case_id' => 'required',
            'kode' => 'required',
            'nama' => 'required',
        ]);

        $alternative->update($request->all());

        return redirect()->route('alternatives.index')
            ->with('success','Alternatif berhasil diubah');
    }

    public function destroy(Alternative $alternative)
    {
        $alternative->delete();

        return redirect()->route('alternatives.index')
            ->with('success','Alternatif berhasil dihapus');
    }
}