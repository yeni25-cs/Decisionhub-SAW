<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Score;

class CalculationController extends Controller
{
    public function index()
    {
        $alternatives = Alternative::all();
        $criterias = Criteria::all();

        /*
        ======================
        MATRIKS KEPUTUSAN
        ======================
        */

        $matrix = [];

        foreach ($alternatives as $alternative) {

            foreach ($criterias as $criteria) {

                $score = Score::where(
                    'alternative_id',
                    $alternative->id
                )->where(
                    'criteria_id',
                    $criteria->id
                )->first();

                $matrix[$alternative->id][$criteria->id] =
                    $score ? $score->nilai : 0;
            }
        }

        /*
        ======================
        NORMALISASI
        ======================
        */

        $normalisasi = [];

        foreach ($criterias as $criteria) {

            $column = [];

            foreach ($alternatives as $alternative) {

                $column[] =
                    $matrix[$alternative->id][$criteria->id];
            }

            $max = max($column);
            $min = min($column);

            foreach ($alternatives as $alternative) {

                $nilai =
                    $matrix[$alternative->id][$criteria->id];

                if ($criteria->atribut == 'benefit') {

                    $normalisasi[$alternative->id][$criteria->id] =
                        $max == 0 ? 0 : $nilai / $max;

                } else {

                    $normalisasi[$alternative->id][$criteria->id] =
                        $nilai == 0 ? 0 : $min / $nilai;
                }
            }
        }

        /*
        ======================
        NILAI PREFERENSI
        ======================
        */

        $hasil = [];

        foreach ($alternatives as $alternative) {

            $total = 0;

            foreach ($criterias as $criteria) {

                $total +=
                    $normalisasi[$alternative->id][$criteria->id]
                    *
                    $criteria->bobot;
            }

            $hasil[] = [

                'nama' => $alternative->nama,

                'nilai' => round($total,4)

            ];
        }

        usort($hasil,function($a,$b){

            return $b['nilai'] <=> $a['nilai'];

        });

        return view(
            'calculation.index',
            compact(
                'alternatives',
                'criterias',
                'matrix',
                'normalisasi',
                'hasil'
            )
        );
    }
}