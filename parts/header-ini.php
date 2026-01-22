<?php
// ===============================
// نظام SEO متكامل ومحسن لموقع Webkoit
// ===============================

class SEOManager {
    private $pagesContent;
    private $currentPage;
    private $baseUrl = 'https://webkoit.com';

    public function __construct($requestUrl) {
        $this->currentPage = $this->sanitizePageName($requestUrl);
        $this->pagesContent = $this->initializePagesContent();
    }

    private function sanitizePageName($url) {
        $page = pathinfo($url, PATHINFO_FILENAME);
        if (empty($page)) return 'home';
        return $page;
    }

    private function initializePagesContent() {
        return [
            // الرئيسية
            'home' => [
                'title' => 'تصميم مواقع إلكترونية احترافية | Webkoit - شركة تصميم وتطوير مواقع وتسويق رقمي متكامل',
                'description' => '✅ تصميم مواقع إلكترونية متجاوبة | ✅ تطوير متاجر إلكترونية | ✅ خدمات SEO متقدمة | ✅ إدارة إعلانات Google Ads | ✅ دعم فني 24/7 | احصل على استشارة مجانية الآن!',
                'keywords' => 'تصميم مواقع إلكترونية, شركة تصميم مواقع, تصميم مواقع احترافية, تطوير مواقع ويب, إنشاء موقع إلكتروني, تصميم متجر إلكتروني, خدمات SEO, تحسين محركات البحث, إعلانات جوجل, تسويق رقمي, Webkoit, ويب كويت',
                'url' => $this->baseUrl . '/',
                'priority' => 1.0,
                'changefreq' => 'daily'
            ],

            // من نحن
            'about' => [
                'title' => 'من نحن في Webkoit | فريق متخصص في الحلول الرقمية والتسويق الإلكتروني',
                'description' => 'تعرف على فريق Webkoit المختص في تصميم وتطوير المواقع الإلكترونية، تقديم حلول رقمية مبتكرة، واستراتيجيات تسويق إلكتروني فعالة لنجاح أعمالك.',
                'keywords' => 'من نحن, فريق Webkoit, خبراء تصميم مواقع, مطورين ويب, مصممين واجهات, خبراء SEO, استشاريين تسويق رقمي, شركة رقمية عربية',
                'url' => $this->baseUrl . '/about',
                'priority' => 0.8,
                'changefreq' => 'monthly'
            ],

            // اتصل بنا
            'contact' => [
                'title' => 'تواصل مع Webkoit | استشارة مجانية لتصميم المواقع والتسويق الرقمي',
                'description' => '📞 تواصل مع فريق Webkoit الآن للحصول على استشارة مجانية في تصميم المواقع، تطوير التطبيقات، خدمات SEO، وإدارة الحملات الإعلانية.',
                'keywords' => 'تواصل معنا, اتصل بنا, استشارة مجانية, دعم فني, معلومات الاتصال, طلب عرض سعر, تواصل Webkoit',
                'url' => $this->baseUrl . '/contact',
                'priority' => 0.7,
                'changefreq' => 'monthly'
            ],

            // المحفظة
            'portfolio' => [
                'title' => 'محفظة أعمال Webkoit | مشاريع تصميم مواقع وتطوير تطبيقات ناجحة',
                'description' => 'استعرض مشاريع Webkoit الناجحة في تصميم المواقع الإلكترونية، تطوير المتاجر الإلكترونية، وتطبيقات الموبايل مع دراسات حالة مفصلة.',
                'keywords' => 'محفظة أعمال, مشاريع Webkoit, أعمال تصميم مواقع, مشاريع تطوير تطبيقات, دراسات حالة, أعمال ناجحة, تجارب عملاء',
                'url' => $this->baseUrl . '/portfolio',
                'priority' => 0.9,
                'changefreq' => 'weekly'
            ],

            // تصميم المواقع
            'designwebsites' => [
                'title' => 'تصميم مواقع إلكترونية احترافية | Webkoit - أفضل شركة تصميم مواقع للشركات والمؤسسات',
                'description' => '🎨 تصميم مواقع إلكترونية متجاوبة مع جميع الأجهزة | ⚡ سرعة تحميل عالية | 🔍 تحسين SEO مدمج | 📱 واجهات مستخدم حديثة (UI/UX) | 💼 حلول مخصصة للشركات',
                'keywords' => 'تصميم مواقع إلكترونية, شركة تصميم مواقع, تصميم مواقع احترافية, تصميم مواقع للشركات, تصميم مواقع متجاوبة, واجهة مستخدم UI, تجربة مستخدم UX, تصميم مواقع سريعة, تصميم مواقع بتقنيات حديثة',
                'url' => $this->baseUrl . '/designwebsites',
                'priority' => 0.9,
                'changefreq' => 'weekly'
            ],

            // خدمات SEO
            'searchoptimization' => [
                'title' => 'خدمات SEO احترافية | تحسين محركات البحث | Webkoit - تصدر نتائج جوجل وزيادة الزوار',
                'description' => '🚀 خدمات SEO متقدمة لتصدر نتائج جوجل | 📈 زيادة الزوار العضويين | 🔑 تحسين الكلمات المفتاحية | 🔗 بناء روابط خلفية | 📊 تحليلات وتقارير مفصلة | اطلب خدمة SEO الآن!',
                'keywords' => 'خدمات SEO, تحسين محركات البحث, تصدر جوجل, زيادة زوار الموقع, تحسين ترتيب الموقع, سيو احترافي, تحسين SEO للمواقع, استراتيجيات SEO, SEO للمتاجر الإلكترونية',
                'url' => $this->baseUrl . '/searchoptimization',
                'priority' => 0.9,
                'changefreq' => 'weekly'
            ],

            // إدارة إعلانات جوجل
            'Admanagement' => [
                'title' => 'إدارة إعلانات Google Ads احترافية | Webkoit - زيادة المبيعات وتحسين عائد الاستثمار',
                'description' => '💰 إدارة حملات Google Ads باحترافية | 📊 زيادة عائد الاستثمار (ROI) | 🎯 استهداف دقيق للعملاء | 📈 تقارير أداء مفصلة | 🔄 تحسين مستمر للحملات | جرب خدماتنا الآن!',
                'keywords' => 'إعلانات جوجل, Google Ads, إدارة إعلانات جوجل, حملات إعلانية, إعلانات بحث جوجل, إعلانات عرض, تحسين الحملات الإعلانية, زيادة المبيعات عبر الإعلانات',
                'url' => $this->baseUrl . '/Admanagement',
                'priority' => 0.9,
                'changefreq' => 'weekly'
            ],

            // خدمات جوجل المتكاملة
            'GoogleServices' => [
                'title' => 'خدمات جوجل المتكاملة | Webkoit - إدارة Google Ads وتحسين Google Maps وAnalytics',
                'description' => '🔧 خدمات جوجل الشاملة: إدارة Google Ads، تحسين ظهور Google Maps، تحليلات Google Analytics، وحلول Google Workspace لزيادة إنتاجية عملك.',
                'keywords' => 'خدمات جوجل, Google Ads, Google Maps, Google Analytics, Google Workspace, إدارة حسابات جوجل, تحسين الظهور على جوجل, أدوات جوجل للشركات',
                'url' => $this->baseUrl . '/GoogleServices',
                'priority' => 0.8,
                'changefreq' => 'monthly'
            ],

            // الحلول المتكاملة
            'Integratedsolutions' => [
                'title' => 'حلول رقمية متكاملة للشركات | Webkoit - تصميم مواقع، SEO، وتسويق رقمي',
                'description' => '🛠️ حلول رقمية متكاملة: تصميم مواقع + تطوير تطبيقات + خدمات SEO + إعلانات + دعم فني. حزمة متكاملة لنجاح أعمالك الرقمية.',
                'keywords' => 'حلول رقمية متكاملة, حزمة خدمات رقمية, حلول شاملة للشركات, برامج رقمية متكاملة, استراتيجيات رقمية, تحول رقمي للشركات',
                'url' => $this->baseUrl . '/Integratedsolutions',
                'priority' => 0.8,
                'changefreq' => 'monthly'
            ],

            // الدعم والصيانة
            'maintenancesupport' => [
                'title' => 'صيانة ودعم المواقع الإلكترونية | Webkoit - تحديث، أمان، وتحسين أداء المواقع',
                'description' => '🛡️ خدمات صيانة مواقع شاملة: تحديثات أمنية، نسخ احتياطي، تحسين سرعة، إصلاح أخطاء، ودعم فني 24/7 لضمان استقرار موقعك.',
                'keywords' => 'صيانة مواقع, دعم فني للمواقع, تحديثات أمنية, تحسين أداء المواقع, إصلاح أخطاء المواقع, صيانة ووردبريس, دعم متاجر إلكترونية',
                'url' => $this->baseUrl . '/maintenancesupport',
                'priority' => 0.7,
                'changefreq' => 'monthly'
            ],

            // استضافة المواقع
            'webhosting' => [
                'title' => 'حلول استضافة مواقع إلكترونية | Webkoit - مساعدة في اختيار واستضافة أفضل لموقعك',
                'description' => '🌐 مساعدة في اختيار أفضل استضافة لموقعك | ⚡ استضافة سريعة وآمنة | 🔒 شهادات SSL مجانية | 📊 نسخ احتياطي تلقائي | 👨‍💻 دعم فني متخصص',
                'keywords' => 'استضافة مواقع, حجز استضافة, استضافة سريعة, استضافة آمنة, استضافة عربية, اختيار استضافة, نصائح استضافة مواقع',
                'url' => $this->baseUrl . '/webhosting',
                'priority' => 0.7,
                'changefreq' => 'monthly'
            ],

            // المدونة
            'blog' => [
                'title' => 'مدونة Webkoit | مقالات عن تصميم المواقع، SEO، والتسويق الرقمي',
                'description' => '📚 مدونة متخصصة في تصميم المواقع، تطوير التطبيقات، تحسين SEO، واستراتيجيات التسويق الرقمي. مقالات تعليمية ونصائح عملية لنجاح أعمالك.',
                'keywords' => 'مدونة Webkoit, مقالات تصميم مواقع, نصائح SEO, استراتيجيات تسويق رقمي, تعليم برمجة, تطوير ويب, مقالات تقنية',
                'url' => $this->baseUrl . '/blog',
                'priority' => 0.8,
                'changefreq' => 'daily'
            ],

            // الأسئلة الشائعة
            'faq' => [
                'title' => 'الأسئلة الشائعة | Webkoit - إجابات عن تصميم المواقع والخدمات الرقمية',
                'description' => '❓ الأسئلة الشائعة حول تصميم المواقع، خدمات SEO، إعلانات Google، واستضافة المواقع. إجابات مفصلة من فريق Webkoit.',
                'keywords' => 'الأسئلة الشائعة, أسئلة وأجوبة, استفسارات تصميم مواقع, أسئلة SEO, أسئلة إعلانات, أسئلة استضافة, FAQ',
                'url' => $this->baseUrl . '/faq',
                'priority' => 0.6,
                'changefreq' => 'monthly'
            ],

            // سياسة الخصوصية
            'privacyPolicy' => [
                'title' => 'سياسة الخصوصية | Webkoit - حماية بيانات المستخدمين وأمان المعلومات',
                'description' => '🔒 سياسة خصوصية شاملة تحمي بيانات مستخدمي موقع Webkoit. تعرف على كيفية جمع واستخدام وحماية معلوماتك الشخصية.',
                'keywords' => 'سياسة الخصوصية, حماية البيانات, خصوصية المستخدم, أمان المعلومات, GDPR, حماية الخصوصية',
                'url' => $this->baseUrl . '/privacyPolicy',
                'priority' => 0.3,
                'changefreq' => 'yearly'
            ],

            // الشروط والأحكام
            'termsconditions' => [
                'title' => 'الشروط والأحكام | Webkoit - شروط استخدام الموقع والخدمات',
                'description' => '📄 الشروط والأحكام العامة لاستخدام موقع وخدمات Webkoit. يرجى قراءتها قبل استخدام أي من خدماتنا.',
                'keywords' => 'الشروط والأحكام, شروط الاستخدام, اتفاقية المستخدم, سياسة الموقع, شروط الخدمة',
                'url' => $this->baseUrl . '/termsconditions',
                'priority' => 0.3,
                'changefreq' => 'yearly'
            ],

            // صفحة 404
            '404' => [
                'title' => 'صفحة غير موجودة | Webkoit - خطأ 404',
                'description' => 'عذراً، الصفحة التي تبحث عنها غير موجودة. يمكنك العودة للصفحة الرئيسية أو تصفح خدماتنا المتعددة.',
                'keywords' => 'خطأ 404, صفحة غير موجودة, صفحة خطأ',
                'url' => $this->baseUrl . '/404',
                'priority' => 0.1,
                'changefreq' => 'yearly'
            ]
        ];
    }

