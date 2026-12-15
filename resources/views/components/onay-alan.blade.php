@props(['ad', 'baslik', 'deger' => false, 'sutun' => 'col-md-3'])

<div class="{{ $sutun }}">
    <div class="form-check form-switch mt-md-4 pt-md-2">
        {{-- İşaretsiz checkbox form ile gönderilmez; hidden alan "0" gönderir
             (doğrulama hatasından sonra eski değerin doğru dönmesi için de gerekli) --}}
        <input type="hidden" name="{{ $ad }}" value="0">
        <input type="checkbox" class="form-check-input" id="{{ $ad }}" name="{{ $ad }}" value="1"
               @checked(old($ad, $deger))>
        <label class="form-check-label" for="{{ $ad }}">{{ $baslik }}</label>
    </div>
</div>