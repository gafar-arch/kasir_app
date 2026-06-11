@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Profil</h1>
</div>

<div class="row">
    <!-- LEFT COLUMN: Profile Info & Change Password -->
    <div class="col-lg-8">
        
        <!-- PROFILE INFORMATION CARD -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Profil</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-4">Perbarui informasi profil akun dan alamat email Anda.</p>
                
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Profil berhasil diperbarui.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Nama</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fas fa-save mr-1"></i> Simpan Profil
                    </button>
                </form>
            </div>
        </div>

        <!-- UPDATE PASSWORD CARD -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Ubah Kata Sandi</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-4">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
                
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Kata sandi berhasil diperbarui.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" class="form-control {{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}" autocomplete="current-password">
                        @if ($errors->updatePassword->has('current_password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Kata Sandi Baru</label>
                        <input type="password" name="password" class="form-control {{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}" autocomplete="new-password">
                        @if ($errors->updatePassword->has('password'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-control {{ $errors->updatePassword->has('password_confirmation') ? 'is-invalid' : '' }}" autocomplete="new-password">
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">
                        <i class="fas fa-key mr-1"></i> Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN: Danger Zone (Delete Account) -->
    <div class="col-lg-4">
        <div class="card shadow mb-4 border-left-danger">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-danger">Hapus Akun</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small">Setelah akun Anda dihapus, semua data dan sumber daya di dalamnya akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
                
                <button type="button" class="btn btn-danger btn-block mt-4" data-toggle="modal" data-target="#deleteAccountModal">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus Akun Saya
                </button>
            </div>
        </div>
    </div>
</div>

<!-- DELETE ACCOUNT CONFIRMATION MODAL -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" role="dialog" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title font-weight-bold" id="deleteAccountModalLabel">Konfirmasi Penghapusan Akun</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    <p class="text-gray-900 font-weight-bold">Apakah Anda yakin ingin menghapus akun Anda?</p>
                    <p class="text-muted small">Silakan masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun ini secara permanen.</p>
                    
                    <div class="form-group mt-3">
                        <input type="password" name="password" class="form-control {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}" placeholder="Masukkan Kata Sandi Anda" required>
                        @if ($errors->userDeletion->has('password'))
                            <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus Akun Permanen</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#deleteAccountModal').modal('show');
    });
</script>
@endif

@endsection