    public function getMetaTags() {
        if (isset($this->pagesContent[$this->currentPage])) {
            $page = $this->pagesContent[$this->currentPage];

            return [
                'title' => $page['title'],
                'description' => $page['description'],
                'keywords' => $page['keywords'],
                'canonical' => $page['url'],
                'og_title' => $page['title'],
                'og_description' => $page['description'],
                'og_url' => $page['url'],
                'twitter_title' => $page['title'],
                'twitter_description' => $page['description'],
                'priority' => $page['priority'],
                'changefreq' => $page['changefreq']
            ];
        }

        // الصفحة الافتراضية إذا لم يتم العثور على الصفحة
        return $this->getDefaultMetaTags();
    }

    private function getDefaultMetaTags() {
        $defaultPage = $this->pagesContent['home'];

        return [
            'title' => $defaultPage['title'],
            'description' => $defaultPage['description'],
            'keywords' => $defaultPage['keywords'],
            'canonical' => $this->baseUrl . $_SERVER['REQUEST_URI'],
            'og_title' => $defaultPage['title'],
            'og_description' => $defaultPage['description'],
            'og_url' => $this->baseUrl . $_SERVER['REQUEST_URI'],
            'twitter_title' => $defaultPage['title'],
            'twitter_description' => $defaultPage['description'],
            'priority' => 0.5,
            'changefreq' => 'monthly'
        ];
    }

