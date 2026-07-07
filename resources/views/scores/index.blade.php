@extends('adminlte::page')

@section('title','Penilaian')

@section('content_header')
<h1>Data Penilaian</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Penilaian Alternatif</h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Alternatif</th>

                    @foreach($criterias as $criteria)

                        <th>{{ $criteria->kode }}</th>

                    @endforeach

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($alternatives as $alternative)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $alternative->nama }}</td>

                    @foreach($criterias as $criteria)

                        @php
                            $score = \App\Models\Score::where(
                                'alternative_id',$alternative->id
                            )->where(
                                'criteria_id',$criteria->id
                            )->first();
                        @endphp

                        <td>

                            {{ $score->nilai ?? '-' }}

                        </td>

                    @endforeach

                    <td>

                        <a href="{{ route('scores.edit',$alternative->id) }}"
                           class="btn btn-warning btn-sm">

                            Edit Nilai

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop