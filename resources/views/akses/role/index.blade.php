@extends('layouts.app')
@section('content_title', 'Manajemen Peran (Role)')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Peran (Role) & Hak Akses</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive p-0">
                <table class="table table-sm" id="table2">
                    <thead>
                        <th width="10%">No</th>
                        <th>Nama Peran (Role)</th>
                        <th>Daftar Hak Akses (Permissions)</th>
                        <th width="15%">Aksi</th>
                    </thead>
                    <tbody>
                        @foreach ($roles as $index => $role)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ ucfirst($role->name) }}</strong></td>
                                <td>
                                    @foreach ($role->permissions as $perm)
                                        <span class="badge bg-danger text-white mx-1 my-1">{{ $perm->name }}</span>
                                    @endforeach
                                    @if ($role->permissions->isEmpty())
                                        <span class="badge bg-secondary text-white">Belum memiliki hak akses</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('administrator.role.manage', $role->id) }}"
                                        class="btn btn-info btn-sm">
                                        <i class="fas fa-user-shield"></i> Kelola Hak Akses
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
