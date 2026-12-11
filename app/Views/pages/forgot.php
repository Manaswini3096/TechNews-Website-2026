<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | TechNews</title>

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


<!-- FORGOT PASSWORD -->

<main class="container">

    <section class="forgot-section">

        <div class="forgot-box">

            <div class="forgot-icon">
                <i class="fas fa-lock"></i>
            </div>

            <h2>Forgot Password?</h2>

            <p>
                Don't worry! Enter your registered email address.
                We'll help you reset your password.
            </p>

            <form action="#" method="post">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your registered email"
                        required>

                </div>

                <button type="submit" class="forgot-btn">
                    Reset Password
                </button>

            </form>

            <div class="back-login">

                <a href="<?= base_url('login') ?>">
                    <i class="fas fa-arrow-left"></i>
                    Back to Sign In
                </a>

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
