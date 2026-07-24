@extends('layouts.app')

@section('icerik')
    <h1>Öğrenci Düzenle</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $hata)
                    <li>{{ $hata }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ogrenciler.update', $ogrenci) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Öğrenci No</label>
            <input type="text" name="ogrenci_no" value="{{ old('ogrenci_no', $ogrenci->ogrenci_no) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Ad</label>
            <input type="text" name="ad" value="{{ old('ad', $ogrenci->ad) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Soyad</label>
            <input type="text" name="soyad" value="{{ old('soyad', $ogrenci->soyad) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Bölüm</label>
            <input type="text" name="bolum" value="{{ old('bolum', $ogrenci->bolum) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">E-posta</label>
            <input type="email" name="email" value="{{ old('email', $ogrenci->email) }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Güncelle</button>
        <a href="{{ route('ogrenciler.index') }}" class="btn btn-secondary">Vazgeç</a>
    </form>
@endsection
