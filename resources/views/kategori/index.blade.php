@extends('layouts.app')
@section('content_title', 'Data Kategori')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Kategori</h4>
            <div class="card-tools mb-2 mr-3">
                <!-- Tombol pindah ke sini -->
                <x-kategori.form-kategori />
            </div>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger d-flex flex-column">
                    @foreach ($errors->all() as $error)
                        <small class="text-white my-1">{{ $error }}</small>
                    @endforeach
                </div>
            @endif

            <div class="table-responsive p-0">
                <table class="table table-sm" id="table2">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Kategory</th>
                            <th>Deskripsi</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <x-kategori.form-kategori :id="$item->id" />
                                        <a href="{{ route('master-data.kategori.destroy', $item->id) }}"
                                            data-confirm-delete="true" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
