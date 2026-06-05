<div>
   
    @php
        $vid = $idx ?? '';
        if ($vid == '') {
            // $vid = 'new';
            $vjudul = 'Tambah Data';
            $vjudulForm = 'Form Kategori Baru';
        } else {
            $vid = $idx;
            $vjudul = 'Edit';
            $vjudulForm = 'Form Edit Kategori';
        }
    @endphp
    <button type="button" class="btn {{ $vid ? 'btn-default' : 'btn-primary' }}" data-toggle="modal"
        data-target="#formKategori{{ $vid }}">
        {{ $vjudul }}
    </button>
    
    <div class="modal fade" id="formKategori{{ $vid }}">
        <form action="{{ route('master-data.kategori.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $vid }}">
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
                            <label for="">Nama Kategori</label>
                            <input type="text" name="nama_kategori" id="nama_kategori" class="form-control"
                                value="{{ $vid ? $nama_kategori : old('nama_kategori') }}">
                        </div>
                        <div>
                            <label for="">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" cols="30" rows="10" class="form-control">{{ $vid ? $deskripsi : old('deskripsi') }}</textarea>
                        </div>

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
