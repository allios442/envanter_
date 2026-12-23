<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Cihaz extends Model
{
    protected $table = 'cihaz';

    protected $primaryKey = 'etiket';   // PK: etiket numarası

    public $incrementing = false;       // serial değil, elle girilir

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'etiket', 'kullanici', 'demirbas_turu', 'marka', 'model', 'cpu', 'hdd', 'ekran_karti',
        'seri_no', 'bilgisayar_adi', 'dhcp', 'ip', 'lan_mac', 'wifi_mac',
        'cizim_1', 'cizim_2', 'cizim_3', 'kasa_uzerindeki_etiket', 'netsis',
        'synolog', 'kasper', 'office_surum', 'office_key', 'isletim_sistemi',
        'isletim_lisans', 'domaindemi', 'kullanici_adi', 'kullanici_sifre', 'ortak_klasor',
    ];

    // Boolean kolonlar PHP tarafında true/false olarak okunur
    protected $casts = [
        'dhcp' => 'boolean',
        'netsis' => 'boolean',
        'kasper' => 'boolean',
        'domaindemi' => 'boolean',
    ];

    // Şifre, toArray()/JSON çıktılarında yanlışlıkla sızmasın
    protected $hidden = ['kullanici_sifre'];

    private array $auditOriginal = [];

    protected static function booted(): void
    {
        static::created(function (Cihaz $cihaz): void {
            $cihaz->degisiklikler()->create([
                'degisiklik_tarihi' => now(),
                'degistiren' => $cihaz->degistiren(),
                'islem' => 'EKLENDİ',
                'revizyon' => Str::random(20),
            ]);
        });

        static::updating(function (Cihaz $cihaz): void {
            $cihaz->auditOriginal = $cihaz->getRawOriginal();
        });

        static::updated(function (Cihaz $cihaz): void {
            $degisenAlanlar = $cihaz->getChanges();
            $revizyon = Str::random(20);
            $tarih = now();
            $degistiren = $cihaz->degistiren();

            foreach ($degisenAlanlar as $alan => $yeniDeger) {
                if ($alan === 'etiket') {
                    continue;
                }

                $cihaz->degisiklikler()->create([
                    'degisiklik_tarihi' => $tarih,
                    'degistiren' => $degistiren,
                    'islem' => 'DEĞİŞTİ',
                    'alan' => self::AUDIT_FIELD_LABELS[$alan] ?? $alan,
                    'eski_deger' => self::degisiklikDegeri($cihaz->auditOriginal[$alan] ?? null),
                    'yeni_deger' => self::degisiklikDegeri($yeniDeger),
                    'sekme' => self::DEGISIKLIK_SEKMELERI[$alan] ?? null,
                    'revizyon' => $revizyon,
                ]);
            }

            $cihaz->auditOriginal = [];
        });
    }

    public const AUDIT_FIELD_LABELS = [
        'demirbas_turu' => 'Demirbaş Türü',
        'marka' => 'Marka',
        'model' => 'Model',
        'seri_no' => 'Seri No',
        'kasa_uzerindeki_etiket' => 'Kasa Üzerindeki Etiket',
        'kullanici' => 'Kullanıcı',
        'cpu' => 'CPU',
        'hdd' => 'HDD',
        'ekran_karti' => 'Ekran Kartı',
        'bilgisayar_adi' => 'Bilgisayar Adı',
        'dhcp' => 'DHCP',
        'ip' => 'IP',
        'lan_mac' => 'LAN MAC',
        'wifi_mac' => 'WiFi MAC',
        'domaindemi' => "Domain'de mi",
        'ortak_klasor' => 'Ortak Klasör',
        'isletim_sistemi' => 'İşletim Sistemi',
        'isletim_lisans' => 'İşletim Lisansı',
        'office_surum' => 'Office Sürümü',
        'office_key' => 'Office Key',
        'netsis' => 'Netsis',
        'kasper' => 'Kaspersky',
        'synolog' => 'Synolog',
        'cizim_1' => 'Çizim 1',
        'cizim_2' => 'Çizim 2',
        'cizim_3' => 'Çizim 3',
        'kullanici_adi' => 'Kullanıcı Adı',
        'kullanici_sifre' => 'Kullanıcı Şifresi',
    ];

    private const DEGISIKLIK_SEKMELERI = [
        'demirbas_turu' => 'Genel Bilgiler',
        'marka' => 'Genel Bilgiler',
        'model' => 'Genel Bilgiler',
        'seri_no' => 'Genel Bilgiler',
        'kasa_uzerindeki_etiket' => 'Genel Bilgiler',
        'kullanici' => 'Genel Bilgiler',
        'cpu' => 'Donanım',
        'hdd' => 'Donanım',
        'ekran_karti' => 'Donanım',
        'bilgisayar_adi' => 'Ağ',
        'dhcp' => 'Ağ',
        'ip' => 'Ağ',
        'lan_mac' => 'Ağ',
        'wifi_mac' => 'Ağ',
        'domaindemi' => 'Ağ',
        'ortak_klasor' => 'Ağ',
        'isletim_sistemi' => 'Yazılım ve Lisans',
        'isletim_lisans' => 'Yazılım ve Lisans',
        'office_surum' => 'Yazılım ve Lisans',
        'office_key' => 'Yazılım ve Lisans',
        'netsis' => 'Yazılım ve Lisans',
        'kasper' => 'Yazılım ve Lisans',
        'synolog' => 'Yazılım ve Lisans',
        'cizim_1' => 'Çizim',
        'cizim_2' => 'Çizim',
        'cizim_3' => 'Çizim',
        'kullanici_adi' => 'Kullanıcı Bilgileri',
        'kullanici_sifre' => 'Kullanıcı Bilgileri',
    ];

    /*
     * İlişkiler (BelongsTo)
     * Not: Kolon adları ($cihaz->demirbas_turu = ID değeri) ile çakışmamak için
     * ilişki metotlarına farklı isimler verildi: tur(), isletim(), office().
     */

    // cihaz.demirbas_turu -> demirbas_turu.demirbas_id
    public function tur(): BelongsTo
    {
        return $this->belongsTo(DemirbasTuru::class, 'demirbas_turu', 'demirbas_id');
    }

    // cihaz.isletim_sistemi -> isletim_sistemi.isletim_id
    public function isletim(): BelongsTo
    {
        return $this->belongsTo(IsletimSistemi::class, 'isletim_sistemi', 'isletim_id');
    }

    // cihaz.office_surum -> office_surum.office_id
    public function office(): BelongsTo
    {
        return $this->belongsTo(OfficeSurum::class, 'office_surum', 'office_id');
    }

    // cihaz.kullanici -> kisiler.kisi_id
    public function kisi(): BelongsTo
    {
        return $this->belongsTo(Kisi::class, 'kullanici', 'kisi_id');
    }

    public function degisiklikler(): HasMany
    {
        return $this->hasMany(CihazDegisiklikLog::class, 'etiket', 'etiket');
    }

    private function degistiren(): string
    {
        $admin = Auth::guard('admin')->user();
        $degistiren = $admin?->username ?: $admin?->name ?: 'Sistem';

        return Str::limit($degistiren, 100, '');
    }

    private static function degisiklikDegeri(mixed $deger): ?string
    {
        if ($deger === null) {
            return null;
        }

        if (is_bool($deger)) {
            return $deger ? '1' : '0';
        }

        return is_scalar($deger) ? (string) $deger : null;
    }

    /**
     * Filtreleme scope'u: tüm filtre mantığı burada toplanır.
     */
    public function scopeFiltrele(Builder $query, array $filtre): Builder
    {
        return $query
            ->when($filtre['demirbas_turu'] ?? null, fn ($q, $v) => $q->where('demirbas_turu', $v))
            ->when($filtre['marka'] ?? null, fn ($q, $v) => $q->where('marka', $v))
            ->when($filtre['isletim_sistemi'] ?? null, fn ($q, $v) => $q->where('isletim_sistemi', $v))
            ->when($filtre['office_surum'] ?? null, fn ($q, $v) => $q->where('office_surum', $v))
            // Boolean filtre: "0" değeri when() içinde false sayılacağı için ayrıca kontrol edilir
            ->when(in_array($filtre['domaindemi'] ?? null, ['0', '1'], true),
                fn ($q) => $q->where('domaindemi', $filtre['domaindemi'] === '1'))
            // Genel arama (PostgreSQL ILIKE: büyük/küçük harf duyarsız)
            // Departman filtresi: cihazın kullanıcısının departmanına göre
            ->when($filtre['departman'] ?? null, fn ($q, $v) => $q->whereHas('kisi', fn ($k) => $k->where('departman_id', $v)))
            ->when($filtre['arama'] ?? null, function ($q, $v) {
                $q->where(function ($alt) use ($v) {
                    // etiket sayısal olduğu için metne çevrilerek aranır
                    $alt->whereRaw('CAST(etiket AS TEXT) ILIKE ?', ["%{$v}%"]);
                    $alt->orWhereHas('kisi', fn ($k) => $k->where('ad', 'ILIKE', "%{$v}%")
                        ->orWhere('soyad', 'ILIKE', "%{$v}%"));
                    foreach (['model', 'bilgisayar_adi', 'seri_no', 'ip', 'lan_mac', 'wifi_mac', 'cpu', 'kullanici_adi'] as $kolon) {
                        $alt->orWhere($kolon, 'ILIKE', "%{$v}%");
                    }
                });
            });
    }
}
