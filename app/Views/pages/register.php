<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | TechNews</title>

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


<!-- REGISTRATION SECTION -->

<main class="container">

    <section class="register-section">

        <div class="register-box">

            <div class="register-icon">
                <i class="fas fa-user-plus"></i>
            </div>

            <h2>Create Your Account</h2>

            <p>Join TechNews and stay updated with technology.</p>


            <form action="#" method="post">

                <div class="form-group">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        required>

                </div>


                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email address"
                        required>

                </div>


                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        minlength="8"
                        required>

                </div>


                <div class="form-group">

                    <label>Confirm Password</label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm your password"
                        minlength="8"
                        required>

                </div>


                <button type="submit" class="register-btn">
                    Create Account
                </button>

            </form>


            <div class="login-link">

                <p>
                    Already have an account?

                    <a href="<?= base_url('login') ?>">
                        Sign In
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