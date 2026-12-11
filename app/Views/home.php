<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechNews | Latest Technology News</title>

    <!-- CSS CONNECTION -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="logo">
            <i class="fas fa-laptop"></i>

            <div>
                <h2>TechNews</h2>
                <span>Your Daily Dose of Technology</span>
            </div>
        </div>

        <nav>
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('categories') ?>">Categories</a>
            <a href="<?= base_url('search') ?>">Search</a>
            <a href="#newsletter">Newsletter</a>
            <a href="<?= base_url('login') ?>">Sign In</a>

            <a href="<?= base_url('login') ?>" class="admin-btn">
                <i class="fas fa-user"></i> Admin
            </a>
        </nav>

    </header>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">

            <span class="hero-tag">WELCOME TO TECHNEWS</span>

            <h1>Explore the World of Technology</h1>

            <p>
                Get the latest updates on technology, gadgets,
                smartphones, software and digital trends.
            </p>

            <a href="<?= base_url('categories') ?>" class="hero-btn">
                Explore Articles
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1498050108023-c5249f4df085"
                alt="Technology workspace">
        </div>

    </section>


    <!-- LATEST NEWS SECTION -->
    <section class="latest-news">

        <div class="section-heading">

            <div>
                <span class="small-heading">STAY UPDATED</span>
                <h2>Latest News</h2>
                <p>Discover the latest happenings in the technology world.</p>
            </div>

            <a href="<?= base_url('categories') ?>" class="view-all">
                View All <i class="fas fa-arrow-right"></i>
            </a>

        </div>


        <div class="news-container">

            <!-- NEWS CARD 1 -->
            <div class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1519389950473-47ba0277781c"
                    alt="Technology and teamwork">

                <div class="news-info">

                    <span class="category">Technology</span>

                    <h3>How Technology is Changing the Way We Work</h3>

                    <div class="news-meta">
                        <span>Dec 11, 2026</span>
                        <span>4 min read</span>
                    </div>

                    <p>
                        Discover how modern technology is transforming
                        workplaces and improving productivity.
                    </p>

                    <a href="<?= base_url('article') ?>" class="read-more">
                        Read More →
                    </a>

                </div>
            </div>


            <!-- NEWS CARD 2 -->
            <div class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9"
                    alt="Smartphone">

                <div class="news-info">

                    <span class="category">Gadgets</span>

                    <h3>The Latest Smartphone Innovations</h3>

                    <div class="news-meta">
                        <span>Dec 10, 2026</span>
                        <span>5 min read</span>
                    </div>

                    <p>
                        Explore the latest smartphone features,
                        improvements and innovations.
                    </p>

                    <a href="<?= base_url('article') ?>" class="read-more">
                        Read More →
                    </a>

                </div>
            </div>


            <!-- NEWS CARD 3 -->
            <div class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1677442136019-21780ecad995"
                    alt="Artificial Intelligence">

                <div class="news-info">

                    <span class="category">Artificial Intelligence</span>

                    <h3>How Artificial Intelligence is Shaping Our Future</h3>

                    <div class="news-meta">
                        <span>Dec 09, 2026</span>
                        <span>6 min read</span>
                    </div>

                    <p>
                        Understand how artificial intelligence is
                        changing industries and everyday life.
                    </p>

                    <a href="<?= base_url('article') ?>" class="read-more">
                        Read More →
                    </a>

                </div>
            </div>


            <!-- NEWS CARD 4 -->
            <div class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1518770660439-4636190af475"
                    alt="Computer hardware">

                <div class="news-info">

                    <span class="category">Hardware</span>

                    <h3>Understanding Modern Computer Hardware</h3>

                    <div class="news-meta">
                        <span>Dec 08, 2026</span>
                        <span>4 min read</span>
                    </div>

                    <p>
                        Learn about the latest developments in
                        processors, memory and computer components.
                    </p>

                    <a href="<?= base_url('article') ?>" class="read-more">
                        Read More →
                    </a>

                </div>
            </div>


            <!-- NEWS CARD 5 -->
            <div class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b"
                    alt="Cybersecurity">

                <div class="news-info">

                    <span class="category">Cybersecurity</span>

                    <h3>Why Cybersecurity Matters More Than Ever</h3>

                    <div class="news-meta">
                        <span>Dec 07, 2026</span>
                        <span>5 min read</span>
                    </div>

                    <p>
                        Discover simple ways to protect your
                        personal information in the digital world.
                    </p>

                    <a href="<?= base_url('article') ?>" class="read-more">
                        Read More →
                    </a>

                </div>
            </div>


            <!-- NEWS CARD 6 -->
            <div class="news-card">

                <img
                    src="https://images.unsplash.com/photo-1451187580459-43490279c0fa"
                    alt="Digital technology">

                <div class="news-info">

                    <span class="category">Innovation</span>

                    <h3>The Future of Digital Innovation</h3>

                    <div class="news-meta">
                        <span>Dec 06, 2026</span>
                        <span>3 min read</span>
                    </div>

                    <p>
                        Explore emerging technologies that
                        could transform the future.
                    </p>

                    <a href="<?= base_url('article') ?>" class="read-more">
                        Read More →
                    </a>

                </div>
            </div>

        </div>

    </section>


    <!-- CATEGORIES SECTION -->
    <section class="categories-section">

        <div class="section-heading">

            <div>
                <span class="small-heading">EXPLORE TOPICS</span>
                <h2>Explore Categories</h2>
                <p>Find news based on your interests.</p>
            </div>

        </div>


        <div class="category-container">

            <a href="<?= base_url('categories') ?>" class="category-box">
                <i class="fas fa-microchip"></i>
                <h3>Technology</h3>
            </a>

            <a href="<?= base_url('categories') ?>" class="category-box">
                <i class="fas fa-mobile-alt"></i>
                <h3>Gadgets</h3>
            </a>

            <a href="<?= base_url('categories') ?>" class="category-box">
                <i class="fas fa-robot"></i>
                <h3>Artificial Intelligence</h3>
            </a>

            <a href="<?= base_url('categories') ?>" class="category-box">
                <i class="fas fa-shield-alt"></i>
                <h3>Cybersecurity</h3>
            </a>

        </div>

    </section>


    <!-- NEWSLETTER SECTION -->
    <section class="newsletter" id="newsletter">

        <div class="newsletter-content">

            <span class="small-heading">STAY CONNECTED</span>

            <h2>Subscribe to Our Newsletter</h2>

            <p>
                Get the latest technology news and updates
                delivered directly to your inbox.
            </p>

            <form action="<?= base_url('subscribe') ?>" method="post">

                <?= csrf_field() ?>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email address"
                    required>

                <button type="submit">Subscribe</button>

            </form>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-content">

            <div>
                <h2>TechNews</h2>
                <p>Your Daily Dose of Technology.</p>
            </div>

            <div class="footer-links">

                <a href="<?= base_url('/') ?>">Home</a>

                <a href="<?= base_url('categories') ?>">Categories</a>

                <a href="<?= base_url('search') ?>">Search</a>

                <a href="<?= base_url('login') ?>">Admin</a>

            </div>

        </div>

        <div class="copyright">
            <p>© 2026 TechNews. All Rights Reserved.</p>
        </div>

    </footer>


</body>
</html>