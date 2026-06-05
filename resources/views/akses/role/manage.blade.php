@extends('layouts.app')
@section('content_title', 'Kelola Hak Akses - ' . ucfirst($role->name))

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Atur Hak Akses untuk Role: <strong>{{ ucfirst($role->name) }}</strong></h4>
        </div>
        <form action="{{ route('administrator.role.update', $role->id) }}" method="POST">
            @csrf
            <div class="card-body">
                <p class="text-muted">Centang hak akses yang ingin diberikan pada peran ini:</p>

                <div class="row">
                    @foreach ($permissions as $permission)
                        <div class="col-md-3 mb-3">
                            <div class="custom-control custom-checkbox border p-2 rounded shadow-sm bg-light">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                    class="custom-control-input" id="perm_{{ $permission->id }}"
                                    {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                <label class="custom-control-label text-dark ml-2" style="cursor: pointer;"
                                    for="perm_{{ $permission->id }}">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer d-flex justify-content-start gap-2">
                <a href="{{ route('administrator.role.index') }}" class="btn btn-default mr-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan Hak Akses</button>
            </div>
        </form>
    </div>
@endsection
