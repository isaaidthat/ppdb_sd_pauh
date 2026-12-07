<?php
include 'auth_adminS.php';
include '../config.php';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF Token (sudah benar)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Asumsi headerUser.php memuat CSS Bootstrap, Font Awesome, dan Bootstrap JS
include $base_path . 'template/headerAdminSekolah.php';
?>

<style>
    :root {
        --color-navy: #1a3d63;
        --color-medium-blue: #4a7fa7;
        --color-light-blue: #b3cfe5;
        --color-extra-light: #f6fafd;
        --color-weak: #ff6b6b;
        --color-medium: #f6c23e;
        --color-strong: #4caf50;
    }

    body {
        background-color: var(--color-extra-light);
    }

    /* Card Utama */
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(26, 61, 99, 0.15);
        background-color: white;
    }

    .card-header-custom {
        background-color: var(--color-navy);
        color: white;
        padding: 20px 25px;
        border-radius: 15px 15px 0 0;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 1.25rem;
    }

    /* Input Group & Label */
    .form-label {
        color: var(--color-navy);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .input-group-text {
        cursor: pointer;
        background-color: var(--color-light-blue);
        color: var(--color-navy);
        border: 1px solid var(--color-light-blue);
        transition: background-color 0.2s;
    }

    .input-group-text:hover {
        background-color: #a4c5e0;
    }

    .form-control:focus {
        border-color: var(--color-medium-blue);
        box-shadow: 0 0 0 0.25rem rgba(74, 127, 167, 0.25);
    }

    /* Password Strength Meter */
    .pw-meter {
        height: 6px;
        background: #eee;
        border-radius: 3px;
        overflow: hidden;
        margin-top: 5px;
    }

    #pwBar {
        display: block;
        height: 100%;
        width: 0%;
        background: var(--color-weak);
        transition: width 0.3s ease, background 0.3s ease;
    }

    #pwHint {
        font-size: 0.85rem;
    }

    /* Tombol Update */
    .btn-custom {
        background-color: var(--color-medium-blue);
        border-color: var(--color-medium-blue);
        color: white;
        font-weight: 600;
        border-radius: 40px;
        transition: background-color 0.3s, transform 0.2s;
        font-size: 1.0rem;
        padding: 10px 25px;
    }

    .btn-custom:hover {
        background-color: var(--color-navy);
        border-color: var(--color-navy);
        transform: translateY(-1px);
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="card card-custom">

                <div class="card-header-custom text-center">
                    <i class="fas fa-lock me-2"></i> Ganti Kata Sandi
                </div>

                <div class="card-body p-4">
                    <p class="text-muted mb-4 text-center" style="font-size: 0.9rem;">
                        Masukkan kata sandi lama, lalu set kata sandi baru.
                    </p>
                    <form id="formChange" autocomplete="off">

                        <div class="mb-3">
                            <label for="currentPassword" class="form-label">Kata Sandi Lama</label>
                            <div class="input-group">
                                <input type="password" id="currentPassword" name="currentPassword" class="form-control"
                                    required placeholder="Sandi lama Anda">
                                <span class="input-group-text toggle-eye" data-target="#currentPassword">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="newPassword" class="form-label">Kata Sandi Baru</label>
                            <div class="input-group">
                                <input type="password" id="newPassword" name="newPassword" class="form-control" required
                                    minlength="8" placeholder="Minimal 8 karakter">
                                <span class="input-group-text toggle-eye" data-target="#newPassword">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>

                            <div class="mt-2">
                                <div class="pw-meter"><i id="pwBar"></i></div>
                                <small id="pwHint" class="text-muted">Kekuatan: -</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <div class="input-group">
                                <input type="password" id="confirmPassword" name="confirmPassword" class="form-control"
                                    required placeholder="Ketik lagi sandi baru">
                                <span class="input-group-text toggle-eye" data-target="#confirmPassword">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <div class="form-text text-danger d-none" id="mismatchMsg">
                                <i class="fas fa-exclamation-circle me-1"></i> Kata sandi tidak cocok
                            </div>
                        </div>

                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <div class="d-grid mt-4">
                            <button type="submit" id="btnSubmit" class="btn btn-custom">
                                <i class="fas fa-save me-1"></i> Update Kata Sandi
                            </button>
                        </div>

                        <div class="mt-3" id="serverMsg"></div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle show/hide password (Ditingkatkan)
    document.querySelectorAll('.toggle-eye').forEach(el => {
        const icon = el.querySelector('i');
        el.addEventListener('click', () => {
            const tgt = document.querySelector(el.dataset.target);
            if (!tgt) return; // Pengamanan

            if (tgt.type === 'password') {
                tgt.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                tgt.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // Password strength basic checker (Sama)
    function scorePassword(pw) {
        let s = 0;
        if (!pw) return 0;
        if (pw.length >= 8) s++;
        if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) s++;
        if (/\d/.test(pw)) s++;
        if (/[^A-Za-z0-9]/.test(pw)) s++;
        if (pw.length >= 12) s++;
        return s;
    }

    const pwBar = document.getElementById('pwBar');
    const pwHint = document.getElementById('pwHint');
    const newPwInput = document.getElementById('newPassword');

    newPwInput.addEventListener('input', e => {
        const val = e.target.value;
        const s = scorePassword(val);
        const pct = Math.round((s / 5) * 100);
        pwBar.style.width = pct + '%';

        // Update warna dan teks kekuatan
        if (pct < 40 && val.length > 0) {
            pwBar.style.background = 'var(--color-weak)';
            pwHint.textContent = 'Kekuatan: Lemah';
            pwHint.style.color = 'var(--color-weak)';
        }
        else if (pct < 70 && val.length > 0) {
            pwBar.style.background = 'var(--color-medium)';
            pwHint.textContent = 'Kekuatan: Sedang';
            pwHint.style.color = 'var(--color-medium)';
        }
        else if (pct >= 70) {
            pwBar.style.background = 'var(--color-strong)';
            pwHint.textContent = 'Kekuatan: Kuat';
            pwHint.style.color = 'var(--color-strong)';
        }
        // Jika input kosong
        else {
            pwBar.style.width = '0%';
            pwHint.textContent = 'Kekuatan: -';
            pwHint.style.color = 'var(--color-navy)';
        }
    });


    // Form submit via fetch (Disempurnakan)
    document.getElementById('formChange').addEventListener('submit', async (e) => {
        e.preventDefault();
        const serverMsg = document.getElementById('serverMsg');
        const mismatchMsg = document.getElementById('mismatchMsg');
        serverMsg.innerHTML = '';
        mismatchMsg.classList.add('d-none');

        const oldPw = document.getElementById('currentPassword').value;
        const newPw = document.getElementById('newPassword').value;
        const confirmPw = document.getElementById('confirmPassword').value;

        if (newPw !== confirmPw) {
            mismatchMsg.classList.remove('d-none');
            return;
        }

        if (newPw.length < 8) {
            serverMsg.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times-circle me-1"></i> Kata sandi baru minimal 8 karakter.</div>';
            return;
        }

        if (oldPw === newPw) {
            serverMsg.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-1"></i> Sandi baru tidak boleh sama dengan sandi lama.</div>';
            return;
        }

        const fd = new FormData(e.target);
        const btn = document.getElementById('btnSubmit');

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';

        try {
            const res = await fetch('change_password.php', { method: 'POST', body: fd });
            const text = await res.text();

            let json;
            try {
                json = JSON.parse(text);
            } catch (e) {
                console.error("Non-JSON response received:", text);
                serverMsg.innerHTML = '<div class="alert alert-danger"><i class="fas fa-bug me-1"></i> Error: Respon server tidak valid.</div>';
                return;
            }

            if (json.success) {
                serverMsg.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-1"></i> ' + (json.message || 'Kata sandi berhasil diubah') + '</div>';
                e.target.reset();
                pwBar.style.width = '0%';
                pwHint.textContent = 'Kekuatan: -';
                pwHint.style.color = 'var(--color-navy)';
            } else {
                serverMsg.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times-circle me-1"></i> ' + (json.message || 'Gagal mengubah kata sandi') + '</div>';
            }

        } catch (err) {
            console.error("Fetch/Network Error:", err);
            serverMsg.innerHTML = '<div class="alert alert-danger"><i class="fas fa-satellite-dish me-1"></i> Error Jaringan. Periksa koneksi Anda.</div>';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i> Update Kata Sandi';
        }
    });
</script>

<?php include $base_path . "template/footerAdminSekolah.php"; ?>