    public function generateStructuredData() {
        if (!isset($this->pagesContent[$this->currentPage])) {
            return $this->generateDefaultStructuredData();
        }

        $page = $this->pagesContent[$this->currentPage];

        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $page['title'],
            'description' => strip_tags($page['description']),
            'url' => $page['url'],
            'inLanguage' => 'ar',
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'Webkoit',
                'url' => $this->baseUrl,
                'description' => 'شركة متخصصة في تصميم وتطوير المواقع الإلكترونية والتسويق الرقمي'
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Webkoit',
                'url' => $this->baseUrl,
                'logo' => $this->baseUrl . '/img/logo/logo.png',
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => '+966-XXX-XXXXXX',
                    'contactType' => 'customer service',
                    'availableLanguage' => ['Arabic']
                ]
            ],
            'mainEntity' => [
                '@type' => 'Service',
                'name' => $this->getServiceType($this->currentPage),
                'description' => strip_tags($page['description']),
                'provider' => [
                    '@type' => 'Organization',
                    'name' => 'Webkoit'
                ]
            ]
        ];

        // إضافة BreadcrumbList للتنقل
        $structuredData['breadcrumb'] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $this->generateBreadcrumbs()
        ];

        return $structuredData;
    }

    private function getServiceType($page) {
        $services = [
            'designwebsites' => 'Web Design Service',
            'searchoptimization' => 'SEO Service',
            'Admanagement' => 'Google AdsManagement Service',
            'GoogleServices' => 'Google Services',
            'Integratedsolutions' => 'Digital Solutions',
            'maintenancesupport' => 'Website Maintenance',
            'webhosting' => 'Web Hosting Service'
        ];

        return isset($services[$page]) ? $services[$page] : 'Digital Service';
    }

    private function generateBreadcrumbs() {
        $breadcrumbs = [];
        $position = 1;

        // الصفحة الرئيسية
        $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => 'الرئيسية',
            'item' => $this->baseUrl . '/'
        ];

        // الصفحة الحالية
        if (isset($this->pagesContent[$this->currentPage])) {
            $page = $this->pagesContent[$this->currentPage];
            $breadcrumbs[] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $this->extractPageName($page['title']),
                'item' => $page['url']
            ];
        }

        return $breadcrumbs;
    }

    private function extractPageName($title) {
        // استخراج اسم الصفحة من العنوان
        $parts = explode('|', $title);
        return trim($parts[0]);
    }

    private function generateDefaultStructuredData() {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Webkoit',
            'url' => $this->baseUrl,
            'description' => 'شركة متخصصة في تصميم وتطوير المواقع الإلكترونية والتسويق الرقمي',
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Webkoit',
                'logo' => $this->baseUrl . '/img/logo/logo.png'
            ]
        ];
    }

    public function generateSitemapData() {
        $sitemapData = [];

        foreach ($this->pagesContent as $pageName => $pageData) {
            $sitemapData[] = [
                'loc' => $pageData['url'],
                'lastmod' => date('Y-m-d'),
                'changefreq' => $pageData['changefreq'],
                'priority' => $pageData['priority']
            ];
        }

        return $sitemapData;
    }

    public function getOpenGraphTags() {
        $meta = $this->getMetaTags();

        return [
            'og:title' => $meta['og_title'],
            'og:description' => $meta['og_description'],
            'og:url' => $meta['og_url'],
            'og:type' => 'website',
            'og:locale' => 'ar_AR',
            'og:site_name' => 'Webkoit',
            'og:image' => $this->baseUrl . '/img/og-image.jpg',
            'og:image:width' => '1200',
            'og:image:height' => '630',
            'og:image:alt' => $meta['title']
        ];
    }

    public function getTwitterCards() {
        $meta = $this->getMetaTags();

        return [
            'twitter:card' => 'summary_large_image',
            'twitter:site' => '@webkoit',
            'twitter:creator' => '@webkoit',
            'twitter:title' => $meta['twitter_title'],
            'twitter:description' => $meta['twitter_description'],
            'twitter:image' => $this->baseUrl . '/img/twitter-card.jpg'
        ];
    }
}

