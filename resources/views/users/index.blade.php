@extends('layouts.app')
@section('content_title', 'Data Users')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Users</h4>
            <div class="card-tools mb-2 mr-1 bordered">
                <!-- Komponen Form Tambah User -->
                <x-user.form-user />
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
                        <th>No</th>
                        <th>Email</th>
                        <th>Nama Users</th>
                        <th>Role / Peran</th> <!-- 1. TAMBAHKAN HEADER BARU DI SINI -->
                        <th>Opsi</th>
                    </thead>

                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->name }}</td>
                                <td>
                                    <!-- 2. TAMBAHKAN LOOPING UNTUK MENAMPILKAN BADGE ROLE SPATIE -->
                                    @foreach ($user->roles as $role)
                                        <span class="badge bg-info text-dark">{{ ucfirst($role->name) }}</span>
                                    @endforeach

                                    @if ($user->roles->isEmpty())
                                        <span class="badge bg-secondary text-white">Belum Ada Peran</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <!-- Komponen Form Edit User -->
                                        <x-user.form-user :id="$user->id" />

                                        <a href="{{ route('administrator.users.destroy', $user->id) }}"
                                            data-confirm-delete="true" class="btn btn-danger btn-sm mx-1">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <x-user.reset-password :id="$user->id" />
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
