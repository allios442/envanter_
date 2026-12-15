@extends('layouts.app')

@section('baslik', 'Yeni Cihaz Ekle')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Yeni Cihaz Ekle</h3>
    <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">Listeye Dön</a>
</div>

<form action="{{ route('cihaz.store') }}" method="POST">
    @csrf
    @include('cihaz._form')

    <div class="mt-3">
        <button type="submit" class="btn btn-success">Kaydet</button>
    </div>
</form>
@endsection