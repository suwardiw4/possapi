@extends('layouts.app')
@section('content_title', 'List Data sapi')
@section('content')
    <div class="card">
        <div class="card-title">
            <div class="d-flex align-items-center justify-content-between mt-1 mr-3">
                <h5 class="mb-0 ml-2">Data Sapi</h5>
                <a href="{{ route('master-data.mastersapi.form') }}" class="btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-plus"></i>
                    <span class="d-none d-md-inline ml-1">Tambah Data</span>
                </a>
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
                    <tbody>
                        @foreach ($mastersapis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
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
                                        <a href="{{ route('master-data.mastersapi.form', $item->id) }}"
                                            class="btn btn-sm btn-warning mr-2">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @if (($item->status == 'Booking') | ($item->status == 'Terjual'))
                                            <a href="#" class="btn btn-disabled btn-sm" aria-disabled="true">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('master-data.mastersapi.destroy', $item->id) }}"
                                                data-confirm-delete="true" class="btn btn-danger btn-sm"
                                                aria-disabled="true">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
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

                $('.btn-preview').on('click', function() {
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


                $('#example').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('master-data.mastersapi.getlistsapi') }}",
                        type: "POST",
                        data: {
                            "_token": "{{ csrf_token() }}"
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection



{{-- {{ route('master-data.mastersapi.manage') }} 
{{ route('master-data.mastersapi.manage', $item->id) }}
--}}
