 @foreach($leaderboard as $key => $value)
    <div class="rank-card @if($key == 0) text-white  bg-success @elseif($noLapak && strtolower($noLapak) == strtolower($value->lapak->no_lapak) || ($noLapak && $noLapak != '' && str_contains(strtolower($value->member->nama_member), strtolower($noLapak)))) bg-warning text-dark @endif">
        <div class="rank-number">{{ $key+1 }}</div>
        <div class="rank-content">
            <strong>{{ $value->ismember->nama_member }} {{$value->lapak->alias ? ' | '.$value->lapak->alias : ''}}</strong>
            <p><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $value->lapak->no_lapak }} | <i class="fa fa-clock" aria-hidden="true"></i> {{ date('H:i', strtotime($value->tanggal_waktu_input)) }}</p>
        </div>
        <div class="rank-weight">{{ $value->berat }} KG</div>
    </div>
 @endforeach