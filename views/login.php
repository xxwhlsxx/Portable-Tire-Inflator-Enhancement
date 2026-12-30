<?php
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Login | Portable Tire Inflator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;

            background:
                linear-gradient(rgba(23, 25, 28, 0.45),
                    rgba(23, 25, 28, 0.45)),
                url("<?= BASE_URL ?>images/loginbackground.jpg");

            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.35);
            transform: translateX(-480px);

        }

        .login-header {
            background: #222529;
            padding: 35px 30px 25px;
            text-align: center;
            color: white;
        }

        .login-icon {
            width: 65px;
            height: 65px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #f97316;
            font-size: 30px;
            margin-bottom: 18px;
        }

        .login-body {
            padding: 30px;
            background: white;

        }

        .form-control {
            padding: 12px;

        }

        .btn-login {
            background: #f97316;
            border: 0;
            color: white;
            padding: 12px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #ea580c;
            color: white;
        }
    </style>

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

</head>

<body>

    <div class="card login-card">

        <!-- Login Header -->
        <div class="login-header">

            <div class="login-icon">
                <i class="bi bi-speedometer2"></i>
            </div>

            <h3 class="fw-bold mb-2">
                Welcome Back
            </h3>

            <p class="text-white-50 mb-0">
                Portable Tire Inflator Management System
            </p>

        </div>


        <!-- Login Form -->
        <div class="login-body">

            <h5 class="fw-bold mb-1">
                Staff Login
            </h5>

            <p class="text-muted small mb-4">
                Sign in using your staff account.
            </p>


            <!-- Error Message -->
            <?php if (!empty($error)): ?>

                <div class="alert alert-danger" role="alert">

                    <i class="bi bi-exclamation-circle me-2"></i>

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <form action="<?= BASE_URL ?>logincontroller/authenticate"
                method="POST"
                class="needs-validation"
                novalidate>


                <!-- Staff ID -->
                <div class="mb-3">

                    <label for="staff_num" class="form-label">
                        Staff ID
                    </label>

                    <input type="text"
                        class="form-control"
                        id="staff_num"
                        name="staff_num"
                        placeholder="Enter your Staff ID"
                        required>

                    <div class="invalid-feedback">
                        Please enter your Staff ID.
                    </div>

                </div>


                <!-- Password -->
                <div class="mb-4">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required>

                    <div class="invalid-feedback">
                        Please enter your password.
                    </div>

                </div>

                <!-- Cloudflare Turnstile CAPTCHA -->
                <div class="mb-4">
                    <div class="cf-turnstile"
                        data-sitekey="0x4AAAAAAHJvkeswD2G_0Pz-">
                    </div>
                </div>
                <!-- Login Button -->
                <button type="submit" class="btn btn-login w-100">

                    <i class="bi bi-box-arrow-in-right me-2"></i>

                    Sign In

                </button>

            </form>


            <!-- Footer -->
            <div class="text-center mt-4">

                <small class="text-muted">
                    Portable Tire Inflator Management System
                </small>

            </div>

        </div>

    </div>


    <!-- Bootstrap Form Validation -->
    <script>
        (() => {
            'use strict';

            const forms = document.querySelectorAll('.needs-validation');

            Array.from(forms).forEach(form => {

                form.addEventListener('submit', event => {

                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }

                    form.classList.add('was-validated');

                }, false);

            });

        })();
    </script>

</body>

</html>