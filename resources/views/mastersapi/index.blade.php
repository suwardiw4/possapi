@extends('layouts.app')
@section('content_title', 'List Data sapi')
@section('content')
    <div class="card">
        <div class="card-title">
            <div class="d-flex align-items-center justify-content-between mt-1 mr-3">
                <h5 class="mb-0 ml-2">Data Sapi</h5>
                @can('tambah-sapi')
                    <a href="{{ route('master-data.mastersapi.form') }}" class="btn btn-sm btn-primary shadow-sm">
                        <i class="fas fa-plus"></i>
                        <span class="d-none d-md-inline ml-1">Tambah Data</span>
                    </a>
                @endcan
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
                <table class="table table-sm" id="example">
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

                </table>
            </div>

        </div>
    </div>
    <!-- Modal Preview Foto -->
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
    @push('scripts')
        <script>
            $(document).ready(function() {
                // console.log('halo');

                // $('.btn-preview').on('click', function() {
                //     const imageUrl = $(this).data('url'); // Ambil link gambar
                //     const harga = $(this).data('harga');
                //     const kode = $(this).data('kode');
                //     const deskripsi = $(this).data('deskripsi');

                //     // Masukkan data ke elemen modal
                //     $('#imgPreview').attr('src', imageUrl);
                //     $('#previewHarga').text(harga);
                //     $('#previewKode').text("Nomor Sapi: " + kode);
                //     $('#previewDeskripsi').text(deskripsi);

                //     $('#modalPreview').modal('show'); // Tampilkan modal
                // });

                // 1. Fungsi Pembaca Parameter URL Browser
                function getUrlParameter(sParam) {
                    let sPageURL = window.location.search.substring(1),
                        sURLVariables = sPageURL.split('&'),
                        sParameterName, i;

                    for (i = 0; i < sURLVariables.length; i++) {
                        sParameterName = sURLVariables[i].split('=');
                        if (sParameterName[0] === sParam) {
                            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
                        }
                    }
                    return false;
                };

                // 2. Ambil nilai status dari URL (misal dari dashboard)
                var statusFilterFromUrl = getUrlParameter('status');

                $('#example').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('master-data.mastersapi.getlistsapi') }}",
                        type: "POST",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        // === TAMBAHKAN BAGIAN DATA INI ===
                        data: function(d) {
                            // Mengirimkan status ke Controller jika ada di URL
                            if (statusFilterFromUrl) {
                                d.status_filter = statusFilterFromUrl;
                            }
                        }
                    },
                    // === TAMBAHKAN PEMETAAN KOLOM UTAMA DI SINI ===
                    columns: [{
                            data: 0
                        }, // Nomor Urut (index 0 dari Controller)
                        {
                            data: 1
                        }, // Kode Sapi (index 1)
                        {
                            data: 2
                        }, // Jenis Sapi (index 2)
                        {
                            data: 3
                        }, // Kategori (index 3)
                        {
                            data: 4
                        }, // Bobot (index 4)
                        {
                            data: 5
                        }, // Harga Jual Mentah (index 5 - nanti diformat oleh columnDefs)
                        {
                            data: 6
                        }, // Status (index 6)
                        {
                            data: 7
                        }, // Foto Path (index 7 - nanti diubah jadi HTML Gambar)
                        {
                            data: 8
                        } // ID Sapi (index 8 - nanti diubah jadi Tombol Aksi)
                    ],
                    columnDefs: [{
                            targets: 7, // Memproses kolom foto (index 7)
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                var baseUrl = "{{ asset('storage') }}/";
                                var fotoUrl = data ? baseUrl + data : ''; // Cek jika foto kosong

                                if (!data) {
                                    return '<span class="text-muted small">Tidak ada foto</span>';
                                }

                                var hargaMentah = row[5];
                                var hargaFormat = new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0
                                }).format(hargaMentah);

                                var kodeSapi = row[1];
                                var deskripsi = row[9]; // Mengambil deskripsi dari index 9

                                return `<img src="${fotoUrl}"
                            class="img-thumbnail btn-preview" 
                            style="width: 80px; cursor: pointer;"
                            alt="Foto Sapi" 
                            title="Klik untuk memperbesar"
                            data-url="${fotoUrl}"
                            data-harga="${hargaFormat}"
                            data-kode="${kodeSapi}" 
                            data-deskripsi="${deskripsi}">`;
                            }
                        },
                        {
                            targets: 5, // Memproses tampilan harga di tabel (index 5)
                            render: function(data) {
                                return new Intl.NumberFormat('id-ID', {
                                    style: 'currency',
                                    currency: 'IDR',
                                    minimumFractionDigits: 0
                                }).format(data);
                            }
                        },
                        {
                            targets: 8, // Memproses kolom tombol aksi (index 8)
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                var id = row[8];
                                var status = row[6];

                                var editUrl = "{{ route('master-data.mastersapi.form', ':id') }}"
                                    .replace(':id', id);
                                var deleteUrl = "{{ route('master-data.mastersapi.destroy', ':id') }}"
                                    .replace(':id', id);

                                var tombolHapus = '';
                                if (status === 'Booking' || status === 'Terjual') {
                                    tombolHapus = `<a href="#" class="btn btn-secondary btn-sm disabled" aria-disabled="true" style="cursor: not-allowed;">
                                       <i class="fas fa-trash"></i>
                                   </a>`;
                                } else {
                                    tombolHapus = `<a href="${deleteUrl}" data-confirm-delete="true" class="btn btn-danger btn-sm">
                                       <i class="fas fa-trash"></i>
                                   </a>`;
                                }

                                return `<div class="d-flex align-items-center">
                            <a href="${editUrl}" class="btn btn-sm btn-warning mr-2">
                                <i class="fas fa-pen"></i>
                            </a>
                            ${tombolHapus}
                        </div>`;
                            }
                        }
                    ]
                });

            });

            // == jika pakek custom modal
            $(document).on('click', '.btn-preview', function() {
                // var url = $(this).data('url');
                // var kode = $(this).data('kode');
                // var harga = $(this).data('harga');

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

            // == jika pakek sweatalert
            // $(document).on('click', '.btn-preview', function() {
            //     var url = $(this).data('url');
            //     var kode = $(this).data('kode');
            //     var harga = $(this).data('harga');
            //     var deskripsi = $(this).data('deskripsi');

            //     // Skenario jika menggunakan SweetAlert2 untuk preview cepat:
            //     Swal.fire({
            //         title: `Detail Sapi (${kode})`,
            //         text: `${deskripsi} - Harga: ${harga}`,
            //         imageUrl: url,
            //         imageWidth: 400,
            //         imageAlt: 'Foto Sapi',
            //     });
            // });
        </script>
    @endpush
@endsection



{{-- {{ route('master-data.mastersapi.manage') }} 
{{ route('master-data.mastersapi.manage', $item->id) }}
--}}
