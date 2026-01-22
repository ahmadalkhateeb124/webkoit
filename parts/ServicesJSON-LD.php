<?php
// ==============================
// Services JSON-LD محسن لتحسين SEO
// ==============================

$services = [
    "@context" => "https://schema.org",
    "@graph" => [
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-webhosting",
            "name" => "خدمات استضافة المواقع الإلكترونية",
            "serviceType" => "Web Hosting Service",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit",
                "url" => "https://webkoit.com"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/webhosting",
            "description" => "نساعد العملاء على حجز أفضل استضافة لمواقعهم مع شركات موثوقة لضمان سرعة تحميل عالية وأمان متقدم للمواقع الإلكترونية.",
            "offers" => [
                "@type" => "Offer",
                "category" => "Web Hosting",
                "availability" => "https://schema.org/InStock"
            ],
            "hasOfferCatalog" => [
                "@type" => "OfferCatalog",
                "name" => "باقات الاستضافة",
                "itemListElement" => [
                    [
                        "@type" => "Offer",
                        "name" => "الباقة الأساسية",
                        "description" => "استضافة مشتركة مع مساحة تخزين 10GB"
                    ],
                    [
                        "@type" => "Offer",
                        "name" => "الباقة المتقدمة",
                        "description" => "استضافة VPS مع أداء عالي"
                    ]
                ]
            ]
        ],
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-webdesign",
            "name" => "تصميم المواقع الإلكترونية",
            "serviceType" => "Web Design Service",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/designwebsites",
            "description" => "نقدم تصميم مواقع إلكترونية احترافية متجاوبة مع جميع الأجهزة، مع واجهات مستخدم حديثة (UI/UX) وتحسين تجربة المستخدم.",
            "offers" => [
                "@type" => "Offer",
                "category" => "Web Design",
                "availability" => "https://schema.org/InStock"
            ],
            "serviceOutput" => [
                "@type" => "WebApplication",
                "name" => "موقع إلكتروني متكامل",
                "browserRequirements" => "يتطلب متصفح حديث"
            ]
        ],
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-integrated-solutions",
            "name" => "حلول رقمية متكاملة",
            "serviceType" => "Digital Solutions Service",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/Integratedsolutions",
            "description" => "حلول رقمية شاملة تشمل تصميم المواقع، تطوير التطبيقات، خدمات SEO، وإدارة الحملات الإعلانية لتحقيق أهداف أعمالك.",
            "offers" => [
                "@type" => "Offer",
                "category" => "Digital Solutions",
                "availability" => "https://schema.org/InStock"
            ],
            "hasOfferCatalog" => [
                "@type" => "OfferCatalog",
                "name" => "الحلول المتكاملة",
                "itemListElement" => [
                    [
                        "@type" => "Service",
                        "name" => "حلول الشركات الصغيرة"
                    ],
                    [
                        "@type" => "Service",
                        "name" => "حلول الشركات المتوسطة"
                    ],
                    [
                        "@type" => "Service",
                        "name" => "حلول الشركات الكبيرة"
                    ]
                ]
            ]
        ],
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-maintenance",
            "name" => "صيانة ودعم المواقع",
            "serviceType" => "Website Maintenance Service",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/maintenancesupport",
            "description" => "خدمات صيانة شاملة للمواقع الإلكترونية تشمل التحديثات الأمنية، النسخ الاحتياطي، تحسين الأداء، والدعم الفني المستمر.",
            "offers" => [
                "@type" => "Offer",
                "category" => "Maintenance",
                "availability" => "https://schema.org/InStock"
            ],
            "serviceOutput" => [
                "@type" => "DigitalDocument",
                "name" => "تقارير الصيانة"
            ]
        ],
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-seo",
            "name" => "تحسين محركات البحث (SEO)",
            "serviceType" => "SEO Service",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/searchoptimization",
            "description" => "خدمات SEO متقدمة لتحسين ظهور موقعك في نتائج محركات البحث، زيادة الزوار العضويين، وتحسين ترتيب الكلمات المفتاحية.",
            "offers" => [
                "@type" => "Offer",
                "category" => "SEO",
                "availability" => "https://schema.org/InStock"
            ],
            "serviceOutput" => [
                "@type" => "Report",
                "name" => "تقارير تحليل SEO"
            ]
        ],
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-google-ads",
            "name" => "إدارة إعلانات Google Ads",
            "serviceType" => "Google Ads Management Service",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/Admanagement",
            "description" => "إدارة احترافية لحملات Google Ads لزيادة المبيعات، تحسين عائد الاستثمار (ROI)، واستهداف العملاء المحتملين بدقة.",
            "offers" => [
                "@type" => "Offer",
                "category" => "Google Ads",
                "availability" => "https://schema.org/InStock"
            ],
            "serviceOutput" => [
                "@type" => "Report",
                "name" => "تقارير أداء الحملات"
            ]
        ],
        [
            "@type" => "Service",
            "@id" => "https://webkoit.com/#service-google-business",
            "name" => "خدمات Google للأعمال",
            "serviceType" => "Google Business Services",
            "provider" => [
                "@type" => "Organization",
                "@id" => "https://webkoit.com/#organization",
                "name" => "Webkoit"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "Jordan"
            ],
            "url" => "https://webkoit.com/GoogleServices",
            "description" => "خدمات متكاملة لتعزيز حضورك على Google تشمل إدارة Google Business Profile، تحسين خرائط Google، وتحليلات Google Analytics.",
            "offers" => [
                "@type" => "Offer",
                "category" => "Google Services",
                "availability" => "https://schema.org/InStock"
            ],
            "hasOfferCatalog" => [
                "@type" => "OfferCatalog",
                "name" => "خدمات جوجل",
                "itemListElement" => [
                    [
                        "@type" => "Service",
                        "name" => "Google Business Profile"
                    ],
                    [
                        "@type" => "Service",
                        "name" => "Google Maps Optimization"
                    ],
                    [
                        "@type" => "Service",
                        "name" => "Google Analytics Setup"
                    ]
                ]
            ]
        ]
    ]
];

// ==============================
// إضافة بيانات المنظمة للشركة (Organization)
// ==============================
$organizationData = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "@id" => "https://webkoit.com/#organization",
    "name" => "Webkoit",
    "url" => "https://webkoit.com",
    "logo" => "https://webkoit.com/img/logo/logo.png",
    "description" => "شركة متخصصة في تصميم وتطوير المواقع الإلكترونية، خدمات SEO، والتسويق الرقمي في الأردن.",
    "address" => [
        "@type" => "PostalAddress",
        "addressCountry" => "JO",
        "addressLocality" => "Amman",
        "addressRegion" => "Amman Governorate"
    ],
    "contactPoint" => [
        "@type" => "ContactPoint",
        "contactType" => "customer service",
        "availableLanguage" => ["Arabic", "English"],
        "email" => "info@webkoit.com"
    ],
    "sameAs" => [
        "https://twitter.com/webkoit",
        "https://facebook.com/webkoit",
        "https://linkedin.com/company/webkoit"
    ],
    "founder" => [
        "@type" => "Person",
        "name" => "فريق Webkoit"
    ],
    "foundingDate" => "2020",
    "numberOfEmployees" => [
        "@type" => "QuantitativeValue",
        "value" => "10-50"
    ]
];

// ==============================
// دمج البيانات في كتلة واحدة
// ==============================
$combinedStructuredData = [
    "@context" => "https://schema.org",
    "@graph" => [
        $organizationData,
        ...$services["@graph"]
    ]
];

// ==============================
// إرجاع البيانات المحسنة
// ==============================
$services = $combinedStructuredData;
?>