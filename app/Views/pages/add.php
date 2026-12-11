<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Article | TechNews</title>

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
        <a href="<?= base_url('login') ?>">Sign In</a>
        <a href="<?= base_url('add') ?>" class="active">Add Article</a>
    </nav>

</header>


<!-- ADD ARTICLE FORM -->

<main class="container">

    <section class="register-section">

        <div class="register-box">

            <h2>Add New Article</h2>

            <p>Publish the latest technology news.</p>

            <form action="#" method="post">

                <div class="form-group">
                    <label>Article Title</label>
                    <input type="text" name="title"
                           placeholder="Enter article title" required>
                </div>

                <div class="form-group">
                    <label>Category</label>

                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option>Technology</option>
                        <option>Artificial Intelligence</option>
                        <option>Gadgets</option>
                        <option>Science</option>
                        <option>Cybersecurity</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Article Image URL</label>
                    <input type="url" name="image"
                           placeholder="Enter image URL">
                </div>

                <div class="form-group">
                    <label>Article Description</label>
                    <textarea name="description"
                              rows="6"
                              placeholder="Write your article here..."
                              required></textarea>
                </div>

                <button type="submit" class="register-btn">
                    Publish Article
                </button>

            </form>

        </div>

    </section>

</main>


<footer>

    <h2>Tech<span>News</span></h2>

    <p>Your Daily Dose of Technology</p>

    <p class="copyright">
        © 2026 TechNews. All Rights Reserved.
    </p>

</footer>

</body>
</html>