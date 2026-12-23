<?php

namespace App\Http\Controllers;

use App\Models\Cihaz;
use App\Models\CihazDegisiklikLog;
use App\Models\DemirbasTuru;
use App\Models\Departman;
use App\Models\IsletimSistemi;
use App\Models\Kisi;
use App\Models\OfficeSurum;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CihazController extends Controller
{
    private const GECMIS_ALAN_ESLESTIRMELERI = [
        'BİLGİSAYAR ADI' => 'bilgisayar_adi',
        'ÇİZİM PROGRAMI 1' => 'cizim_1',
        'ÇİZİM PROGRAMI 2' => 'cizim_2',
        'ÇİZİM PROGRAMI 3' => 'cizim_3',
        'Domainde mi?' => 'domaindemi',
        'Durumu' => 'durum',
        'Grafik Kartı' => 'ekran_karti',
        'IP ADRESİ' => 'ip',
        'KASA ÜZERİNDEKİ ETİKET' => 'kasa_uzerindeki_etiket',
        'LAN MAC ID ADRESİ' => 'lan_mac',
        'Lisans Durumu' => 'isletim_lisans',
        'MS OFFICE YAZILIMI' => 'office_surum',
        'NETSİS YAZILIMI' => 'netsis',
        'VİRÜS YAZILIMI' => 'kasper',
        'WI-FI MAC ID ADRESİ' => 'wifi_mac',
    ];

    // Formda checkbox olarak gelen boolean alanlar
    private const BOOLEAN_ALANLAR = ['dhcp', 'netsis', 'kasper', 'domaindemi'];

    // Kurallar aynı olan düz metin alanları (varchar 50)
    private const METIN_ALANLARI = [
        'cpu', 'hdd', 'ekran_karti', 'seri_no', 'bilgisayar_adi', 'lan_mac', 'wifi_mac',
        'cizim_1', 'cizim_2', 'cizim_3', 'kasa_uzerindeki_etiket', 'synolog',
        'office_key', 'isletim_lisans', 'kullanici_adi', 'kullanici_sifre', 'ortak_klasor',
    ];

    /**
     * Listeleme + Filtreleme (Read)
     */
    public function index(Request $request): View
    {
        $perPage = $this->sayfaBasinaSatirSayisi($request);
        $filtre = $request->only(['demirbas_turu', 'departman', 'arama']);
        $siralama = $request->query('siralama', 'etiket');
        if (! in_array($siralama, ['etiket', 'kullanici', 'tur', 'departman'], true)) {
            $siralama = 'etiket';
        }

        $cihazSorgusu = Cihaz::with(['tur', 'kisi.departman'])
            ->filtrele($filtre);

        switch ($siralama) {
            case 'kullanici':
                $cihazSorgusu
                    ->orderBy(Kisi::select('ad')->whereColumn('kisiler.kisi_id', 'cihaz.kullanici'))
                    ->orderBy(Kisi::select('soyad')->whereColumn('kisiler.kisi_id', 'cihaz.kullanici'));
                break;
            case 'tur':
                $cihazSorgusu->orderBy(
                    DemirbasTuru::select('demirbas_turu')
                        ->whereColumn('demirbas_turu.demirbas_id', 'cihaz.demirbas_turu')
                );
                break;
            case 'departman':
                $cihazSorgusu->orderBy(
                    Departman::select('departman_ad')
                        ->join('kisiler', 'kisiler.departman_id', '=', 'departman.departman_id')
                        ->whereColumn('kisiler.kisi_id', 'cihaz.kullanici')
                );
                break;
        }

        $cihazlar = $cihazSorgusu
            ->orderBy('cihaz.etiket')
            ->paginate($perPage)
            ->withQueryString();

        $turler = DemirbasTuru::orderBy('demirbas_turu')->get();
        $departmanlar = Departman::orderBy('departman_ad')->get();
        $departmanSecili = filled($filtre['departman'] ?? null);
        $aktifDepartman = $departmanSecili
            ? $departmanlar->first(
                fn (Departman $departman): bool => (string) $departman->departman_id === (string) $filtre['departman']
            )
            : null;

        return view('cihaz.index', compact(
            'cihazlar',
            'filtre',
            'siralama',
            'perPage',
            'turler',
            'departmanlar',
        ) + [
            'departmanBasligi' => $aktifDepartman?->departman_ad
                ?? ($departmanSecili ? 'Departman bulunamadı' : 'Tüm Departmanlar'),
        ]);
    }

    public function ara(Request $request): RedirectResponse
    {
        $veri = $request->validate([
            'etiket' => ['required', 'integer', 'min:1', 'max:32767', 'exists:cihaz,etiket'],
        ], [
            'required' => 'Cihaz ID alanı zorunludur.',
            'integer' => 'Cihaz ID sayı olmalıdır.',
            'min' => 'Cihaz ID en az 1 olmalıdır.',
            'max' => 'Cihaz ID en fazla 32767 olabilir.',
            'exists' => 'Bu ID ile kayıtlı cihaz bulunamadı.',
        ]);

        return redirect()->route('cihaz.show', $veri['etiket']);
    }

    /**
     * Yeni kayıt formu
     */
    public function create(): View
    {
        return view('cihaz.create', $this->secenekler());
    }

    /**
     * Yeni kaydı ekler (Create)
     */
    public function store(Request $request): RedirectResponse
    {
        DB::transaction(fn () => Cihaz::create($this->dogrula($request, true)));

        return redirect()->route('cihaz.index')->with('basari', 'Cihaz başarıyla eklendi.');
    }

    /**
     * Detay sayfası: tüm alanlar burada görünür
     */
    public function show(Cihaz $cihaz): View
    {
        $cihaz->load(['tur', 'isletim', 'office', 'kisi.departman']);
        $bolumler = $this->detayBolumleri($cihaz);
        $degisiklikGruplari = $cihaz->degisiklikler()
            ->orderByDesc('degisiklik_tarihi')
            ->orderByDesc('log_id')
            ->get()
            ->groupBy(fn (CihazDegisiklikLog $degisiklik): string => $degisiklik->degisiklik_tarihi->toDateString());

        return view('cihaz.show', [
            'cihaz' => $cihaz,
            'bolumler' => $bolumler,
            'degisiklikGruplari' => $degisiklikGruplari,
        ]);
    }

    public function degisiklik(Cihaz $cihaz, string $tarih): View
    {
        abort_unless(preg_match('/^\d{4}-\d{2}-\d{2}$/D', $tarih) === 1, 404);

        [$yil, $ay, $gun] = array_map('intval', explode('-', $tarih));
        abort_unless(checkdate($ay, $gun, $yil), 404);

        $baslangic = Carbon::createFromFormat('!Y-m-d', $tarih);
        $bitis = $baslangic->copy()->addDay();
        $degisiklikler = $cihaz->degisiklikler()
            ->where('degisiklik_tarihi', '>=', $baslangic)
            ->where('degisiklik_tarihi', '<', $bitis)
            ->orderBy('degisiklik_tarihi')
            ->orderBy('log_id')
            ->get();

        abort_if($degisiklikler->isEmpty(), 404);

        $alanEslesmeleri = array_flip(Cihaz::AUDIT_FIELD_LABELS) + self::GECMIS_ALAN_ESLESTIRMELERI;
        $gecmisLoglari = $cihaz->degisiklikler()
            ->where('degisiklik_tarihi', '>=', $bitis)
            ->where('islem', 'DEĞİŞTİ')
            ->orderByDesc('degisiklik_tarihi')
            ->orderByDesc('log_id')
            ->get();
        $snapshotAttributes = $cihaz->getAttributes();

        foreach ($gecmisLoglari as $gecmisLog) {
            $alan = $this->cihazAlani($cihaz, $gecmisLog, $alanEslesmeleri);

            if ($alan !== null && array_key_exists($alan, $snapshotAttributes)) {
                $snapshotAttributes[$alan] = $gecmisLog->eski_deger;
            }
        }

        $cihazTarihinde = clone $cihaz;
        $cihazTarihinde->setRawAttributes($snapshotAttributes, true);
        $cihazTarihinde->unsetRelations();
        $cihazTarihinde->load(['tur', 'isletim', 'office', 'kisi.departman']);
        $bolumler = $this->detayBolumleri($cihazTarihinde);
        $gosterilenAlanlar = [];

        foreach ($bolumler as $alanlar) {
            $gosterilenAlanlar += $alanlar;
        }

        $degisiklikDetaylari = [];
        $digerDegisiklikler = collect();

        foreach ($degisiklikler as $degisiklik) {
            if ($degisiklik->islem !== 'DEĞİŞTİ') {
                continue;
            }

            $alan = $this->cihazAlani($cihaz, $degisiklik, $alanEslesmeleri);

            if ($alan === null || ! array_key_exists($alan, $gosterilenAlanlar)) {
                $digerDegisiklikler->push($degisiklik);

                continue;
            }

            if (! array_key_exists($alan, $degisiklikDetaylari)) {
                $degisiklikDetaylari[$alan] = [
                    'eski_deger' => $this->gorunenDeger($alan, $degisiklik->eski_deger),
                    'yeni_deger' => null,
                    'degistiren' => null,
                    'saat' => null,
                ];
            }

            $degisiklikDetaylari[$alan]['yeni_deger'] = $this->gorunenDeger(
                $alan,
                $degisiklik->yeni_deger
            );
            $degisiklikDetaylari[$alan]['degistiren'] = $degisiklik->degistiren;
            $degisiklikDetaylari[$alan]['saat'] = $degisiklik->degisiklik_tarihi->format('H:i:s');
        }

        $cihazEklendi = $degisiklikler->contains('islem', 'EKLENDİ');

        return view('cihaz.degisiklik', compact(
            'cihaz',
            'cihazTarihinde',
            'degisiklikler',
            'degisiklikDetaylari',
            'digerDegisiklikler',
            'bolumler',
            'tarih',
            'cihazEklendi',
        ));
    }

    /**
     * Düzenleme formu
     * Route Model Binding: {cihaz} parametresi "etiket" kolonuyla otomatik çözülür.
     */
    public function edit(Cihaz $cihaz): View
    {
        return view('cihaz.edit', $this->secenekler() + compact('cihaz'));
    }

    /**
     * Kaydı günceller (Update). Etiket (PK) değiştirilemez.
     */
    public function update(Request $request, Cihaz $cihaz): RedirectResponse
    {
        DB::transaction(fn () => $cihaz->update($this->dogrula($request, false)));

        return redirect()->route('cihaz.index')->with('basari', 'Cihaz başarıyla güncellendi.');
    }

    /**
     * Kaydı siler (Delete)
     */
    public function destroy(Cihaz $cihaz): RedirectResponse
    {
        $cihaz->delete();

        return redirect()->route('cihaz.index')->with('basari', 'Cihaz silindi.');
    }

    /**
     * Dropdown'lar için ortak veriler (filtre ve formlarda kullanılır)
     */
    private function secenekler(): array
    {
        return [
            'turler' => DemirbasTuru::orderBy('demirbas_turu')->get(),
            'isletimler' => IsletimSistemi::orderBy('isletim_sistemi')->get(),
            'officeler' => OfficeSurum::orderBy('office_surum')->get(),
            'kisiler' => Kisi::with('departman')->orderBy('ad')->orderBy('soyad')->get(),
            'departmanlar' => Departman::orderBy('departman_ad')->get(),
        ];
    }

    /**
     * @return array<string, array<string, array{etiket: string, deger: mixed}>>
     */
    private function detayBolumleri(Cihaz $cihaz): array
    {
        return [
            'Genel Bilgiler' => [
                'etiket' => ['etiket' => 'Etiket No', 'deger' => $cihaz->etiket],
                'demirbas_turu' => ['etiket' => 'Demirbaş Türü', 'deger' => $cihaz->tur?->demirbas_turu],
                'marka' => ['etiket' => 'Marka', 'deger' => $cihaz->marka],
                'model' => ['etiket' => 'Model', 'deger' => $cihaz->model],
                'seri_no' => ['etiket' => 'Seri No', 'deger' => $cihaz->seri_no],
                'kasa_uzerindeki_etiket' => [
                    'etiket' => 'Kasa Üzerindeki Etiket',
                    'deger' => $cihaz->kasa_uzerindeki_etiket,
                ],
                'kullanici' => ['etiket' => 'Kullanıcı', 'deger' => $cihaz->kisi?->tam_ad],
                'departman' => [
                    'etiket' => 'Departman',
                    'deger' => $cihaz->kisi?->departman?->departman_ad,
                ],
            ],
            'Donanım' => [
                'cpu' => ['etiket' => 'CPU', 'deger' => $cihaz->cpu],
                'hdd' => ['etiket' => 'HDD', 'deger' => $cihaz->hdd],
                'ekran_karti' => ['etiket' => 'Ekran Kartı', 'deger' => $cihaz->ekran_karti],
            ],
            'Ağ' => [
                'bilgisayar_adi' => ['etiket' => 'Bilgisayar Adı', 'deger' => $cihaz->bilgisayar_adi],
                'dhcp' => ['etiket' => 'DHCP', 'deger' => $cihaz->dhcp],
                'ip' => ['etiket' => 'IP', 'deger' => $cihaz->ip],
                'lan_mac' => ['etiket' => 'LAN MAC', 'deger' => $cihaz->lan_mac],
                'wifi_mac' => ['etiket' => 'WiFi MAC', 'deger' => $cihaz->wifi_mac],
                'domaindemi' => ['etiket' => "Domain'de mi", 'deger' => $cihaz->domaindemi],
                'ortak_klasor' => ['etiket' => 'Ortak Klasör', 'deger' => $cihaz->ortak_klasor],
            ],
            'Yazılım ve Lisans' => [
                'isletim_sistemi' => [
                    'etiket' => 'İşletim Sistemi',
                    'deger' => $cihaz->isletim?->isletim_sistemi,
                ],
                'isletim_lisans' => [
                    'etiket' => 'İşletim Lisansı',
                    'deger' => $cihaz->isletim_lisans,
                ],
                'office_surum' => ['etiket' => 'Office Sürümü', 'deger' => $cihaz->office?->office_surum],
                'office_key' => ['etiket' => 'Office Key', 'deger' => $cihaz->office_key],
                'netsis' => ['etiket' => 'Netsis', 'deger' => $cihaz->netsis],
                'kasper' => ['etiket' => 'Kaspersky', 'deger' => $cihaz->kasper],
                'synolog' => ['etiket' => 'Synolog', 'deger' => $cihaz->synolog],
            ],
            'Çizim' => [
                'cizim_1' => ['etiket' => 'Çizim 1', 'deger' => $cihaz->cizim_1],
                'cizim_2' => ['etiket' => 'Çizim 2', 'deger' => $cihaz->cizim_2],
                'cizim_3' => ['etiket' => 'Çizim 3', 'deger' => $cihaz->cizim_3],
            ],
            'Kullanıcı Bilgileri' => [
                'kullanici_adi' => ['etiket' => 'Kullanıcı Adı', 'deger' => $cihaz->kullanici_adi],
                'kullanici_sifre' => ['etiket' => 'Şifre', 'deger' => $cihaz->kullanici_sifre],
            ],
        ];
    }

    /**
     * @param  array<string, string>  $alanEslesmeleri
     */
    private function cihazAlani(
        Cihaz $cihaz,
        CihazDegisiklikLog $degisiklik,
        array $alanEslesmeleri
    ): ?string {
        if ($degisiklik->alan === null) {
            return null;
        }

        if (isset($alanEslesmeleri[$degisiklik->alan])) {
            return $alanEslesmeleri[$degisiklik->alan];
        }

        return array_key_exists($degisiklik->alan, $cihaz->getAttributes())
            ? $degisiklik->alan
            : null;
    }

    private function gorunenDeger(string $alan, ?string $deger): ?string
    {
        if ($deger === null) {
            return null;
        }

        if (in_array($alan, self::BOOLEAN_ALANLAR, true)) {
            return in_array(strtolower($deger), ['1', 't', 'true', 'yes', 'evet'], true)
                ? 'Evet'
                : 'Hayır';
        }

        return $deger;
    }

    /**
     * store ve update için ortak doğrulama.
     * $yeni = true ise etiket numarası da zorunlu ve benzersiz olmalıdır.
     */
    private function dogrula(Request $request, bool $yeni): array
    {
        $kurallar = array_fill_keys(self::METIN_ALANLARI, ['nullable', 'string', 'max:50']);

        $kurallar += [
            'demirbas_turu' => ['required', 'integer', 'exists:demirbas_turu,demirbas_id'],
            'marka' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'ip' => ['nullable', 'ip'], // Serbest metin isterseniz 'string','max:50' yapın
            'office_surum' => ['nullable', 'integer', 'exists:office_surum,office_id'],
            'isletim_sistemi' => ['nullable', 'integer', 'exists:isletim_sistemi,isletim_id'],
            'kullanici' => ['nullable', 'integer', 'exists:kisiler,kisi_id'],
        ];

        // Etiket (PK) smallint olduğu için en fazla 32767
        if ($yeni) {
            $kurallar['etiket'] = ['required', 'integer', 'min:1', 'max:32767', 'unique:cihaz,etiket'];
        }

        $mesajlar = [
            'required' => ':attribute alanı zorunludur.',
            'max' => ':attribute en fazla :max karakter olabilir.',
            'etiket.max' => 'Etiket numarası en fazla 32767 olabilir.',
            'etiket.min' => 'Etiket numarası en az 1 olmalıdır.',
            'integer' => ':attribute sayı olmalıdır.',
            'unique' => 'Bu etiket numarası zaten kayıtlı.',
            'exists' => 'Seçilen :attribute geçersiz.',
            'ip' => 'Geçerli bir IP adresi giriniz.',
        ];

        $etiketler = [
            'etiket' => 'Etiket no',
            'demirbas_turu' => 'Demirbaş türü',
            'marka' => 'Marka',
            'model' => 'Model',
            'office_surum' => 'Office sürümü',
            'isletim_sistemi' => 'İşletim sistemi',
            'kullanici' => 'Kullanıcı',
            'departman' => 'Departman',

        ];

        $veri = $request->validate($kurallar, $mesajlar, $etiketler);

        // Checkbox'lar: işaretsiz ise true/false olarak kaydedilir
        foreach (self::BOOLEAN_ALANLAR as $alan) {
            $veri[$alan] = $request->boolean($alan);
        }

        return $veri;
    }
}
