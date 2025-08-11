<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan PDF PFC</title>

    <style>

        body{
            margin-left: 35px;
            margin-right: 35px;
        }

        .table-data, table, td, th{
            border: 0px solid;
            padding: 5px;
        }

        .table-data, table{
            width: 100%;
            border-collapse: collapse;
        }

        .table-leaderboard td, th{
            border: 1px solid;
            padding: 5px;
        }

        .table-leaderboard thead tr{
            background-color: #84abe8;
        }

        .table-leaderboard{
            width: 100%;
            border-collapse: collapse;
            position: relative;
            bottom: 12px;
        }

        .heading{
            text-align: center;
        }

        .text-center{
            text-align: center;
        }

    </style>

</head>
<body>
    <div class="heading">
        <h2>
            <span style="display: block">{{$laporan_nama}}</span> 
            <span style="display: block">{{ $event->nama_perlombaan }}</span>
        </h2>
    </div>
    <hr style="background-color: black; position: relative; bottom: 12px;">
    <div>
        <table class="table-data">
            <tbody>
                <tr>
                    <td style="width: 30%">Nama Event</td>    
                    <td>: {{ $event->nama_perlombaan }}</td>    
                </tr>  
                <tr>
                    <td>Tanggal Pelaksanaan</td>    
                    <td>: {{ $tanggal_mulai }}</td>    
                </tr>  
                <tr>
                    <td>Jenis Lomba</td>    
                    <td>: {{ $event->getJenisLomba->nama_lomba }}</td>    
                </tr>  
                <tr>
                    <td>Petugas Piket</td>    
                    <td>: {{ $event->getPetugasPFC->nama_member }}</td>    
                </tr>  
                <tr>
                    <td>Total Peserta</td>    
                    <td>: {{ count($event->getPendaftarans) }}</td>    
                </tr>  
                <tr>
                    <td>Total Lapak Terisi</td>    
                    <td>: {{ $jumlahLapakTerisi }}</td>    
                </tr>  
                <tr>
                    <td>Total Strike</td>    
                    <td>: {{ count($strikeList) }}</td>    
                </tr>  
                <tr>
                    <td>Jam Mulai – Selesai</td>    
                    <td>: {{ $jam_mulai_selsai }}</td>    
                </tr>  
            </tbody>
        </table>
    </div>
    <div>
        <li id="title"><h3>Strike Leaderboard</h3></li>
        <table class="table-leaderboard">
            <thead>
                <tr>
                    <th>Ranking</th>
                    <th>Nama Peserta</th>
                    <th>Lapak</th>
                    <th>Berat (Kg)</th>
                    <th>Jam</th>
                </tr>
            </thead>
            <tbody>
                @if (count($strikeList) < 1 )
                    <tr>
                        <td colspan="5" class="text-center">Data tidak ditemukan</td>
                    </tr>
                @else
                    @foreach ($strikeList as $key => $item)
                        @if ($key < 10)    
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td>
                                    {{ $item->ismember->nama_member }} 
                                    {{ $item->lapak->alias ? ' | '.$item->lapak->alias : '' }}
                                </td>
                                <td class="text-center">{{ $item->lapak->no_lapak }}</td>
                                <td class="text-center">{{ $item->berat }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_waktu_input)->format('H:i:s') }}</td>
                            </tr>
                        @endif
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div>
        <li><h3>Strike Peserta</h3></li>
        <table class="table-leaderboard">
            <thead>
                <tr>
                    <th rowspan="2" style="width:8%;">No</th>
                    <th rowspan="2" style="width:50%;">Nama Peserta</th>
                    <th rowspan="2" style="width:13%;">Jumlah Strike</th>
                    <th colspan="2">Strike</th>
                </tr>
                <tr>
                    <th>Akumulasi (Kg)</th>
                    <th>Terberat (Kg)</th>
                </tr>
            </thead>
            <tbody>
                @if (count($event->getPendaftarans) < 1)
                    <tr>
                        <td colspan="5" class="text-center">Data tidak ditemukan</td>
                    </tr>
                @else
                    @foreach ($event->getPendaftarans as $item => $value)    
                        @php
                            $arrayCount = [];
                            $arraySum = [];
                            $arrayOne = [];
                            $jumlah_lapak = count($value->getLisNoLapak);
                            for ($i=0; $i <= ($jumlah_lapak - 1); $i++) { 
                                if (count($value->getLisNoLapak[$i]->getStrikeList) > 0) {
                                    array_push($arrayCount, $value->getLisNoLapak[$i]->getStrikeList->count());
                                    array_push($arraySum, $value->getLisNoLapak[$i]->getStrikeList->sum('berat'));
                                    foreach ($value->getLisNoLapak[$i]->getStrikeList->pluck('berat')->toArray() as $key => $val) {
                                        array_push($arrayOne, $val);
                                    }
                                }
                            }
                            rsort($arrayOne);
                        @endphp
                        <tr>
                            <td class="text-center" style="width:8%;">{{ $item + 1 }}</td>
                            <td>{{ $value->getMember->nama_member }}</td>
                            <td class="text-center" style="width:10%;">{{ array_sum($arrayCount) }}</td>
                            <td class="text-center">{{ array_sum($arraySum) }}</td>
                            <td class="text-center">{{ $arrayOne[0] ?? 0}}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>