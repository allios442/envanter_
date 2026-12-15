<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cihaz extends Model
{
    protected $table = 'cihaz';
    protected $primaryKey = 'etiket';   // PK: etiket numarası
    public $incrementing = false;       // serial değil, elle girilir
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'etiket','kullanici', 'demirbas_turu', 'marka', 'model', 'cpu', 'hdd', 'ekran_karti',
        'seri_no', 'bilgisayar_adi', 'dhcp', 'ip', 'lan_mac', 'wifi_mac',
        'cizim_1', 'cizim_2', 'cizim_3', 'kasa_uzerindeki_etiket', 'netsis',
        'synolog', 'kasper', 'office_surum', 'office_key', 'isletim_sistemi',
        'isletim_lisans', 'domaindemi', 'kullanici_adi', 'kullanici_sifre', 'ortak_klasor',
    ];

    // Boolean kolonlar PHP tarafında true/false olarak okunur
    protected $casts = [
        'dhcp'       => 'boolean',
        'netsis'     => 'boolean',
        'kasper'     => 'boolean',
        'domaindemi' => 'boolean',
    ];

    // Şifre, toArray()/JSON çıktılarında yanlışlıkla sızmasın
    protected $hidden = ['kullanici_sifre'];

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
            ->when($filtre['departman'] ?? null, fn ($q, $v) =>
                $q->whereHas('kisi', fn ($k) => $k->where('departman_id', $v)))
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