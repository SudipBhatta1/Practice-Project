<?php
require_once __DIR__ . '/../config.php';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? e($page_title).' | '.SITE_NAME : SITE_NAME.' — '.SITE_TAGLINE; ?></title>
    <meta name="description" content="<?php echo isset($page_desc) ? e($page_desc) : e(SITE_TAGLINE); ?>">
    <link rel="stylesheet" href="/sudip/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Top Contact Bar -->
    <div class="topbar-strip">
        <div class="topbar-inner">
            <div class="topbar-left">
                <span>✉ <?php echo SITE_EMAIL; ?></span>
                <span>📍 <?php echo SITE_ADDRESS; ?></span>
            </div>
            <div class="topbar-right">
                <a href="tel:<?php echo SITE_PHONE; ?>">☎ <?php echo SITE_PHONE; ?></a>
            </div>
        </div>
    </div>

    <header class="navbar" id="navbar">
        <div class="nav-inner">

            <!-- Logo -->
            <a href="/sudip/index.php" class="nav-logo">

                <div class="logo-text-wrap">
                    <span class="logo-main">Sudip</span>
                    <span class="logo-sub">ADVENTURE HOLIDAYS</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="nav-menu" id="navMenu">
                <?php
                $nav_items = [
                    'index'        => ['label' => 'Home',         'href' => 'index.php'],
                    'blog'         => ['label' => 'Blog',         'href' => 'blog.php'],
                    'destinations' => ['label' => 'Destinations', 'href' => 'destinations.php'],
                    'gallery'      => ['label' => 'Gallery',      'href' => 'gallery.php'],
                    'about'        => ['label' => 'About',        'href' => 'about.php'],
                    'contact'      => ['label' => 'Contact',      'href' => 'contact.php'],
                ];
                foreach ($nav_items as $key => $item):
                    $active = ($current_page === $key) ? ' active' : '';
                ?>
                <a href="/sudip/<?php echo $item['href']; ?>" class="nav-item<?php echo $active; ?>"><?php echo $item['label']; ?></a>
                <?php endforeach; ?>
            </nav>

            <!-- CTA + Hamburger -->
            <div class="nav-actions">
                <a href="/sudip/contact.php" class="nav-cta">Talk to an Expert</a>
                <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <?php foreach ($nav_items as $key => $item):
                $active = ($current_page === $key) ? ' active' : '';
            ?>
            <a href="/sudip/<?php echo $item['href']; ?>" class="mobile-nav-item<?php echo $active; ?>"><?php echo $item['label']; ?></a>
            <?php endforeach; ?>
            <a href="/sudip/contact.php" class="mobile-cta">📞 <?php echo SITE_PHONE; ?></a>
        </div>
    </header>
