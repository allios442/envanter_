<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
    <div class="small text-muted d-flex flex-wrap align-items-center gap-1">
        <span>
            {!! __('Showing') !!}
            {{ $paginator->firstItem() ?? 0 }}
            {!! __('to') !!}
        </span>
        <form method="GET" action="{{ url()->current() }}" class="m-0">
            @foreach (request()->except(['page', 'per_page']) as $alan => $deger)
                @if (is_scalar($deger))
                    <input type="hidden" name="{{ $alan }}" value="{{ $deger }}">
                @endif
            @endforeach
            <label for="sayfaBasinaSatirSayisi" class="visually-hidden">Sayfa başına satır sayısı</label>
            <select id="sayfaBasinaSatirSayisi" name="per_page"
                    class="form-select form-select-sm d-inline-block w-auto"
                    aria-label="Sayfa başına satır sayısı"
                    onchange="this.form.submit()">
                @foreach ([10, 20, 50, 100] as $adet)
                    <option value="{{ $adet }}" @selected($perPage === $adet)>{{ $adet }}</option>
                @endforeach
            </select>
        </form>
        <span>{!! __('of') !!} {{ $paginator->total() }} {!! __('results') !!}</span>
    </div>

    <div>
        {{ $paginator->links('pagination::bootstrap-5') }}
    </div>
</div>
