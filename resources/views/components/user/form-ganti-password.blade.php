<div>


    <!-- Modal -->
    <div class="modal fade" id="formGantiPassword" tabindex="-1" aria-labelledby="formGantiPasswordLabel"
        aria-hidden="true">
        <form action="{{ route('users.ganti-password') }}" method="POST">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="formGantiPasswordLabel">Form Ganti Password</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group my-1">
                            <label for="">Password lama</label>
                            <input type="password" name="old_password" id="old_password" class="form-control" required
                                oninvalid="this.setCustomValidity('Mohon isi kolom ini ya!')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required
                                oninvalid="this.setCustomValidity('Mohon isi kolom ini ya!')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group my-1">
                            <label for="">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" required
                                oninvalid="this.setCustomValidity('Mohon isi kolom ini ya!')"
                                oninput="this.setCustomValidity('')">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ganti Password</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
