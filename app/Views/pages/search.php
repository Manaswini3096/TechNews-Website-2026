<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search | TechNews</title>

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
        <a href="<?= base_url('search') ?>" class="active">Search</a>
        <a href="<?= base_url('/') ?>#newsletter">Newsletter</a>
        <a href="#">Sign In</a>
        <a href="#" class="admin-btn">
            <i class="fas fa-user"></i> Admin
        </a>
    </nav>

</header>


<!-- SEARCH SECTION -->

<main class="container">

    <section class="search-page">

        <h2>Search Technology News</h2>

        <p>Find the latest technology news, articles and updates.</p>

        <form action="<?= base_url('search') ?>" method="get"
              class="search-form">

            <input
                type="text"
                name="q"
                placeholder="Search articles, gadgets, technology..."
                value="<?= esc($_GET['q'] ?? '') ?>"
                required>

            <button type="submit">
                <i class="fas fa-search"></i> Search
            </button>

        </form>


        <h2 class="search-heading">Explore Latest Articles</h2>


        <div class="news-grid">

            <article class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600"
                    alt="Technology">

                <div class="news-content">

                    <span class="category ai">Technology</span>

                    <h3>How Technology is Changing the Way We Work</h3>

                    <p>Explore how modern technology is transforming workplaces.</p>

                </div>

            </article>


            <article class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600"
                    alt="Smartwatch">

                <div class="news-content">

                    <span class="category gadgets">Gadgets</span>

                    <h3>Top Smartwatches to Buy in 2026</h3>

                    <p>Discover the latest wearable technology.</p>

                </div>

            </article>


            <article class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1509391366360-2e959784a276?w=600"
                    alt="Solar Energy">

                <div class="news-content">

                    <span class="category science">Science</span>

                    <h3>Technology and the Future of Renewable Energy</h3>

                    <p>Learn about innovations in renewable energy.</p>

                </div>

            </article>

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