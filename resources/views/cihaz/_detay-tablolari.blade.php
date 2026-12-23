<div class="row g-3">
    @foreach ($bolumler as $baslik => $alanlar)
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header"><strong>{{ $baslik }}</strong></div>
                <table class="table table-sm mb-0 {{ $gecmisGorunumu ? 'gecmis-detay-tablosu' : '' }}">
                    @if ($gecmisGorunumu)
                        <thead>
                            <tr>
                                <th></th>
                                <th>Eski Değer</th>
                                <th>Bu Tarihte</th>
                            </tr>
                        </thead>
                    @endif
                    <tbody>
                        @foreach ($alanlar as $alan => $detay)
                            @php($degisiklik = $degisiklikDetaylari[$alan] ?? null)
                            <tr>
                                <th class="w-50 fw-normal text-muted">{{ $detay['etiket'] }}</th>
                                @if ($gecmisGorunumu && $degisiklik !== null)
                                    <td class="gecmis-eski-deger">
                                        @include('cihaz._detay-deger', [
                                            'alan' => $alan,
                                            'deger' => $degisiklik['eski_deger'],
                                            'cihaz' => $cihaz,
                                        ])
                                    </td>
                                    <td class="gecmis-yeni-deger">
                                        @include('cihaz._detay-deger', [
                                            'alan' => $alan,
                                            'deger' => $degisiklik['yeni_deger'],
                                            'cihaz' => $cihaz,
                                        ])
                                        @if (! empty($degisiklik['degistiren']))
                                            <small class="text-muted d-block mt-1">
                                                {{ $degisiklik['degistiren'] }}
                                                @if (! empty($degisiklik['saat']))
                                                    · {{ $degisiklik['saat'] }}
                                                @endif
                                            </small>
                                        @endif
                                    </td>
                                @else
                                    <td @if ($gecmisGorunumu) colspan="2" @endif>
                                        @include('cihaz._detay-deger', [
                                            'alan' => $alan,
                                            'deger' => $detay['deger'],
                                            'cihaz' => $cihaz,
                                        ])
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>

@once
    @push('scriptler')
        <script>
            function sifreGoster(btn) {
                const el = btn.closest('td').querySelector('.cihaz-sifre');
                const aciyor = btn.dataset.acik !== '1';
                el.textContent = aciyor ? el.dataset.sifre : '••••••••';
                btn.textContent = aciyor ? 'Gizle' : 'Göster';
                btn.dataset.acik = aciyor ? '1' : '0';
            }
        </script>
    @endpush
@endonce
