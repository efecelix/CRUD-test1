@extends('layouts.app')

@section('icerik')
    <h1>Öğrenci Detayı</h1>

    <table class="table table-bordered w-50">
        <tr>
            <th>Öğrenci No</th>
            <td>{{ $ogrenci->ogrenci_no }}</td>
        </tr>
        <tr>
            <th>Ad</th>
            <td>{{ $ogrenci->ad }}</td>
        </tr>
        <tr>
            <th>Soyad</th>
            <td>{{ $ogrenci->soyad }}</td>
        </tr>
        <tr>
            <th>Bölüm</th>
            <td>{{ $ogrenci->bolum }}</td>
        </tr>
        <tr>
            <th>E-posta</th>
            <td>{{ $ogrenci->email }}</td>
        </tr>
        <tr>
            <th>Kayıt Tarihi</th>
            <td>{{ $ogrenci->created_at->format('d.m.Y H:i') }}</td>
        </tr>
    </table>

    <a href="{{ route('ogrenciler.index') }}" class="btn btn-secondary">Listeye Dön</a>
    <a href="{{ route('ogrenciler.edit', $ogrenci) }}" class="btn btn-warning">Düzenle</a>
@endsection
