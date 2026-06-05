<div>
    @php
        if ($id) {
            $vjudul = "<i class='fas fa-edit'></i>";
            $vjudulForm = 'Form Edit User';

            // Mengambil nama role pertama yang dimiliki user (jika proses Edit)
            // Pastikan variable $user sudah dilempar ke komponen oleh class component Anda,
            // atau jika belum, Anda bisa mengambilnya via App\Models\User::find($id)->roles->first()?->name
            $userActive = App\Models\User::with('roles')->find($id);
            $userRoleName = $userActive ? $userActive->roles->first()?->name : null;
        } else {
            $vjudul = 'Tambah Data';
            $vjudulForm = 'Form User Baru';
            $userRoleName = null;
        }
    @endphp

    <button type="button" class="btn {{ $id ? 'btn-warning btn-sm' : 'btn-primary' }}" data-toggle="modal"
        data-target="#formUser{{ $id ?? '' }}">
        @if ($id)
            {!! $vjudul !!}
        @else
            {{ $vjudul }}
        @endif
    </button>

    <div class="modal fade" id="formUser{{ $id ?? '' }}">
        <form action="{{ route('administrator.users.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $vjudulForm }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Nama User</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ $id ? $name : old('name') }}">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" name="email" id="email" class="form-control"
                                value="{{ $id ? $email : old('email') }}">
                        </div>

                        <!-- ========================================================== -->
                        <!-- TAMBAHKAN DROPDOWN PILIHAN ROLE DI SINI -->
                        <!-- ========================================================== -->
                        <div class="form-group">
                            <label for="role">Peran / Role</label>
                            <select name="role" id="role" class="form-control" required>
                                <option value="">-- Pilih Peran --</option>

                                {{-- Mengambil variable $roles global yang dikirim dari Controller --}}
                                @foreach (Spatie\Permission\Models\Role::all() as $role)
                                    <option value="{{ $role->name }}"
                                        {{ ($id && $userRoleName == $role->name) || old('role') == $role->name ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- ========================================================== -->

                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>

                </div>
                <!-- /.modal-content -->

            </div>
        </form>
    </div>

</div>
