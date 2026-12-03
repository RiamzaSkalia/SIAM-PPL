@extends($layout)

@section('content')
<div class="mx-auto" style="max-width: 650px;">
    <h3 class="fw-bold mb-3" style="color: #2b3990;">Keamanan Akun & Ganti Password</h3>

    {{-- Notifikasi Melayang Responsif (5 Detik Auto Hide) --}}
    @if(session('success'))
        <div id="success-alert" class="alert alert-success fade show rounded-4 d-flex align-items-center justify-content-between px-4 py-3 shadow-lg" 
             role="alert" 
             style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 92%; max-width: 450px; background-color: #28a745; color: white; border: none; transition: all 0.5s ease;">
            <div class="d-flex align-items-center me-3">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
                <span class="fw-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close btn-close-white ms-auto" onclick="closeNotification()" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div id="error-alert" class="alert alert-danger fade show rounded-4 d-flex align-items-center justify-content-between px-4 py-3 shadow-lg" 
             role="alert" 
             style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 92%; max-width: 450px; background-color: #dc3545; color: white; border: none; transition: all 0.5s ease;">
            <div class="d-flex align-items-center me-3">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> 
                <span class="fw-semibold">{{ session('error') ?? $errors->first() }}</span>
            </div>
            <button type="button" class="btn-close btn-close-white ms-auto" onclick="closeNotification()" aria-label="Close"></button>
        </div>
    @endif

    <div class="p-3 p-sm-4 shadow-sm" style="background-color: #f7ede2; border-radius: 14px;">
        <h6 class="fw-bold mb-3 d-flex align-items-center gap-2" style="color: #2b3990;">
            <i class="bi bi-shield-lock-fill fs-5"></i> Ubah Password Akun SIAM
        </h6>

        {{-- Rekomendasi Khusus Mahasiswa & Dosen --}}
        @if($user->role === 'mahasiswa')
            <div class="alert alert-info border-0 rounded-3 mb-4" style="background-color: #e3e7fa; color: #1e1b4b; font-size: 13.5px; line-height: 1.5;">
                <div class="fw-bold mb-1"><i class="bi bi-lightbulb-fill text-warning me-1"></i> Rekomendasi Keamanan:</div>
                Mengubah password bersifat <strong>opsional</strong> (tidak wajib). Namun jika Anda ingin menggantinya agar tidak diakses mahasiswa lain, <strong>disarankan menggunakan password yang sama dengan akun portal mahasiswa (SIMARI)</strong> Anda agar mudah diingat dan tidak lupa.
            </div>
        @else
            <div class="alert alert-info border-0 rounded-3 mb-4" style="background-color: #e3e7fa; color: #1e1b4b; font-size: 13.5px; line-height: 1.5;">
                <i class="bi bi-info-circle-fill text-primary me-1"></i>
                Pengubahan password bersifat <strong>opsional</strong>. Anda dapat mengganti password bawaan dari Admin dengan password pribadi Anda kapan saja.
            </div>
        @endif

        <form action="{{ route('password.change.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold small">Username (NIM / NIP)</label>
                <input type="text" class="form-control rounded-3 bg-light text-muted fw-semibold" value="{{ $user->username }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small">Password Saat Ini <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="current_password" id="current_password" class="form-control rounded-start-3" placeholder="Masukkan password yang sedang digunakan" required>
                    <button class="btn bg-white text-secondary border border-start-0 rounded-end-3 px-3" type="button" onclick="togglePass('current_password', this)" style="border-color: #ced4da !important;">
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small">Password Baru <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="new_password" id="new_password" class="form-control rounded-start-3" placeholder="Minimal 6 karakter" required>
                    <button class="btn bg-white text-secondary border border-start-0 rounded-end-3 px-3" type="button" onclick="togglePass('new_password', this)" style="border-color: #ced4da !important;">
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control rounded-start-3" placeholder="Ketik ulang password baru" required>
                    <button class="btn bg-white text-secondary border border-start-0 rounded-end-3 px-3" type="button" onclick="togglePass('new_password_confirmation', this)" style="border-color: #ced4da !important;">
                        <i class="bi bi-eye-slash-fill"></i>
                    </button>
                </div>
            </div>

            <div class="d-grid d-sm-flex justify-content-sm-end pt-2 border-top">
                <button type="submit" class="btn text-white rounded-pill px-4 py-2 fw-bold shadow-sm" style="background-color: #3b31b2;">
                    💾 Simpan Password Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePass(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-fill';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye-slash-fill';
        }
    }

    function closeNotification() {
        const alertSuccess = document.getElementById('success-alert');
        const alertError = document.getElementById('error-alert');
        [alertSuccess, alertError].forEach(alertElement => {
            if (alertElement) {
                alertElement.style.opacity = '0';
                alertElement.style.transform = 'translate(-50%, -20px)';
                setTimeout(() => { alertElement.style.display = 'none'; }, 500);
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(function() {
            closeNotification();
        }, 5000);
    });
</script>
@endsection