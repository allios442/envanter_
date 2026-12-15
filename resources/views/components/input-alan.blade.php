@props(['ad', 'baslik', 'deger' => null, 'tip' => 'text', 'zorunlu' => false, 'readonly' => false, 'sutun' => 'col-md-4'])

<div class="{{ $sutun }}">
    <label for="{{ $ad }}" class="form-label">
        {{ $baslik }} @if ($zorunlu)<span class="text-danger">*</span>@endif
    </label>
    <input type="{{ $tip }}" id="{{ $ad }}" name="{{ $ad }}" value="{{ old($ad, $deger) }}"
           @readonly($readonly)
           {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($ad), 'bg-light' => $readonly]) }}>
    @error($ad)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>