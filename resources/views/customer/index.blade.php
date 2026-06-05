@extends('layouts.app')

@section('content_title', 'Manajemen Customer')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Customer</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-primary btn-sm" onclick="addForm()">
                            <i class="fas fa-plus mr-1"></i> Tambah Customer
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <table id="customer-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Nomor HP</th>
                                <th>Alamat</th>
                                <th>Keterangan</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="customer-form" method="post">
                @csrf
                <input type="hidden" name="customer_id" id="customer_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Form Customer</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nama">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="nomor_hp">Nomor HP</label>
                            <input type="text" name="nomor_hp" id="nomor_hp" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="keterangan">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let table;

        $(function() {
            table = $('#customer-table').DataTable({
                processing: true,
                serverSide: true, // 1. Aktifkan fitur server side
                ajax: {
                    url: '{{ route('customer.data') }}',
                    type: 'POST', // Gunakan POST karena parameter yang dikirim cukup banyak
                    // Gunakan fungsi ini agar parameter bawaan 'd' digabungkan dengan token CSRF

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // Amankan dengan CSRF Token
                    },
                    // Tips Tambahan Laravel 12: Paksa agar response selalu berupa JSON
                    // beforeSend: function(xhr) {
                    //     xhr.setRequestHeader('Accept', 'application/json');
                    // }
                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            // Rumus agar nomor urut tetap berlanjut di halaman berikutnya
                            return meta.settings._iDisplayStart + meta.row + 1;
                        }
                    },
                    {
                        data: 'nama'
                    },
                    {
                        data: 'nomor_hp'
                    },
                    {
                        data: 'alamat'
                    },
                    {
                        data: 'keterangan'
                    },
                    {
                        data: 'id',
                        render: function(data) {
                            return `
                    <button class="btn btn-warning btn-sm" onclick="editForm(${data})"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger btn-sm" onclick="deleteData(${data})"><i class="fas fa-trash"></i></button>
                `;
                        }
                    }
                ]
            });

            $('#customer-form').on('submit', function(e) {
                e.preventDefault();
                let url = '{{ route('customer.store') }}';

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#modal-form').modal('hide');
                        table.ajax.reload();
                        Swal.fire('Berhasil', response.message, 'success');
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';
                        $.each(errors, function(key, value) {
                            errorMessage += value[0] + '<br>';
                        });
                        Swal.fire('Gagal', errorMessage, 'error');
                    }
                });
            });
        });

        function addForm() {
            $('#modal-form').modal('show');
            $('#modal-form .modal-title').text('Tambah Customer');
            $('#customer-form')[0].reset();
            $('#customer_id').val('');
        }

        function editForm(id) {
            $.get('{{ url('customer') }}/' + id + '/edit')
                .done(function(response) {
                    $('#modal-form').modal('show');
                    $('#modal-form .modal-title').text('Edit Customer');
                    $('#customer_id').val(response.id);
                    $('#nama').val(response.nama);
                    $('#nomor_hp').val(response.nomor_hp);
                    $('#alamat').val(response.alamat);
                    $('#keterangan').val(response.keterangan);
                })
                .fail(function() {
                    Swal.fire('Gagal', 'Tidak dapat mengambil data', 'error');
                });
        }

        function deleteData(id) {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ url('customer') }}/' + id,
                        type: 'POST',
                        data: {
                            '_method': 'DELETE',
                            '_token': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            table.ajax.reload();
                            Swal.fire('Berhasil', response.message, 'success');
                        },
                        error: function() {
                            Swal.fire('Gagal', 'Gagal menghapus data', 'error');
                        }
                    });
                }
            });
        }
    </script>
@endpush
