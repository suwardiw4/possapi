@extends('layouts.app')
@section('content_title', 'Penjualan Sapi')
@section('content')
    <div class="card">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="card-title">
            <h5 class="mb-0 ml-2">Summary</h5>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="namapembeli">Nama Pembeli</label>
                    <input type="text" id="namapembeli" name="namapembeli" class="form-control">
                </div>
                <div class="form-group col-md-6">
                    <label for="alamat">Alamat</label>
                    <input type="text" id="alamat" name="alamat" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label for="jumlahpilihan" class="label">Jumlah Terpilih</label>
                    <input type="number" class="form-control" id="jumlahpilihan" name="jumlahpilihan" readonly>
                </div>

            </div>
            <div class="form-row">
                <a href="#" class="btn btn-sm btn-primary shadow-sm col-md-0  btn-bayar">
                    <i class="fas fa-money-bill-alt"></i>
                    <span class="d-none d-md-inline ml-1">Bayar</span>
                </a>
            </div>

        </div>
    </div>
    <div class="card">
        <div class="card-title">
            <div class="d-flex align-items-center justify-content-between mt-1 mr-3">
                <h5 class="mb-0 ml-2">Data Sapi</h5>

            </div>
            <div class="row mb-3">
                <div class="col-md-4 offset-md-8">
                    <!-- Form mengirim data ke URL yang sama via GET -->
                    <form action="{{ request()->url() }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                placeholder="Cari Kode atau Jenis Sapi..." value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row ml-3">
                {{ $mastersapis->withQueryString()->links('pagination::bootstrap-5') }}
            </div>

            <div class="card-footer">
                {{-- {{ $mastersapis->links('pagination::bootstrap-5') }} --}}
                {{-- {{ $mastersapis->appends(['search' => request('search')])->links('pagination::bootstrap-5') }} --}}
                {{-- {{ $mastersapis->withQueryString()->links('pagination::bootstrap-5') }} --}}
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

            <div class="table-responsive">
                <table class="table table-sm table-bordered" id="table-jual">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Kode Sapi</th>
                            <th>Jenis Sapi</th>
                            <th>Deskripsi</th>
                            <th>bobot</th>
                            <th>Harga Jual</th>
                            <th>Status</th>
                            <th>Photo</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mastersapis as $index => $item)
                            <tr>
                                {{-- <td>{{ $index + 1 }}</td> --}}
                                {{-- <td>{{ ($mastersapis->currentPage() - 1) * $mastersapis->perPage() + $index + 1 }}</td> --}}
                                <td>{{ ($mastersapis->currentPage() - 1) * $mastersapis->perPage() + $loop->index + 1 }}
                                </td>
                                <td>{{ $item->kode_sapi }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? 'Tidak Ada Kategori' }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>{{ Number::format($item->bobot) }}</td>
                                <td>{{ Number::format($item->harga_jual) }}</td>
                                <td>{{ $item->status }}</td>
                                <td>
                                    @if ($item->foto_path)
                                        <img src="{{ asset('storage/' . $item->foto_path) }}"
                                            class="img-thumbnail btn-preview" style="width: 80px; cursor: pointer;"
                                            alt="Foto Sapi" title="Klik untuk memperbesar"
                                            data-url="{{ asset('storage/' . $item->foto_path) }}"
                                            data-harga="Rp {{ number_format($item->harga_jual, 0, ',', '.') }}"
                                            data-kode="{{ $item->kode_sapi }}" data-deskripsi="{{ $item->deskripsi }}">
                                    @else
                                        <span class="text-muted small">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a data-id="{{ $item->id }}" class="btn btn-sm btn-warning mr-2 btn-pilih"
                                            id="btn{{ $item->id }}">
                                            <i class="fas fa-shopping-basket"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
        {{-- <div class="card-footer">
            {{ $mastersapis->links('pagination::bootstrap-5') }}
            {{ $mastersapis->appends(['search' => request('search')])->links() }}
        </div> --}}
        <div class="card-footer clearfix">
            {{-- {{ $mastersapis->appends(['search' => request('search')])->links('pagination::bootstrap-5') }} --}}
            {{ $mastersapis->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="modal fade" id="modalPreview" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Foto Sapi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center p-0">
                    <img src="" id="imgPreview" class="img-fluid w-100">
                </div>
                <div class="p-3 bg-light border-top">
                    <h5 id="previewKode" class="font-weight-bold mb-1"></h5>
                    <h4 id="previewHarga" class="text-success mb-2"></h4>
                    <p id="previewDeskripsi" class="text-muted small mb-0"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            // console.log('halo');
            // alert('xx');
            // Gunakan event delegation dengan mengikat event ke 'body' atau 'document'
            $(document).on('click', '.btn-preview', function() {
                const imageUrl = $(this).data('url'); // Ambil link gambar
                const harga = $(this).data('harga');
                const kode = $(this).data('kode');
                const deskripsi = $(this).data('deskripsi');

                // Masukkan data ke elemen modal
                $('#imgPreview').attr('src', imageUrl);
                $('#previewHarga').text(harga);
                $('#previewKode').text("Nomor Sapi: " + kode);
                $('#previewDeskripsi').text(deskripsi);

                $('#modalPreview').modal('show'); // Tampilkan modal
            });

            // $(document).on('click', '.btn-pilih', function() {
            //     // Kode Anda di sini
            //     alert('Tombol diklik!');
            // });

            $(document).on('click', '.btn-pilih', function() {
                const id = $(this).data('id');
                let jumlahpilihan = parseInt($('#jumlahpilihan').val());

                jumlahpilihan = Number.isNaN(jumlahpilihan) ? 0 : jumlahpilihan;

                $('#jumlahpilihan').val(++jumlahpilihan);
                localStorage.setItem('saved_jumlahpilihan', document.getElementById('jumlahpilihan').value);

                $.ajax({
                    type: "POST",
                    url: "{{ route('penjualan-sapi.update') }}",
                    data: {
                        id: id
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: "json",
                    success: function(response) {
                        alert(response.message);
                        $('#table-jual').load(window.location.href +
                            ' #table-jual');
                        $('#jumlahpilihan').text(jumlahpilihan += 1);
                    },
                    error: function(xhr, status, error) {
                        // Ini akan muncul jika ada error (seperti CSRF mismatch)
                        alert('Gagal! Status: ' + xhr.status + '\nDetail: ' + xhr
                            .responseText);
                    }
                });

            });

            // $('.btn-bayar').on('click', function() {
            //     const id = 1;

            // });

        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Ambil elemen input
            const namapembeliInput = document.querySelector('input[name="namapembeli"]');
            const alamatInput = document.querySelector('input[name="alamat"]');
            const jumlahpilihanInput = document.querySelector('input[name="jumlahpilihan"]');

            // 2. Jika ada data tersimpan di browser, masukkan kembali ke kolom input
            if (localStorage.getItem('saved_namapembeli')) {
                namapembeliInput.value = localStorage.getItem('saved_namapembeli');
            }
            if (localStorage.getItem('saved_alamat')) {
                alamatInput.value = localStorage.getItem('saved_alamat');
            }
            if (localStorage.getItem('saved_jumlahpilihan')) {
                jumlahpilihanInput.value = localStorage.getItem('saved_jumlahpilihan');
            }

            // 3. Simpan data ke browser setiap kali user mengetik teks baru
            namapembeliInput.addEventListener('input', function() {
                localStorage.setItem('saved_namapembeli', this.value);
            });

            alamatInput.addEventListener('input', function() {
                localStorage.setItem('saved_alamat', this.value);
            });

            // jumlahpilihanInput.addEventListener('input', function() {
            //     localStorage.setItem('saved_jumlahpilihan', this.value);
            // });

            // 4. Hapus penyimpanan lokal saat form utama berhasil disubmit (Tombol Bayar diklik)
            const formBayar = document.querySelector('.btn-bayar'); // Sesuaikan dengan selector form transaksi Anda
            if (formBayar) {
                formBayar.addEventListener('submit', function() {
                    localStorage.removeItem('saved_namapembeli');
                    localStorage.removeItem('saved_alamat');
                    localStorage.removeItem('saved_jumlahpilihan');
                });
            }
        });
    </script>
@endpush
