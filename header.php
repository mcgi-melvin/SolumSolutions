<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preload" href="https://solumsolutions.global/wp-content/uploads/2025/12/solumsolutions-llc-banner-image.webp" as="image" fetchpriority="high" />
    <link rel="preload" href="https://solumsolutions.global/wp-content/uploads/2025/12/solumsolutions-llc-about-us.webp" as="image" fetchpriority="high" />

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
    <div class="container">
        <?php the_custom_logo(); ?>
        <div class="navigation">
            <div class="navigation-desktop">
                <?php wp_nav_menu(['theme_location' => 'menu-1']); ?>
            </div>
            <div class="navigation-mobile">
                <button onclick="toggleMenu()" aria-label="Mobile Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M96 160C96 142.3 110.3 128 128 128L512 128C529.7 128 544 142.3 544 160C544 177.7 529.7 192 512 192L128 192C110.3 192 96 177.7 96 160zM96 320C96 302.3 110.3 288 128 288L512 288C529.7 288 544 302.3 544 320C544 337.7 529.7 352 512 352L128 352C110.3 352 96 337.7 96 320zM544 480C544 497.7 529.7 512 512 512L128 512C110.3 512 96 497.7 96 480C96 462.3 110.3 448 128 448L512 448C529.7 448 544 462.3 544 480z"/></svg>
                </button>
            </div>
        </div>
    </div>
</header>
<section id="mobile_menu">
    <div class="container">
        <?php wp_nav_menu(['theme_location' => 'menu-1']); ?>
    </div>
</section>
<main>