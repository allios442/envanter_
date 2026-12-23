@if ($alan === 'kullanici_sifre')
    @if (filled($deger))
        <span class="cihaz-sifre" data-sifre="{{ $deger }}">••••••••</span>
        <button type="button" class="btn btn-sm btn-outline-secondary ms-2"
                onclick="sifreGoster(this)">Göster</button>
    @else
        -
    @endif
@elseif (is_bool($deger))
    <span class="badge {{ $deger ? 'bg-success' : 'bg-secondary' }}">{{ $deger ? 'Evet' : 'Hayır' }}</span>
@else
    {{ filled($deger) ? $deger : '-' }}
@endif
