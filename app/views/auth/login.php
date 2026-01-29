<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('public/css/modern.css') ?>" rel="stylesheet">
</head>

<body class="login-body">

    <div class="login-container container-fluid p-0">
        <div class="row g-0 h-100">
            <!-- Left Side: Branding -->
            <div
                class="col-lg-6 d-none d-lg-flex flex-column justify-content-center align-items-center login-brand-section position-relative overflow-hidden">
                <div class="brand-pattern"></div>
                <div class="brand-overlay"></div>

                <div class="z-2 text-center text-white px-5 content-wrapper">
                    <div class="login-icon-large mb-4 floating-icon">
                        <i class="fas fa-heartbeat fa-3x"></i>
                    </div>
                    <h1 class="display-4 fw-bold mb-2 tracking-wide">SIMPUS</h1>
                    <p class="lead mb-4 fw-light text-white-50">Sistem Informasi Manajemen Puskesmas</p>

                    <div class="brand-divider mx-auto mb-4"></div>

                    <div class="quote-box">
                        <p class="h5 fw-light fst-italic mb-2">"Melayani dengan Hati,<br>Menjaga Kesehatan Negeri"</p>
                        <div class="quote-line"></div>
                    </div>
                </div>

                <!-- Decorative Elements -->
                <div class="pulse-circle c1"></div>
                <div class="pulse-circle c2"></div>
                <div class="pulse-circle c3"></div>
            </div>

            <!-- Right Side: Login Form -->
            <div
                class="col-lg-6 d-flex flex-column justify-content-center align-items-center bg-white login-form-section position-relative">
                <div class="w-100 p-4 p-md-5" style="max-width: 480px;">

                    <div class="text-center mb-5">
                        <div
                            class="d-inline-flex align-items-center justify-content-center text-primary mb-3 d-lg-none">
                            <i class="fas fa-heartbeat fa-2x"></i>
                        </div>
                        <h2 class="fw-bold mb-1 text-dark">Selamat Datang</h2>
                        <p class="text-muted">Silahkan login untuk mengakses sistem</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center p-3 mb-4 fade show"
                            role="alert" style="border-radius: 12px; background-color: #fff2f2;">
                            <i class="fas fa-exclamation-circle me-3 fs-5 text-danger"></i>
                            <div class="small text-danger fw-semibold"><?= $error ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('?page=auth&action=authenticate') ?>" method="POST" autocomplete="off">
                        <!-- Fake fields to trick browser autofill -->
                        <input type="text" style="display:none">
                        <input type="password" style="display:none">

                        <div class="form-floating mb-4">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username"
                                autocomplete="new-password" required value="">
                            <label for="username" class="text-muted"><i
                                    class="fas fa-user me-2 small"></i>Username</label>
                        </div>

                        <div class="form-floating mb-4 position-relative">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Password" autocomplete="new-password" required value="">
                            <label for="password" class="text-muted"><i
                                    class="fas fa-lock me-2 small"></i>Password</label>
                            <button
                                class="btn btn-link text-muted position-absolute top-50 end-0 translate-middle-y me-2 text-decoration-none"
                                type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                            <a href="#" class="small text-decoration-none fw-semibold">Lupa Password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-lg mb-4 btn-login">
                            MASUK <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">&copy; <?= date('Y') ?> Puskesmas Digital</p>
                        <p class="text-muted small" style="font-size: 0.75rem;">Integrated Health System v1.0</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    </script>

</body>

</html>