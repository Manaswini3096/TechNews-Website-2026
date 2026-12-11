<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | TechNews</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">
        <i class="fas fa-laptop"></i>

        <div>
            <h1>Tech<span>News</span></h1>
            <p>Your Daily Dose of Technology</p>
        </div>
    </div>

    <nav>
        <a href="<?= base_url('/') ?>">Home</a>
        <a href="<?= base_url('categories') ?>">Categories</a>
        <a href="<?= base_url('search') ?>">Search</a>
        <a href="<?= base_url('/') ?>#newsletter">Newsletter</a>
        <a href="<?= base_url('login') ?>" class="active">Sign In</a>
        <a href="#" class="admin-btn">
            <i class="fas fa-user"></i> Admin
        </a>
    </nav>

</header>


<!-- LOGIN SECTION -->

<main class="container">

    <section class="login-section">

        <div class="login-box">

            <div class="login-icon">
                <i class="fas fa-user-circle"></i>
            </div>

            <h2>Welcome Back!</h2>

            <p>Sign in to your TechNews account.</p>

            <form action="#" method="post">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required>

                </div>


                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required>

                </div>


                <div class="forgot-password">

                    <a href="<?= base_url('forgot-password') ?>">
                        Forgot Password?
                    </a>

                </div>


                <button type="submit" class="login-btn">
                    Sign In
                </button>

            </form>


            <div class="register-link">

                <p>
                    Don't have an account?

                    <a href="<?= base_url('register') ?>">
                        Create Account
                    </a>
                </p>

            </div>

        </div>

    </section>

</main>


<!-- FOOTER -->

<footer>

    <h2>Tech<span>News</span></h2>

    <p>Your Daily Dose of Technology</p>

    <div class="social-icons">
        <i class="fab fa-facebook"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-linkedin"></i>
    </div>

    <p class="copyright">
        © 2026 TechNews. All Rights Reserved.
    </p>

</footer>

</body>
</html>