<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - TechNews</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">
            <a href="<?= base_url('/') ?>">TechNews</a>
        </div>

        <nav>
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('categories') ?>">Categories</a>
            <a href="<?= base_url('search') ?>">Search</a>
            <a href="<?= base_url('/') ?>#newsletter">Newsletter</a>
            <a href="<?= base_url('login') ?>">Sign In</a>
            <a href="<?= base_url('post') ?>" class="admin-btn">
                <i class="fas fa-user"></i> Admin
            </a>
        </nav>
    </header>

    <!-- Account Section -->
    <section class="account-section">

        <div class="account-container">

            <div class="account-heading">
                <h2>My Account</h2>
                <p>Manage your profile and account information.</p>
            </div>

            <!-- Profile Card -->
            <div class="account-card">

                <div class="account-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <h3>Admin User</h3>
                <p>admin@technews.com</p>

                <span class="account-role">Administrator</span>

            </div>

            <!-- Profile Details -->
            <div class="account-details">

                <h3>Profile Information</h3>

                <form action="#" method="post">

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="Admin User"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="admin@technews.com"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter new password">
                    </div>

                    <button type="submit" class="account-save-btn">
                        Save Changes
                    </button>

                </form>

            </div>

            <!-- Account Actions -->
            <div class="account-actions">

                <h3>Account Settings</h3>

                <a href="<?= base_url('post') ?>">
                    <i class="fas fa-newspaper"></i>
                    Manage Articles
                </a>

                <a href="<?= base_url('subscribe') ?>">
                    <i class="fas fa-envelope"></i>
                    Manage Subscribers
                </a>

                <a href="<?= base_url('login') ?>">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 TechNews. All Rights Reserved.</p>
    </footer>

</body>
</html>