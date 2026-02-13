<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Login | Modernize</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include 'heading-link.php'; ?>

    <style>
        body {
            background: linear-gradient(135deg, #5D87FF, #49BEFF);
        }

        .login-card {
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .form-control {
            height: 45px;
            border-radius: 8px;
        }

        .btn-login {
            height: 45px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card login-card">
                        <div class="card-body p-4">

                            <!-- Logo -->
                            <div class="text-center mb-4">
                                <h4 class="mt-3 fw-bold">Welcome Back 👋</h4>
                                <p class="text-muted">Sign in to continue</p>
                            </div>

                            <!-- Login Form -->
                            <form action="login-verify.php" method="post">
                                <div class="mb-3">
                                    <label class="form-label">Username / Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Enter password" required>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                    <a href="forgot-password.php" class="text-primary fw-semibold">Forgot?</a>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-login" name="submit">
                                    Sign In
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="mb-0">
                                    New here?
                                    <a href="authentication-register.php" class="text-primary fw-bold">
                                        Create Account
                                    </a>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>