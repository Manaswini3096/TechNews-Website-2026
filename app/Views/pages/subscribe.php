<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscribers - TechNews</title>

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

    <!-- Subscribers Section -->
    <section class="subscribe-section">

        <div class="subscribe-container">

            <div class="subscribe-heading">
                <h2>Newsletter Subscribers</h2>
                <p>Manage people who have subscribed to TechNews updates.</p>
            </div>

            <!-- Subscriber Statistics -->
            <div class="subscriber-stats">

                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3>250</h3>
                    <p>Total Subscribers</p>
                </div>

                <div class="stat-card">
                    <i class="fas fa-user-plus"></i>
                    <h3>25</h3>
                    <p>New This Month</p>
                </div>

                <div class="stat-card">
                    <i class="fas fa-envelope"></i>
                    <h3>230</h3>
                    <p>Active Subscribers</p>
                </div>

            </div>

            <!-- Subscribers Table -->
            <div class="subscriber-table-container">

                <h3>Subscriber List</h3>

                <table class="subscriber-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email Address</th>
                            <th>Date Subscribed</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>john@gmail.com</td>
                            <td>10 Dec 2026</td>
                            <td><span class="active-status">Active</span></td>
                            <td>
                                <button class="remove-btn">Remove</button>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>priya@gmail.com</td>
                            <td>08 Dec 2026</td>
                            <td><span class="active-status">Active</span></td>
                            <td>
                                <button class="remove-btn">Remove</button>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>rahul@gmail.com</td>
                            <td>05 Dec 2026</td>
                            <td><span class="inactive-status">Inactive</span></td>
                            <td>
                                <button class="remove-btn">Remove</button>
                            </td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>ananya@gmail.com</td>
                            <td>02 Dec 2026</td>
                            <td><span class="active-status">Active</span></td>
                            <td>
                                <button class="remove-btn">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 TechNews. All Rights Reserved.</p>
    </footer>

</body>
</html>
