@extends('layouts.app')
@section('content_title', 'Manajemen Hak Akses (Permission)')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Hak Akses (Permission)</h4>
            <div class="card-tools mb-2 mr-1 bordered">
                <!-- Tombol Pemicu Modal Tambah Permission -->
                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#formPermission">
                    <i class="fas fa-plus"></i> Tambah Permission
                </button>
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
                        <th width="8%">No</th>
                        <th>Nama Kunci Hak Akses (Permission)</th>
                        <th>Dimiliki Oleh Role</th>
                        <th width="15%">Opsi</th>
                    </thead>

                    <tbody>
                        @foreach ($permissions as $index => $permission)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <code class="text-danger" style="font-size: 14px;">{{ $permission->name }}</code>
                                </td>
                                <td>
                                    {{-- Looping untuk menampilkan Role mana saja yang punya hak akses ini --}}
                                    @foreach ($permission->roles as $role)
                                        <span
                                            class="badge bg-success text-white px-2 py-1 mx-1">{{ ucfirst($role->name) }}</span>
                                    @endforeach

                                    @if ($permission->roles->isEmpty())
                                        <span class="badge bg-secondary text-white px-2 py-1">Belum di-mapping</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <!-- Tombol Edit (Memicu Modal Edit Kustom) -->
                                        <button type="button" class="btn btn-warning btn-sm mx-1" data-toggle="modal"
                                            data-target="#formPermission{{ $permission->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Tombol Hapus SweetAlert (Sesuai Gaya Anda) -->
                                        <a href="{{ route('administrator.permission.destroy', $permission->id) }}"
                                            data-confirm-delete="true" class="btn btn-danger btn-sm mx-1">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- MODAL UNTUK EDIT PERMISSION -->
                            <div class="modal fade" id="formPermission{{ $permission->id }}">
                                <form action="{{ route('administrator.permission.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $permission->id }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Form Edit Permission</h4>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="name{{ $permission->id }}">Nama Permission</label>
                                                    <input type="text" name="name" id="name{{ $permission->id }}"
                                                        class="form-control" value="{{ $permission->name }}" required>
                                                    <small class="form-text text-muted">Gunakan huruf kecil dan tanda
                                                        hubung, contoh: <code>tambah-sapi</code></small>
                                                </div>
                                            </div>
                                            <div class="modal-footer justify-content-between">
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- /.modal edit -->
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL UNTUK TAMBAH PERMISSION BARU -->
    <div class="modal fade" id="formPermission">
        <form action="{{ route('administrator.permission.store') }}" method="POST">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Form Permission Baru</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Nama Permission</label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="contoh: tambah-sapi" value="{{ old('name') }}" required>
                            <small class="form-text text-muted">Disarankan menggunakan huruf kecil tanpa spasi.</small>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