// ===============================
// التنفيذ والاستخدام
// ===============================

// تحديد الصفحة الحالية
$requestUrl = pathinfo($_SERVER['REQUEST_URI'], PATHINFO_FILENAME);
if (empty($requestUrl)) {
    $requestUrl = 'home';
}

// إنشاء مدير SEO
$seoManager = new SEOManager($requestUrl);

// الحصول على بيانات SEO
$metaTags = $seoManager->getMetaTags();
$structuredData = $seoManager->generateStructuredData();
$ogTags = $seoManager->getOpenGraphTags();
$twitterCards = $seoManager->getTwitterCards();

// تعيين المتغيرات للاستخدام في الـ header
$PageTitle = $metaTags['title'];
$escapedDescription = htmlspecialchars($metaTags['description'], ENT_QUOTES, 'UTF-8');
$KeyWords = $metaTags['keywords'];
$canonicalUrl = $metaTags['canonical'];

// توليد JSON-LD
$jsonLD = json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// ===============================
// دالة مساعدة لإنشاء روابط داخلية
// ===============================
function createInternalLink($pageName, $anchorText = null) {
    global $seoManager;

    $reflection = new ReflectionClass($seoManager);
    $property = $reflection->getProperty('pagesContent');
    $property->setAccessible(true);
    $pages = $property->getValue($seoManager);

    if (isset($pages[$pageName])) {
        $page = $pages[$pageName];
        $text = $anchorText ?: $seoManager->extractPageName($page['title']);

        return '<a href="' . $page['url'] . '" title="' . htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') . '">' . $text . '</a>';
    }

    return '';
}

