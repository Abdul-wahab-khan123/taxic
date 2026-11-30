<?php
require_once __DIR__ . '/variables.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $brandName; ?> | Reliable &amp; Affordable Service | <?php echo $tagline; ?></title>
    <meta name="description" content="Book a reliable Taxi in Perth with <?php echo $brandShort; ?>. Offering 24/7 airport transfers, maxi taxis for groups, and wheelchair accessible rides. Call <?php echo $number; ?>." />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/cropped-vibetaxi-fav@2x-32x32.png" />
    <link rel="apple-touch-icon" href="assets/images/cropped-vibetaxi-fav@2x-180x180.png" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet" />
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/styles.css" />
</head>

<body<?php echo (!empty($isDemoMode) ? ' data-demo="true"' : ''); ?> data-phone="<?php echo htmlspecialchars($number); ?>">
    <!-- ======= HEADER / NAVIGATION ====== -->
    <header class="site-header" id="site-header">
        <div class="header-container">
            <a href="./" class="header-logo" aria-label="<?php echo $brandName; ?> Home">
                <img src="assets/images/Vibe-taxi-logo-wht_1@2x.png" alt="<?php echo $brandName; ?>" width="77" height="76" />
            </a>

            <nav aria-label="Main Navigation">
                <ul class="header-nav">
                    <li><a href="<?php echo ($currentPage === 'contact') ? 'index.php' : './'; ?>" class="<?php echo ($currentPage !== 'contact') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo ($currentPage === 'contact') ? 'index.php#about' : '#about'; ?>">About</a></li>
                    <li><a href="<?php echo ($currentPage === 'contact') ? 'index.php#services' : '#services'; ?>">Services</a></li>
                    <li><a href="contact.php" class="<?php echo ($currentPage === 'contact') ? 'active' : ''; ?>">Contact Us</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <button type="button" class="search-trigger-btn" id="search-trigger" aria-label="Open Search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>

                <a href="#book" class="btn-book-ride book">
                    <span>Book a Ride</span>
                </a>

                <button type="button" class="mobile-menu-toggle" id="mobile-toggle" aria-label="Toggle Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer-overlay" id="mobile-overlay"></div>
    <aside class="mobile-nav-drawer" id="mobile-drawer" aria-label="Mobile Navigation">
        <div class="mobile-drawer-header">
            <img src="assets/images/Vibe-taxi-colored@2x.png" alt="<?php echo $brandName; ?>" width="120" style="height: auto; max-width: 120px;" />
            <button type="button" class="mobile-drawer-close" id="mobile-close" aria-label="Close Menu">
                ✕
            </button>
        </div>
        <ul class="mobile-nav-links">
            <li><a href="<?php echo ($currentPage === 'index') ? '#' : 'index.php'; ?>" class="mobile-link">Home</a></li>
            <li><a href="<?php echo ($currentPage === 'index') ? '#about' : 'index.php#about'; ?>" class="mobile-link">About</a></li>
            <li><a href="<?php echo ($currentPage === 'index') ? '#services' : 'index.php#services'; ?>" class="mobile-link">Services</a></li>
            <li><a href="contact.php" class="mobile-link<?php echo ($currentPage === 'contact') ? ' active' : ''; ?>">Contact Us</a></li>
        </ul>
        <div class="mobile-drawer-footer">
            <a href="#book" class="btn-book-ride book" style="display: flex; width: 100%; text-align: center; justify-content: center;">
                <span>Book a Ride</span>
            </a>
        </div>
    </aside>

    <!-- Search Modal Backdrop -->
    <div class="search-modal-backdrop" id="search-modal">
        <div class="search-modal-box">
            <button type="button" class="search-modal-close" id="search-close" aria-label="Close Search">
                ✕
            </button>
            <h3 style="
            font-family: var(--font-heading);
            color: #fff;
            font-size: 1.2rem;
            margin-bottom: 8px;
          ">
                Search <?php echo $brandShort; ?>
            </h3>
            <form class="search-modal-form" action="#" onsubmit="event.preventDefault()">
                <input type="text" class="search-modal-input" placeholder="Type words and hit enter..." autofocus />
                <button type="submit" class="search-modal-submit">Search</button>
            </form>
        </div>
    </div>
