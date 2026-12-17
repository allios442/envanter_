<?php

namespace App\Http\Controllers;

use App\Models\Cihaz;
use App\Models\DemirbasTuru;
use App\Models\Departman;
use App\Models\IsletimSistemi;
use App\Models\Kisi;
use App\Models\OfficeSurum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CihazController extends Controller
{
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
            ->paginate(50)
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
            'turler',
            'departmanlar',
        ) + [
            'departmanBasligi' => $aktifDepartman?->departman_ad
                ?? ($departmanSecili ? 'Departman bulunamadı' : 'Tüm Departmanlar'),
        ]);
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
        Cihaz::create($this->dogrula($request, true));

        return redirect()->route('cihaz.index')->with('basari', 'Cihaz başarıyla eklendi.');
    }

    /**
     * Detay sayfası: tüm alanlar burada görünür
     */
    public function show(Cihaz $cihaz): View
    {
        $cihaz->load(['tur', 'isletim', 'office', 'kisi.departman']);

        return view('cihaz.show', [
            'cihaz' => $cihaz,
            'departmanlar' => Departman::orderBy('departman_ad')->get(),
        ]);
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
        $cihaz->update($this->dogrula($request, false));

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
