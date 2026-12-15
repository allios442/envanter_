@extends('layouts.app')

@section('baslik', 'Cihaz Düzenle')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Cihaz Düzenle #{{ $cihaz->etiket }}</h3>
    <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">Listeye Dön</a>
</div>

<form action="{{ route('cihaz.update', $cihaz) }}" method="POST">
    @csrf
    @method('PUT')
    @include('cihaz._form')

    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Güncelle</button>
    </div>
</form>
@endsection