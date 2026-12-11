<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article - TechNews</title>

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

    <!-- Edit Article Section -->
    <section class="edit-section">

        <div class="edit-box">

            <h2>Edit Article</h2>
            <p>Update the details of your published article.</p>

            <form action="#" method="post">

                <div class="form-group">
                    <label for="title">Article Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="The Future of Artificial Intelligence"
                        required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>

                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="AI" selected>Artificial Intelligence</option>
                        <option value="Technology">Technology</option>
                        <option value="Gadgets">Gadgets</option>
                        <option value="Cybersecurity">Cybersecurity</option>
                        <option value="Science">Science</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Article Image URL</label>
                    <input
                        type="url"
                        id="image"
                        name="image"
                        value="https://images.unsplash.com/photo-1677442136019-21780ecad995"
                        placeholder="Enter image URL">
                </div>

                <div class="form-group">
                    <label for="description">Article Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="7"
                        required>Artificial Intelligence is transforming the way people work, communicate, and interact with technology. Discover the latest developments and future possibilities.</textarea>
                </div>

                <button type="submit" class="update-btn">
                    <i class="fas fa-save"></i> Update Article
                </button>

                <a href="<?= base_url('post') ?>" class="cancel-btn">
                    Cancel
                </a>

            </form>

        </div>

    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 TechNews. All Rights Reserved.</p>
    </footer>

</body>
</html>