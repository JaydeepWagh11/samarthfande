<?php
// Get current page name for active navigation
$current_page = basename($_SERVER['PHP_SELF']);

// Get base URL for assets - works from root directory
$base_path = dirname($_SERVER['PHP_SELF']);
$logo_url = ($base_path == '/' || $base_path == '\\' || $base_path == '.') 
    ? 'public/images/logo.png' 
    : $base_path . '/public/images/logo.png';
// Remove double slashes
$logo1_url = str_replace('//', '/', $logo_url);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($page_title) ? $page_title : 'Fabrication & Electricals | Professional Fabrication & Electrical Services'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Expert fabrication and electrical services for residential, commercial, and industrial projects. 15+ years of quality craftsmanship.'; ?>" />
    <meta name="author" content="FabElec" />

    <meta property="og:title" content="FabElec | Fabrication & Electrical Services" />
    <meta property="og:description" content="Expert fabrication and electrical services for residential, commercial, and industrial projects." />
    <meta property="og:type" content="website" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@FabElec" />

    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="icon" type="image/x-icon" href="public/favicon.ico" />
</head>
<body>
    <!-- Header -->
    <header id="header" class="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <img src="<?php echo $logo_url; ?>" alt="FabElec Logo" class="logo-image" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size: 1.25rem; font-weight: 700;\'>FabElec</span>';" />
                </a>

                <!-- Desktop Navigation -->
                <nav class="nav-desktop">
                    <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
                    <a href="services.php" class="nav-link <?php echo $current_page == 'services.php' ? 'active' : ''; ?>">Services</a>
                    <a href="about.php" class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a>
                    <a href="portfolio.php" class="nav-link <?php echo $current_page == 'portfolio.php' ? 'active' : ''; ?>">Portfolio</a>
                    <a href="faq.php" class="nav-link <?php echo $current_page == 'faq.php' ? 'active' : ''; ?>">FAQ</a>
                    <a href="contact.php" class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a>
                    <a href="login.php" class="nav-link">Login</a>
                </nav>

                <!-- Right Actions -->
                <div class="header-actions">
                    <!-- Theme Toggle -->
                    <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">
                        <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"></circle>
                            <line x1="12" y1="2" x2="12" y2="6"></line>
                            <line x1="12" y1="18" x2="12" y2="22"></line>
                            <line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line>
                            <line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line>
                            <line x1="2" y1="12" x2="6" y2="12"></line>
                            <line x1="18" y1="12" x2="22" y2="12"></line>
                            <line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line>
                            <line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line>
                        </svg>
                        <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                    </button>

                    <!-- Call Now Button -->
                    <a href="tel:+919822094079" class="btn-call-now">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        Call Now
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuToggle" class="mobile-menu-toggle" aria-label="Toggle menu">
                        <svg class="icon-menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                        <svg class="icon-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="mobile-menu">
                <nav class="nav-mobile">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="services.php" class="nav-link">Services</a>
                    <a href="about.php" class="nav-link">About</a>
                    <a href="portfolio.php" class="nav-link">Portfolio</a>
                    <a href="faq.php" class="nav-link">FAQ</a>
                    <a href="contact.php" class="nav-link">Contact</a>
                    <a href="login.php" class="nav-link">Login / Register</a>
                    <a href="tel:+919822094079" class="btn-call-now-mobile">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        Call Now
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main>

