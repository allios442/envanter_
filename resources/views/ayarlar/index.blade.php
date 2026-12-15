@extends('layouts.app')

@section('baslik', 'Ayarlar')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Ayarlar</h3>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><strong>Veritabanını dışa aktar</strong></div>
            <div class="card-body">
                <p>Mevcut PostgreSQL veritabanı, PostgreSQL özel biçiminde yedek olarak bilgisayarınıza indirilir.</p>
                <form action="{{ route('ayarlar.export') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-download me-1"></i> Veritabanını İndir
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100 border-danger">
            <div class="card-header text-danger"><strong>Veritabanını güncelle</strong></div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <strong>Dikkat:</strong> İçe aktarma mevcut veritabanındaki yedekle eşleşen nesneleri ve verileri değiştirir.
                    İşlemden önce mevcut veritabanının otomatik yedeği alınır. Yalnızca güvendiğiniz kaynaktan aldığınız
                    PostgreSQL <code>.dump</code> veya <code>.backup</code> dosyasını yükleyin.
                </div>

                <form action="{{ route('ayarlar.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="backupFile" class="form-label">Veritabanı yedeği</label>
                        <input id="backupFile" type="file" name="backup_file"
                               class="form-control @error('backup_file') is-invalid @enderror"
                               accept=".dump,.backup" required>
                        @error('backup_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="confirmText" class="form-label">
                            Onaylamak için <code>VERİTABANINI GÜNCELLE</code> yazın
                        </label>
                        <input id="confirmText" type="text" name="confirm_text"
                               class="form-control @error('confirm_text') is-invalid @enderror"
                               value="{{ old('confirm_text') }}" autocomplete="off" required>
                        @error('confirm_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input id="confirmBackup" type="checkbox" name="confirm_backup" value="1"
                               class="form-check-input @error('confirm_backup') is-invalid @enderror"
                               @checked(old('confirm_backup')) required>
                        <label for="confirmBackup" class="form-check-label">
                            Mevcut veritabanının işlem öncesi yedekleneceğini ve seçtiğim yedeğin içe aktarılacağını anlıyorum.
                        </label>
                        @error('confirm_backup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Veritabanı içe aktarılacak. Devam etmek istiyor musunuz?')">
                        <i class="bi bi-exclamation-triangle me-1"></i> Yedeği İçe Aktar
                    </button>
                </form>

                @if ($sonYedek)
                    <hr>
                    <p class="mb-2">Son içe aktarma öncesi yedek: <code>{{ basename($sonYedek) }}</code></p>
                    <a href="{{ route('ayarlar.backup') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-download me-1"></i> Önceki Yedeği İndir
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
