<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: url('/images/bg-siam.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 36px 28px;
            width: 100%;
            max-width: 450px;
        }
        .form-label-glass {
            color: #ffffff;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 5px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
        }
        .form-control-glass {
            background: rgba(255, 255, 255, 0.88) !important;
            border: none;
            border-radius: 14px;
            padding: 11px 16px;
            font-size: 14px;
            color: #222;
        }
        .form-control-glass:focus {
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 0 0 3px rgba(247, 187, 83, 0.5);
        }
        .btn-reset {
            background-color: #f7bb53;
            color: #1e1b4b;
            font-weight: bold;
            border-radius: 14px;
            padding: 12px;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-reset:hover {
            background-color: #e2a83e;
            color: #1e1b4b;
        }
        .toggle-password {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }
        .back-link {
            color: #f7bb53;
            font-size: 13.5px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
            transition: opacity 0.2s ease;
        }
        .back-link:hover {
            color: #ffe09e;
            text-decoration: underline !important;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center py-4 px-3">

<div class="glass-card">
    <!-- Header -->
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" 
             style="width: 60px; height: 60px; background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.4);">
            <i class="bi bi-key-fill fs-2 text-warning"></i>
        </div>
        <h4 class="fw-bold text-white mb-1" style="letter-spacing: 0.5px;">Reset Password SIAM</h4>
        <small class="text-white-50 d-block" style="font-size: 12.5px;">Verifikasi Identitas Akun Mahasiswa / Dosen</small>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-3 small border-0 py-2 px-3 mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3 small border-0 py-2 px-3 mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.update.direct') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label form-label-glass">NIM (Mahasiswa) atau NIP (Dosen) <span class="text-warning">*</span></label>
            <input type="text" name="username" class="form-control form-control-glass" placeholder="Masukkan NIM / NIP Anda" value="{{ old('username') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label form-label-glass">Verifikasi Kontak Terdaftar <span class="text-warning">*</span></label>
            <input type="text" name="verifikasi" class="form-control form-control-glass" placeholder="No. WhatsApp (Mhs) atau Email (Dosen)" value="{{ old('verifikasi') }}" required>
            <small class="text-white-50 d-block mt-1" style="font-size: 11.5px; line-height: 1.4;">
                • Mahasiswa: masukkan <strong class="text-white">Nomor HP/WA</strong> yang didaftarkan.<br>
                • Dosen: masukkan <strong class="text-white">Alamat Email</strong> yang didaftarkan.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label form-label-glass">Password Baru <span class="text-warning">*</span></label>
            <div class="position-relative">
                <input type="password" name="new_password" id="newPassword" class="form-control form-control-glass pe-5" placeholder="Minimal 6 karakter" required>
                <i class="bi bi-eye-slash-fill toggle-password" id="toggleNewPassword" onclick="togglePasswordVisibility('newPassword', 'toggleNewPassword')"></i>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label form-label-glass">Ulangi Password Baru <span class="text-warning">*</span></label>
            <div class="position-relative">
                <input type="password" name="new_password_confirmation" id="confirmPassword" class="form-control form-control-glass pe-5" placeholder="Ketik ulang password baru" required>
                <i class="bi bi-eye-slash-fill toggle-password" id="toggleConfirmPassword" onclick="togglePasswordVisibility('confirmPassword', 'toggleConfirmPassword')"></i>
            </div>
        </div>

        <button type="submit" class="btn btn-reset w-100 mb-3 fs-6">
            Reset Password Sekarang
        </button>

        <div class="text-center pt-2 border-top border-white border-opacity-25">
            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold back-link">
                <i class="bi bi-arrow-left"></i> Kembali ke Halaman Login
            </a>
        </div>
    </form>
</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash-fill");
            icon.classList.add("bi-eye-fill");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-fill");
            icon.classList.add("bi-eye-slash-fill");
        }
    }
</script>

</body>
</html>