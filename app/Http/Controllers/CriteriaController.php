<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\DecisionCase;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $criterias = Criteria::with('decisionCase')->get();

        return view('criterias.index', compact('criterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cases = DecisionCase::all();

        return view('criterias.create', compact('cases'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'decision_case_id' => 'required',
            'kode'             => 'required',
            'nama'             => 'required',
            'atribut'          => 'required',
            'bobot'            => 'required|numeric',
        ]);

        Criteria::create($request->all());

        return redirect()
            ->route('criterias.index')
            ->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Criteria $criteria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Criteria $criteria)
    {
        $cases = DecisionCase::all();

        return view('criterias.edit', compact('criteria', 'cases'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Criteria $criteria)
    {
        $request->validate([
            'decision_case_id' => 'required',
            'kode'             => 'required',
            'nama'             => 'required',
            'atribut'          => 'required',
            'bobot'            => 'required|numeric',
        ]);

        $criteria->update($request->all());

        return redirect()
            ->route('criterias.index')
            ->with('success', 'Data kriteria berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Criteria $criteria)
    {
        $criteria->delete();

        return redirect()
            ->route('criterias.index')
            ->with('success', 'Data kriteria berhasil dihapus.');
    }
}