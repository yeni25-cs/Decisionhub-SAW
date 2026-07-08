<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Score;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller

{
    public function index()
    {
        $case = \App\Models\DecisionCase::first();

        $alternatives = Alternative::where(
            'decision_case_id',
            $case->id
        )->get();

        $criterias = Criteria::where(
            'decision_case_id',
            $case->id
        )->get();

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

                'kode' => $alternative->kode,

                'nama' => $alternative->nama,

                'nilai' => round($total,4)

            ];
        }

        usort($hasil,function($a,$b){

            return $b['nilai'] <=> $a['nilai'];

        });

        return view(
    'report.index',
    compact(
        'case',
        'alternatives',
        'criterias',
        'matrix',
        'normalisasi',
        'hasil'
    )
);
    }

public function pdf()
{
    $case = \App\Models\DecisionCase::first();

    $alternatives = Alternative::where(
        'decision_case_id',
        $case->id
    )->get();

    $criterias = Criteria::where(
        'decision_case_id',
        $case->id
    )->get();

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
    HASIL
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

            'kode' => $alternative->kode,

            'nama' => $alternative->nama,

            'nilai' => round($total,4)

        ];
    }

    usort($hasil,function($a,$b){

        return $b['nilai'] <=> $a['nilai'];

    });

    $pdf = Pdf::loadView(
        'report.pdf',
        compact(
            'case',
            'alternatives',
            'criterias',
            'matrix',
            'normalisasi',
            'hasil'
        )
    );

    return $pdf->download('Laporan-SAW.pdf');
}
}