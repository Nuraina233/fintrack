
<!DOCTYPE html>
<html lang="<?= esc(service('request')->getLocale()) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? lang('Auth.login')) ?> | FinTrack</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/auth.css') ?>" rel="stylesheet">
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <!-- Language Switcher -->
            <div class="language-switcher">
                <a href="<?= base_url('language/en') ?>"
                   class="<?= service('request')->getLocale() === 'en' ? 'active' : '' ?>">
                    EN
                </a>

                <span>|</span>

                <a href="<?= base_url('language/ms') ?>"
                   class="<?= service('request')->getLocale() === 'ms' ? 'active' : '' ?>">
                    BM
                </a>
            </div>

            <!-- Brand -->
            <div class="login-brand">
                <div class="brand-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <span>FinTrack</span>
            </div>

            <!-- Heading -->
            <div class="login-heading">
                <h3><?= lang('Auth.welcome') ?></h3>
                <p><?= lang('Auth.login_desc') ?></p>
            </div>

            <!-- Error Message -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="<?= base_url('login/authenticate') ?>" method="POST">

                <?= csrf_field() ?>

                <!-- Email / Username -->
                <div class="form-group">
                    <label for="identity"><?= lang('Auth.identity') ?></label>

                    <div class="input-group-custom">
                        <i class="bi bi-envelope"></i>

                        <input
                            type="text"
                            id="identity"
                            name="identity"
                            class="form-control"
                            placeholder="<?= esc(lang('Auth.identity_placeholder')) ?>"
                            value="<?= esc(old('identity') ?? '') ?>"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password"><?= lang('Auth.password') ?></label>

                    <div class="input-group-custom">
                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="<?= esc(lang('Auth.password_placeholder')) ?>"
                            autocomplete="current-password"
                            required
                        >

                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember / Forgot -->
                <div class="login-options">
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                        >

                        <label class="form-check-label" for="remember">
                            <?= lang('Auth.remember') ?>
                        </label>
                    </div>

                    <a href="#" class="forgot-password">
                        <?= lang('Auth.forgot_password') ?>
                    </a>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login">
                    <?= lang('Auth.sign_in') ?>
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <!-- Footer -->
            <div class="login-footer">
                <p><?= lang('Auth.system_name') ?></p>

                <small>
                    &copy; <?= date('Y') ?> FinTrack.
                    <?= lang('Auth.copyright') ?>
                </small>
            </div>

        </div>

    </div>

    <!-- Password Toggle -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });

        // Dismiss error message when user starts typing
        document.querySelectorAll('#identity, #password').forEach(function (input) {
            input.addEventListener('input', function () {
                const errorMessage = document.querySelector('.alert-danger');

                if (errorMessage) {
                    errorMessage.style.transition = 'opacity 0.3s ease';
                    errorMessage.style.opacity = '0';

                    setTimeout(function () {
                        errorMessage.remove();
                    }, 300);
                }
            });
        });
    </script>

</body>
</html>
