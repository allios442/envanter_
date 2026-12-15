@props(['ad', 'baslik', 'secenekler', 'anahtar', 'gorunen', 'deger' => null, 'zorunlu' => false, 'sutun' => 'col-md-4'])

<div class="{{ $sutun }}">
    <label for="{{ $ad }}" class="form-label">
        {{ $baslik }} @if ($zorunlu)<span class="text-danger">*</span>@endif
    </label>
    <select id="{{ $ad }}" name="{{ $ad }}" class="form-select @error($ad) is-invalid @enderror">
        <option value="">Seçiniz</option>
        @foreach ($secenekler as $s)
            <option value="{{ $s->$anahtar }}" @selected((string) old($ad, $deger) === (string) $s->$anahtar)>
                {{ $s->$gorunen }}
            </option>
        @endforeach
    </select>
    @error($ad)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>