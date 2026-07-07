@extends('adminlte::page')

@section('title','Perhitungan SAW')

@section('content_header')
<h1>Perhitungan Metode SAW</h1>
@stop

@section('content')

{{-- ====================== --}}
{{-- MATRIKS KEPUTUSAN --}}
{{-- ====================== --}}

<div class="card">
    <div class="card-header bg-primary">
        <h3 class="card-title">Matriks Keputusan</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

            <tr>

                <th>Alternatif</th>

                @foreach($criterias as $criteria)

                    <th>{{ $criteria->kode }}</th>

                @endforeach

            </tr>

            </thead>

            <tbody>

            @foreach($alternatives as $alternative)

                <tr>

                    <td>{{ $alternative->nama }}</td>

                    @foreach($criterias as $criteria)

                        <td>

                            {{ $matrix[$alternative->id][$criteria->id] }}

                        </td>

                    @endforeach

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>


{{-- ====================== --}}
{{-- NORMALISASI --}}
{{-- ====================== --}}

<div class="card">

    <div class="card-header bg-success">

        <h3 class="card-title">

            Matriks Normalisasi

        </h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

            <tr>

                <th>Alternatif</th>

                @foreach($criterias as $criteria)

                    <th>{{ $criteria->kode }}</th>

                @endforeach

            </tr>

            </thead>

            <tbody>

            @foreach($alternatives as $alternative)

                <tr>

                    <td>{{ $alternative->nama }}</td>

                    @foreach($criterias as $criteria)

                        <td>

                            {{ number_format($normalisasi[$alternative->id][$criteria->id],4) }}

                        </td>

                    @endforeach

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>


{{-- ====================== --}}
{{-- RANKING --}}
{{-- ====================== --}}

<div class="card">

    <div class="card-header bg-warning">

        <h3 class="card-title">

            Hasil Perankingan SAW

        </h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Ranking</th>

                    <th>Alternatif</th>

                    <th>Nilai Preferensi</th>

                </tr>

            </thead>

            <tbody>

            @foreach($hasil as $item)

                <tr>

                    <td>

                        {{ $loop->iteration }}

                    </td>

                    <td>

                        {{ $item['nama'] }}

                    </td>

                    <td>

                        <b>{{ $item['nilai'] }}</b>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop