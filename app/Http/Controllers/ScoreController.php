<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Score;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::all();
        $criterias = Criteria::all();

        return view('scores.index', compact(
            'alternatives',
            'criterias'
        ));
    }

    public function edit($id)
    {
        $alternative = Alternative::findOrFail($id);
        $criterias = Criteria::all();

        return view('scores.edit', compact(
            'alternative',
            'criterias'
        ));
    }

    public function update(Request $request, $id)
    {
        foreach ($request->nilai as $criteria_id => $nilai) {

            Score::updateOrCreate(

                [
                    'alternative_id' => $id,
                    'criteria_id' => $criteria_id
                ],

                [
                    'nilai' => $nilai
                ]
            );
        }

        return redirect()->route('scores.index')
            ->with('success','Penilaian berhasil disimpan');
    }
}