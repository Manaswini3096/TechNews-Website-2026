<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Posts - TechNews</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- NAVBAR -->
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
            <a href="<?= base_url('account') ?>" class="admin-btn">
                <i class="fas fa-user"></i> Admin
            </a>
        </nav>

    </header>


    <!-- ADMIN DASHBOARD -->
    <section class="manage-section">

        <div class="manage-container">

            <div class="manage-heading">

                <div>
                    <h2>Manage Articles</h2>
                    <p>View, edit and manage your published articles.</p>
                </div>

                <a href="<?= base_url('add') ?>" class="add-post-btn">
                    <i class="fas fa-plus"></i> Add New Article
                </a>

            </div>


            <!-- ADMIN NAVIGATION -->
            <div class="admin-navigation">

                <a href="<?= base_url('post') ?>" class="selected">
                    <i class="fas fa-newspaper"></i> Manage Posts
                </a>

                <a href="<?= base_url('add') ?>">
                    <i class="fas fa-plus"></i> Add Article
                </a>

                <a href="<?= base_url('subscribe') ?>">
                    <i class="fas fa-envelope"></i> Subscribers
                </a>

                <a href="<?= base_url('account') ?>">
                    <i class="fas fa-user"></i> My Account
                </a>

            </div>


            <!-- ARTICLE TABLE -->
            <div class="posts-table-container">

                <table class="posts-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Article Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>01</td>

                            <td>
                                The Future of Artificial Intelligence
                            </td>

                            <td>Artificial Intelligence</td>

                            <td>10 Dec 2026</td>

                            <td>
                                <span class="published">Published</span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="<?= base_url('article') ?>"
                                       class="view-btn"
                                       title="View Article">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="<?= base_url('edit') ?>"
                                       class="edit-btn"
                                       title="Edit Article">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button"
                                            class="delete-btn"
                                            title="Delete Article"
                                            onclick="alert('Delete functionality will be added later.')">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>


                        <tr>
                            <td>02</td>

                            <td>
                                Latest Developments in Smartphone Technology
                            </td>

                            <td>Gadgets</td>

                            <td>08 Dec 2026</td>

                            <td>
                                <span class="published">Published</span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="<?= base_url('article') ?>"
                                       class="view-btn">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="<?= base_url('edit') ?>"
                                       class="edit-btn">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button"
                                            class="delete-btn"
                                            onclick="alert('Delete functionality will be added later.')">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>


                        <tr>
                            <td>03</td>

                            <td>
                                Understanding the Importance of Cybersecurity
                            </td>

                            <td>Cybersecurity</td>

                            <td>05 Dec 2026</td>

                            <td>
                                <span class="published">Published</span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="<?= base_url('article') ?>"
                                       class="view-btn">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="<?= base_url('edit') ?>"
                                       class="edit-btn">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <button type="button"
                                            class="delete-btn"
                                            onclick="alert('Delete functionality will be added later.')">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 TechNews. All Rights Reserved.</p>
    </footer>


</body>
</html>