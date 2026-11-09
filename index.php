
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "NannyLink SA | Find Trusted Childcare";
$isLoggedIn = isset($_SESSION['user_id']);

require_once __DIR__ . '/includes/header.php';
?>

<main class="homepage">

    <!-- WELCOME BANNER -->
    <section class="welcome-banner">
        <p>WELCOME TO NANNYLINK SA</p>

        <h1>Childcare connections made simpler.</h1>

        <p class="welcome-description">
            Our goal is to make it easier for parents to discover childcare
            professionals and for nannies to connect with families looking
            for support.
        </p>
    </section>


    <!-- HERO -->
    <section id="home" class="hero">

        <div class="hero-content">

            <div class="hero-left">

                <p class="eyebrow">
                    CHILDCARE YOU CAN FEEL GOOD ABOUT
                </p>

                <h2>
                    Finding the right nanny
                    starts <span>right here.</span>
                </h2>

                <p class="hero-description">
                    Connecting South African families with caring childcare
                    professionals, so parents can find support with confidence.
                </p>

                <div class="hero-buttons">

                    <a href="parent/find_nanny.php" class="btn btn-primary">
                        Find a Nanny →
                    </a>

                    <a href="#how-it-works" class="btn btn-secondary">
                        How It Works
                    </a>

                </div>

                <p class="trust-note">
                    ♥ &nbsp; A simpler way to connect families and childcare professionals.
                </p>

            </div>

            <div class="hero-image">

                <img
                    src="https://executiveglobalnanny.com/images/childcare-training.jpg"
                    alt="A caregiver spending time with two children"
                >

            </div>

        </div>

    </section>


    <!-- ABOUT -->
    <section id="about" class="about-section">

        <div class="section-content">

            <p class="eyebrow">ABOUT US</p>

            <h2>Childcare connections made simpler.</h2>

            <p>
                NannyLink SA is a childcare platform designed to connect
                families with nannies. Parents can explore available
                profiles and information such as location, experience
                and hourly rates to help them discover childcare options
                that suit their needs.
            </p>

        </div>

    </section>


    <!-- BOTTOM CONTENT -->
    <div class="homepage-bottom-grid">

        <!-- HOW IT WORKS -->
        <section id="how-it-works" class="how-it-works">

            <p class="eyebrow">SIMPLE AND CONVENIENT</p>

            <h2>How NannyLink SA Works</h2>

            <p class="section-description">
                Get started in three simple steps.
            </p>

            <div class="feature-grid">

                <article class="feature-card">
                    <div class="feature-number">♙</div>
                    <h3>Create an Account</h3>
                    <p>
                        Register on NannyLink SA to access the platform
                        and its available features.
                    </p>
                </article>

                <article class="feature-card">
                    <div class="feature-number">⌕</div>
                    <h3>Explore Nanny Profiles</h3>
                    <p>
                        Browse available profiles and compare details
                        such as location, experience and hourly rates.
                    </p>
                </article>

                <article class="feature-card">
                    <div class="feature-number">♡</div>
                    <h3>Find Your Match</h3>
                    <p>
                        Explore available information to find a nanny
                        who may suit your family's needs.
                    </p>
                </article>

            </div>

        </section>


        <!-- GET STARTED -->
        <section id="contact" class="get-started-section">

            <div class="heart-decoration">♡</div>

            <p class="eyebrow">YOUR NEXT STEP</p>

            <h2>Ready to get started?</h2>

            <p>
                Join NannyLink SA and start exploring childcare
                options for your family.
            </p>

            <?php if (!$isLoggedIn): ?>

                <a href="auth/register.php" class="btn btn-primary">
                    Join NannyLink SA →
                </a>

            <?php else: ?>

                <a href="parent/find_nanny.php" class="btn btn-primary">
                    Explore Nannies →
                </a>

            <?php endif; ?>

        </section>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
