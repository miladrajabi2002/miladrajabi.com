<?php
// پروژه‌ها و مهارت‌ها برای هر دو زبان. color رنگ افکت نقطه‌ای روی کارت است (r,g,b).
// برای حذف یک پروژه، کل آرایه‌اش را پاک کنید.
return [
    'skills' => [
        ['PHP', 'MySQL', 'PostgreSQL', 'Redis', 'SQLite', 'Linux', 'Nginx', 'PM2', 'Docker', 'Bash', 'Certbot / SSL', 'Git'],
        ['Next.js', 'React', 'TypeScript', 'Node.js', 'Tailwind CSS', 'Prisma', 'Drizzle', 'Python', 'Telegram Bot API', 'PWA / Web Push', 'OpenRouter', 'Claude Code'],
    ],

    'projects' => [
        [
            'name' => 'Vigent',
            'mark' => 'vigent.ir',
            'url' => 'https://vigent.ir',
            'status' => 'live',
            'color' => '99,102,241',
            'desc' => [
                'fa' => 'ایجنت هوش مصنوعی که روی وب‌سایت، واتس‌اپ، تلگرام، بله و اینستاگرام به مشتری‌ها جواب می‌دهد. پایگاه دانش، اتوماسیون فروشگاه و اشتراک ماهانه دارد.',
                'en' => 'An AI agent that answers customers on websites, WhatsApp, Telegram, Bale and Instagram, with a knowledge base, store automation and monthly billing.',
            ],
            'tags' => ['Next.js', 'PostgreSQL', 'pgvector', 'Redis', 'OpenRouter'],
            'links' => [['site', 'https://vigent.ir']],
        ],
        [
            'name' => 'ZarinPay',
            'mark' => 'zarinpay.me',
            'url' => 'https://zarinpay.me',
            'status' => 'live',
            'color' => '249,115,22',
            'desc' => [
                'fa' => 'ساخت لینک پرداخت و وریفای تراکنش، هم با زرین‌پال و هم کارت‌به‌کارت. پرداخت کارت‌به‌کارت با تطبیق پیامک بانک خودکار تأیید می‌شود و مدیریتش از داخل ربات تلگرام است.',
                'en' => 'Payment links and transaction verification through Zarinpal or card-to-card. Card transfers are confirmed automatically by matching bank SMS, and everything is managed from a Telegram bot.',
            ],
            'tags' => ['PHP', 'MySQL', 'Telegram Bot API', 'Zarinpal'],
            'links' => [['site', 'https://zarinpay.me'], ['docs', 'https://github.com/miladrajabi2002/zarinpay-doc']],
        ],
        [
            'name' => 'HesabYar',
            'mark' => 'hesabyar',
            'url' => '',
            'status' => 'private',
            'color' => '16,185,129',
            'desc' => [
                'fa' => 'حسابداری برای مغازه‌های خرید و فروش: فاکتور چندقلمی، چک و سررسید، طلب و بدهی اشخاص، موجودی انبار و گزارش سود با تاریخ شمسی. ربات تلگرام هم سررسید چک‌ها را یادآوری می‌کند.',
                'en' => 'Accounting for retail shops: multi-line invoices, cheques and due dates, customer balances, stock and profit reports on the Persian calendar. A Telegram bot reminds you before cheques are due.',
            ],
            'tags' => ['Next.js', 'Prisma', 'Telegram Mini App'],
            'links' => [],
        ],
        [
            'name' => 'MR Dashboard',
            'mark' => 'app.miladrajabi.com',
            'url' => '',
            'status' => 'private',
            'color' => '245,158,11',
            'desc' => [
                'fa' => 'داشبورد شخصی خودم به‌صورت PWA. درآمد و هزینه با Wallet همگام می‌شود، پیامک بانک خودش تراکنش ثبت می‌کند و دستیار AI با تأیید من کارها، یادآورها و یادداشت‌ها را مدیریت می‌کند.',
                'en' => 'My personal dashboard as a PWA. Income and expenses sync with Wallet, bank SMS turn into transactions on their own, and an AI assistant manages tasks, reminders and notes after I approve.',
            ],
            'tags' => ['Next.js', 'PWA', 'Web Push', 'SQLite', 'AI agent'],
            'links' => [],
        ],
        [
            'name' => 'Divar Dashboard',
            'mark' => 'divar-dashboard',
            'url' => '',
            'status' => 'internal',
            'color' => '220,38,38',
            'desc' => [
                'fa' => 'پنل مدیریت آگهی‌های دیوار با ورود OTP، آمار عملکرد هر آگهی و تحلیل زنده با AI. عنوان، متن و بنر آگهی را هم با مدل‌های زبانی و تصویری می‌سازد.',
                'en' => 'A panel for managing Divar ads with OTP login, per-ad performance stats and live AI reviews. It also writes titles and copy and generates ad banners with language and image models.',
            ],
            'tags' => ['Next.js', 'Drizzle', 'SQLite', 'OpenRouter'],
            'links' => [],
        ],
        [
            'name' => 'SEO Dashboard',
            'mark' => 'seo.miladrajabi.com',
            'url' => '',
            'status' => 'internal',
            'color' => '59,130,246',
            'desc' => [
                'fa' => 'رتبه‌ی کلمات کلیدی چند سایت را هر روز از Google Search Console می‌گیرد، تاریخچه‌اش را نگه می‌دارد و افت رتبه را زود نشان می‌دهد.',
                'en' => 'Pulls keyword rankings for several sites from Google Search Console every day, keeps the history and flags drops early.',
            ],
            'tags' => ['Next.js', 'Prisma', 'Search Console API'],
            'links' => [],
        ],
        [
            'name' => 'BadanePlus',
            'mark' => 'badaneplus.com',
            'url' => 'https://badaneplus.com',
            'status' => 'live',
            'color' => '202,138,4',
            'desc' => [
                'fa' => 'ویترین لوازم بدنه‌ی خودروهای ایرانی مثل ۲۰۶، سمند و پراید. محصولات و محتوای سایت کامل از ربات تلگرام مدیریت می‌شود.',
                'en' => 'A catalogue of body parts for Iranian cars such as the 206, Samand and Pride. Products and site content are managed entirely from a Telegram bot.',
            ],
            'tags' => ['Next.js', 'Node.js', 'Telegram Bot API'],
            'links' => [['site', 'https://badaneplus.com']],
        ],
        [
            'name' => 'Telegram Bots',
            'mark' => '@bots',
            'url' => '',
            'status' => 'live',
            'color' => '42,171,238',
            'desc' => [
                'fa' => 'چندین ربات تلگرام برای مشتری‌ها نوشته‌ام؛ از ربات کپچا و تبلیغات کانال تا بازی و دانلودر اینستاگرام. بعضی‌شان هنوز فعال‌اند و هر روز جواب می‌دهند.',
                'en' => 'Custom Telegram bots for clients, from captcha and channel ads to games and an Instagram downloader. Several are still running and answering every day.',
            ],
            'tags' => ['PHP', 'Telegram Bot API', 'MySQL'],
            'links' => [],
        ],
        [
            'name' => 'UserTelegramBot',
            'mark' => '~/userbot',
            'url' => 'https://github.com/miladrajabi2002/UserTelegramBot',
            'status' => 'oss',
            'color' => '55,118,171',
            'desc' => [
                'fa' => 'یوزربات تلگرام با Python برای دانلود و ذخیره‌ی خودکار رسانه‌ها.',
                'en' => 'A Python Telegram userbot that downloads and saves media automatically.',
            ],
            'tags' => ['Python', 'Telethon'],
            'links' => [['source', 'https://github.com/miladrajabi2002/UserTelegramBot']],
        ],
        [
            'name' => 'Server Scripts',
            'mark' => '~/server-scripts',
            'url' => 'https://github.com/miladrajabi2002/Docker-NPM',
            'status' => 'oss',
            'color' => '236,72,153',
            'desc' => [
                'fa' => 'اسکریپت‌های Bash برای بالا آوردن سایت با Docker و تنظیم خودکار سرور، به‌علاوه‌ی ابزارهای مدیریت روزمره‌ی سرور لینوکس.',
                'en' => 'Bash scripts that bring a site up with Docker and configure the server automatically, plus tools for day-to-day Linux server work.',
            ],
            'tags' => ['Bash', 'Docker', 'Nginx'],
            'links' => [['source', 'https://github.com/miladrajabi2002/Docker-NPM', 'Docker-NPM'], ['source', 'https://github.com/miladrajabi2002/ServerManagement', 'ServerManagement']],
        ],
    ],
];
