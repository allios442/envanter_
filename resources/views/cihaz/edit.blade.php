@extends('layouts.app')

@section('baslik', 'Cihaz Düzenle')

@section('icerik')
<div class="card">
    <div class="card-header"><strong>Cihaz Düzenle (Etiket: {{ $cihaz->etiket }})</strong></div>
    <div class="card-body">
        <form action="{{ route('cihaz.update', $cihaz) }}" method="POST">
            @csrf
            @method('PUT')
            @include('cihaz._form')

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Güncelle</button>
                <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection