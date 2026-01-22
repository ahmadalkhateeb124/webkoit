<?php
$current_page = basename($_SERVER['REQUEST_URI']); // استخراج اسم الصفحة الحالية
require('header-ini.php');
require('Json-Ld.php');
require('FAQ-LD-JESON.php');
require('ServicesJSON-LD.php');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>

    <!-- Meta Tags الأساسية -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="google-adsense-account" content="ca-pub-5806488618473562">
    <!-- SEO Meta Tags -->
    <title><?= htmlspecialchars($PageTitle, ENT_QUOTES, 'UTF-8') ?> | Webkoit</title>
    <meta name="description" content="<?= htmlspecialchars($escapedDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($KeyWords, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5806488618473562"
            crossorigin="anonymous"></script>
    <!-- Open Graph Meta Tags -->
    <meta property="og:site_name" content="Webkoit">
    <meta property="og:title" content="<?= htmlspecialchars($PageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($escapedDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:image" content="https://webkoit.com/img/faces/t3.png">
    <meta property="og:image:secure_url" content="https://webkoit.com/img/faces/t3.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= htmlspecialchars($PageTitle, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@webkoit">
    <meta name="twitter:creator" content="@webkoit">
    <meta name="twitter:title" content="<?= htmlspecialchars($PageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($escapedDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="https://webkoit.com/img/faces/t3.png">
    <meta name="twitter:image:alt" content="<?= htmlspecialchars($PageTitle, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Favicons المحسنة -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $base_url ?>img/logo/logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $base_url ?>img/logo/logo.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $base_url ?>img/logo/logo.png">
    <link rel="manifest" href="<?= $base_url ?>site.webmanifest">
    <link rel="mask-icon" href="<?= $base_url ?>img/logo/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#ffffff">

    <!-- Google Search Console -->
    <meta name="google-site-verification" content="LWuMUkrIY9ezB3BjG9ccmNvTHNTaVpQOD-noZQ8iZqA" />

    <!-- إضافة hreflang للغة العربية -->
    <link rel="alternate" hreflang="ar" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Preconnect للموارد الخارجية -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- CSS Files مع Preload للملفات المهمة -->
    <link rel="preload" href="<?= $base_url ?>assets/css/style.css" as="style">
    <link rel="preload" href="<?= $base_url ?>assets/css/plugins/bootstrap-grid.css" as="style">

    <link rel="stylesheet" href="<?= $base_url ?>assets/css/plugins/bootstrap-grid.css">
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/plugins/font-awesome.min.css">
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/plugins/swiper.min.css">
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">

    <!-- Google Fonts مع تحسين الأداء -->
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700&family=Noto+Kufi+Arabic:wght@300;400;500;600;700&display=swap&subset=arabic" rel="stylesheet">

    <!-- Structured Data المحسنة -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@graph": [
        <?= json_encode($jsonLD, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        <?= json_encode($faq, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        <?= json_encode($services, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
        ]
    }
    </script>

    <!-- Google Analytics / Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17531422376"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'AW-17531422376', {
            'anonymize_ip': true,
            'allow_google_signals': false,
            'allow_ad_personalization_signals': false
        });
    </script>

    <!-- Additional SEO Meta -->
    <meta name="author" content="Webkoit">
    <meta name="copyright" content="Webkoit">
    <meta name="language" content="Arabic">
    <meta name="coverage" content="Worldwide">
    <meta name="distribution" content="Global">
    <meta name="rating" content="General">
    <meta name="revisit-after" content="7 days">

    <!-- Mobile Specific -->
    <meta name="format-detection" content="telephone=no">
    <meta name="format-detection" content="address=no">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <!-- إعلانات Google (نقل إلى الأسفل لتحسين السرعة) -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1802580126146402" crossorigin="anonymous"></script>

</head>
<body>

    <!-- wrapper -->
    <div class="mil-wrapper">
        <!-- top bar -->

        <div class="contact-buttons">
            <!-- بريد إلكتروني -->
            <a href="mailto:cs@webkoit.com" class="contact-btn email-btn" aria-label="Send email to Granite Artists">
                <i class='bx bx-envelope'></i>
            </a>
            <!-- واتساب -->
            <a href="https://wa.me/962781140465" target="_blank" rel="noopener" class="contact-btn whatsapp-btn" aria-label="Chat with Granite Artists on WhatsApp">
                <i class='bx bxl-whatsapp'></i>
            </a>

            <!-- مكالمة هاتفية -->
            <a href="tel:+962781140465" class="contact-btn phone-btn" aria-label="Call Granite Artists">
                <i class='bx bx-phone'></i>
            </a>


        </div>


        <div class="mil-top-position mil-fixed">
            <div class="mil-top-panel">
                <!-- mil-top-panel-transparent -->
                <div class="container" dir="rtl">
                    <a href="home" class="mil-logo" style="width: 240px "></a>
                    <div class="mil-navigation">
                        <nav>
                            <ul>
                                <li>
                                    <a href="home">الصفحة الرئيسية </a>
                                </li>
                                <li><a href="about">من نحن </a></li>


                                <li class="mil-has-children">
                                    <a href="#.">الخدمات</a>
                                    <ul>
                                        <li><a href="designwebsites">تصميم المواقع الألكترونية</a></li>
                                        <li><a href="webhosting">أستضافة المواقع الأكترونية</a></li>
                                        <li><a href="Integratedsolutions">حلول متكاملة لإدارة المواقع </a></li>
                                        <li><a href="maintenancesupport">صيانة ودعم المواقع </a></li>

                                    </ul>
                                </li>


                                <li class="mil-has-children">
                                    <a href="#.">التسويق الإلكتروني</a>
                                    <ul>
                                        <li><a href="searchoptimization">تحسين محركات البحث (SEO)</a></li>
                                        <li><a href="Admanagement">إدارة إعلانات جوجل (Google Ads)</a></li>
                                        <li><a href="Googleservices">خدمات جوجل التجارية</a></li>
                                    </ul>
                                </li>
                                <li class="mil-has-children">
                                    <a href="#.">الدعم والمساعدة </a>
                                    <ul>
                                        <li><a href="faq">الأسئلة الشائعة</a></li>
                                        <li><a href="privacypolicy">سياسة الخصوصية</a></li>
                                        <li><a href="termsconditions">الشروط والأحكام</a></li>
                                    </ul>
                                </li>


                                <li><a href="portfolio">عملائنا & أعمالنا</a></li>
                                <li><a href="blog">المدونة</a></li>
                                <li><a href="contact">التواصل </a></li>

                            </ul>

                        </nav>

                    </div>
                    <!-- mobile menu button -->
                    <div class="mil-menu-btn">
                        <span></span>
                    </div>
                    <!-- mobile menu button end -->
                </div>
            </div>
        </div>

        <!-- top bar end -->