// ===============================
// دالة لإنشاء خريطة الموقع ديناميكياً
// ===============================
function generateSitemapHTML() {
    global $seoManager;
    $sitemapData = $seoManager->generateSitemapData();

    $html = '<ul class="sitemap-list">';
    foreach ($sitemapData as $item) {
        if ($item['priority'] >= 0.5) { // عرض الصفحات المهمة فقط
            $html .= '<li>';
            $html .= '<a href="' . $item['loc'] . '" class="sitemap-link">';
            $html .= basename($item['loc']);
            $html .= '</a>';
            $html .= '</li>';
        }
    }
    $html .= '</ul>';

    return $html;
}

// ===============================
// دالة لتحسين العناوين الداخلية
// ===============================
function optimizeInternalHeaders($content) {
    // تحسين العناوين H1-H6
    $patterns = [
        '/<h1>(.*?)<\/h1>/i' => '<h1 class="seo-optimized" itemprop="headline">$1</h1>',
        '/<h2>(.*?)<\/h2>/i' => '<h2 class="seo-subheading">$1</h2>',
        '/<h3>(.*?)<\/h3>/i' => '<h3 class="seo-tertiary">$1</h3>'
    ];

    foreach ($patterns as $pattern => $replacement) {
        $content = preg_replace($pattern, $replacement, $content);
    }

    return $content;
}

// ===============================
// إعدادات إضافية لتحسين SEO
// ===============================
$additionalMeta = [
    'author' => 'Webkoit Team',
    'copyright' => 'Webkoit ' . date('Y'),
    'language' => 'Arabic',
    'coverage' => 'Worldwide',
    'distribution' => 'Global',
    'rating' => 'General',
    'revisit-after' => '7 days',
    'googlebot' => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
    'bingbot' => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1'
];
?>