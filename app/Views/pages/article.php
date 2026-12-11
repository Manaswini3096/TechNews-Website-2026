<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Article | TechNews</title>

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

        <a href="<?= base_url('login') ?>">Sign In</a>

        <a href="#" class="admin-btn">
            <i class="fas fa-user"></i> Admin
        </a>

    </nav>

</header>


<!-- ARTICLE CONTENT -->

<main class="container">

    <section class="article-page">

        <a href="<?= base_url('/') ?>" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>

        <div class="article-content">

            <span class="category ai">Technology</span>

            <h1>
                How Technology is Changing the Way We Work
            </h1>

            <div class="article-meta">

                <span>
                    <i class="far fa-calendar"></i>
                    December 11, 2026
                </span>

                <span>
                    <i class="far fa-clock"></i>
                    4 min read
                </span>

            </div>

            <img
                src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1000"
                alt="People working with technology"
                class="article-image">


            <h2>Introduction</h2>

            <p>
                Technology has become an important part of our
                everyday lives. From smartphones to computers,
                modern innovations have changed how people
                communicate, learn and work.
            </p>


            <h2>Impact of Technology</h2>

            <p>
                Digital tools and online platforms help people
                complete tasks more efficiently. Businesses use
                technology to communicate with customers,
                manage information and improve productivity.
            </p>


            <h2>Future of Technology</h2>

            <p>
                Artificial intelligence, cloud computing and
                automation continue to introduce new possibilities.
                These developments are changing industries and
                creating new opportunities for innovation.
            </p>


            <h2>Conclusion</h2>

            <p>
                Technology continues to develop and influence
                the modern world. Understanding these changes
                helps us prepare for the future.
            </p>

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