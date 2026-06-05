@extends('layouts.app')
@section('content_title', 'Form Data sapi')
@section('content')

    <div class="card">
        <div class="card-title">
            <div class="d-flex align-items-center justify-content-between mt-1 mr-3">
                <h5 class="mb-0 ml-2">FORM Data Sapi {{ $id ? 'EDIT' : 'TAMBAH' }}</h5>
                {{-- <a href="#" class="btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-plus"></i>
                    <span class="d-none d-md-inline ml-1">FORM Tambah Data </span>
                </a> --}}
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

            <form action="{{ route('master-data.mastersapi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $mastersapi->id }}">

                <div class="form-group">
                    <label for="kode_sapi">Kode Sapi</label>
                    <input type="text" name="kode_sapi" id="kode_sapi" class="form-control"
                        value="{{ $id ? old('kode_sapi', $mastersapi->kode_sapi) : old('kode_sapi') }}" maxlength="6"
                        required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea maxlength="500" name="deskripsi" id="deskripsi" cols="30" rows="10" class="form-control">{{ $id ? old('deskripsi', $mastersapi->deskripsi) : old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="jenis_sapi">Jenis Sapi</label>
                    <select name="jenis_sapi" id="jenis_sapi" class="form-control">
                        @foreach ($jenissapi as $item)
                            <option value="{{ $item->id }}" @selected($id ? old('jenis_sapi', $mastersapi->jenis_sapi) == $item->id : old('jenis_sapi') == $item->id)>{{ $item->nama_kategori }}
                            </option>
                        @endforeach
                        {{-- <option value="1">Sapi Bali</option>
                        <option value="2">Sapi Bali 2</option> --}}
                    </select>
                </div>

                <div class="form-group">
                    <label for="bobot">Berat Sapi (Kgs)</label>
                    <input type="number" name="bobot" id="bobot" class="form-control"
                        value="{{ $id ? old('bobot', $mastersapi->bobot) : old('bobot') }}" maxlength="6" required>
                </div>

                <div class="form-group">
                    <label for="harga_jual">Harga Jual</label>
                    <input type="number" name="harga_jual" id="harga_jual" class="form-control"
                        value="{{ $id ? old('harga_jual', $mastersapi->harga_jual) : old('harga_jual') }}" maxlength="6">
                </div>

                {{-- 'Tersedia','Booking','Terjual','NonAktif' --}}
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
                        @foreach ($statussapilist as $item)
                            <option value="{{ $item->keterangan }}" @selected($id ? old('status', $mastersapi->status) == $item->keterangan : $item->keterangan == old('status'))>{{ $item->keterangan }}
                            </option>
                        @endforeach
                        {{-- <option value="Tersedia">Tersedia</option>
                        <option value="Terjual">Terjual</option>
                        <option value="Booking">Booking</option>
                        <option value="NonAktif">NonAktif</option> --}}
                    </select>
                </div>

                <label>Foto</label>
                <input type="file" name="foto_path" accept="image/*">

                @if ($mastersapi->foto_path)
                    <div class="img-preview">
                        <p>Foto saat ini:</p>
                        <img src="{{ asset('storage/' . $mastersapi->foto_path) }}" alt="foto sapi">
                    </div>
                @endif

                {{-- button --}}
                <div class="card-footer justify-content-between">
                    <div class="d-flex justify-content-end" style="gap:10px;">
                        <a href="/master-data/mastersapi" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @include('mastersapi.formsapijs')
    {{-- <script>
        $(document).ready(function() {
            $('#jenis_sapi').select2({
                theme: 'bootstrap',
                placeholder: 'Cari jenis sapi...'
            });
        });
    </script> --}}
@endpush
