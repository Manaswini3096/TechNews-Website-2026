<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Categories | TechNews</title>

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
        <a href="<?= base_url('categories') ?>" class="active">Categories</a>
        <a href="#">Search</a>
        <a href="#">Newsletter</a>
        <a href="#">Sign In</a>
        <a href="#" class="admin-btn">Admin</a>
    </nav>

</header>


<!-- PAGE CONTENT -->

<main class="container">

    <section class="categories-page">

        <div class="section-heading">
            <h2>Explore Categories</h2>
        </div>

        <p class="category-description">
            Explore the latest news, updates and articles
            from different areas of technology.
        </p>


        <div class="news-grid">


            <!-- CATEGORY 1 -->

            <article class="news-card">

                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600"
                     alt="Artificial Intelligence">

                <div class="news-content">

                    <span class="category ai">AI & ML</span>

                    <h3>Artificial Intelligence</h3>

                    <p>Discover the latest developments in AI,
                       machine learning and automation.</p>

                    <a href="#" class="category-link">Explore Articles →</a>

                </div>

            </article>


            <!-- CATEGORY 2 -->

            <article class="news-card">

                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600"
                     alt="Smartphones">

                <div class="news-content">

                    <span class="category gadgets">Gadgets</span>

                    <h3>Gadgets & Smartphones</h3>

                    <p>Read about new smartphones, laptops,
                       smartwatches and electronic devices.</p>

                    <a href="#" class="category-link">Explore Articles →</a>

                </div>

            </article>


            <!-- CATEGORY 3 -->

            <article class="news-card">

                <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600"
                     alt="Science">

                <div class="news-content">

                    <span class="category science">Science</span>

                    <h3>Science & Research</h3>

                    <p>Explore scientific discoveries,
                       research and innovations.</p>

                    <a href="#" class="category-link">Explore Articles →</a>

                </div>

            </article>


            <!-- CATEGORY 4 -->

            <article class="news-card">

                <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600"
                     alt="Cybersecurity">

                <div class="news-content">

                    <span class="category ai">Security</span>

                    <h3>Cybersecurity</h3>

                    <p>Stay informed about online safety,
                       privacy and cybersecurity updates.</p>

                    <a href="#" class="category-link">Explore Articles →</a>

                </div>

            </article>


            <!-- CATEGORY 5 -->

            <article class="news-card">

                <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=600"
                     alt="Software">

                <div class="news-content">

                    <span class="category gadgets">Software</span>

                    <h3>Software & Applications</h3>

                    <p>Discover useful applications,
                       software updates and digital tools.</p>

                    <a href="#" class="category-link">Explore Articles →</a>

                </div>

            </article>


            <!-- CATEGORY 6 -->

            <article class="news-card">

                <img src="https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=600"
                     alt="Green Technology">

                <div class="news-content">

                    <span class="category science">Green Tech</span>

                    <h3>Green Technology</h3>

                    <p>Learn how technology is helping
                       create a sustainable future.</p>

                    <a href="#" class="category-link">Explore Articles →</a>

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