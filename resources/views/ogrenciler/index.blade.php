@extends('layouts.app')

@section('icerik')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Öğrenciler</h1>
        <a href="{{ route('ogrenciler.create') }}" class="btn btn-primary">+ Yeni Öğrenci</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Öğrenci No</th>
                <th>Ad Soyad</th>
                <th>Bölüm</th>
                <th>E-posta</th>
                <th style="width: 220px;">İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ogrenciler as $ogrenci)
                <tr>
                    <td>{{ $ogrenci->ogrenci_no }}</td>
                    <td>{{ $ogrenci->ad }} {{ $ogrenci->soyad }}</td>
                    <td>{{ $ogrenci->bolum }}</td>
                    <td>{{ $ogrenci->email }}</td>
                    <td>
                        <a href="{{ route('ogrenciler.show', $ogrenci) }}" class="btn btn-sm btn-info">Görüntüle</a>
                        <a href="{{ route('ogrenciler.edit', $ogrenci) }}" class="btn btn-sm btn-warning">Düzenle</a>
                        <form action="{{ route('ogrenciler.destroy', $ogrenci) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Bu öğrenciyi silmek istediğinize emin misiniz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Henüz kayıtlı öğrenci yok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $ogrenciler->links() }}
@endsection
