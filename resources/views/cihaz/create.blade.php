@extends('layouts.app')

@section('baslik', 'Yeni Cihaz Ekle')

@section('icerik')
<div class="card">
    <div class="card-header"><strong>Yeni Cihaz Ekle</strong></div>
    <div class="card-body">
        <form action="{{ route('cihaz.store') }}" method="POST">
            @csrf
            @include('cihaz._form')

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Kaydet</button>
                <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection