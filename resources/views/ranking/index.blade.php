@extends('adminlte::page')

@section('title','Hasil Ranking')

@section('content_header')
<h1>🏆 Hasil Ranking Metode SAW</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header bg-success">

        <h3 class="card-title text-white">

            Ranking Alternatif

        </h3>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>

                    <th width="80">Rank</th>

                    <th>Kode</th>

                    <th>Nama Alternatif</th>

                    <th width="150">Nilai SAW</th>

                    <th width="180">Keterangan</th>

                </tr>

            </thead>

            <tbody>

                @foreach($hasil as $item)

                <tr>

                    <td class="text-center">

                        @if($loop->iteration==1)

                            🥇

                        @elseif($loop->iteration==2)

                            🥈

                        @elseif($loop->iteration==3)

                            🥉

                        @else

                            {{ $loop->iteration }}

                        @endif

                    </td>

                    <td>

                        {{ $item['kode'] }}

                    </td>

                    <td>

                        {{ $item['nama'] }}

                    </td>

                    <td>

                        <strong>

                            {{ number_format($item['nilai'],4) }}

                        </strong>

                    </td>

                    <td>

                        @if($loop->first)

                            <span class="badge bg-success">

                                Alternatif Terbaik

                            </span>

                        @else

                            -

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop