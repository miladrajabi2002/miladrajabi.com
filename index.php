<?php
declare(strict_types=1);

// مسیرها: «/» فارسی، «/en» انگلیسی؛ بقیه ۴۰۴ با زبان نزدیک‌تر
$path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$path = $path === '' || $path === '/index.php' ? '/' : $path;
$routes = ['/' => 'fa', '/en' => 'en'];
$notFound = !isset($routes[$path]);
$lang = $routes[$path] ?? (str_starts_with($path, '/en') ? 'en' : 'fa');
if ($notFound) {
    http_response_code(404);
}

// زبان بر اساس کشور IP: ایران، افغانستان و تاجیکستان فارسی، بقیه انگلیسی.
// فقط برای آدم‌ها و فقط تا وقتی خودشان زبان را عوض نکرده‌اند؛ انتخاب دستی در کوکی lang می‌ماند.
const FA_COUNTRIES = ['IR', 'AF', 'TJ'];
const GEO_DB = '/var/lib/GeoIP/dbip-country-lite.mmdb';
function visitor_lang(): ?string
{
    // مرورگر فارسی (مثلاً کاربر ایرانی پشت VPN) هم فارسی می‌بیند
    if (str_starts_with(strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 'fa')) {
        return 'fa';
    }
    if (!class_exists('MaxMind\Db\Reader') || !is_file(GEO_DB)) {
        return null;
    }
    try {
        $r = new MaxMind\Db\Reader(GEO_DB);
        $cc = $r->get($_SERVER['REMOTE_ADDR'] ?? '')['country']['iso_code'] ?? null;
        $r->close();
    } catch (Throwable) {
        return null;
    }
    return $cc === null ? null : (in_array($cc, FA_COUNTRIES, true) ? 'fa' : 'en');
}
if (!$notFound && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $fromSite = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_HOST) === ($_SERVER['HTTP_HOST'] ?? 'miladrajabi.com');
    $bot = preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|lighthouse|headless|curl|wget/i', $_SERVER['HTTP_USER_AGENT'] ?? '') === 1;
    $want = null;
    if ($fromSite) {
        // تنها لینک داخلی بین دو زبان دکمه‌ی زبان داک است؛ یعنی کاربر خودش انتخاب کرده
        setcookie('lang', $lang, ['expires' => time() + 365 * 86400, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax']);
    } elseif (in_array($_COOKIE['lang'] ?? '', ['fa', 'en'], true)) {
        $want = $_COOKIE['lang'];
    } elseif (!$bot) {
        $want = visitor_lang();
    }
    if ($want && $want !== $lang) {
        $qs = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
        header('Cache-Control: private, no-store');
        header('Location: ' . ($want === 'fa' ? '/' : '/en') . ($qs !== '' ? '?' . $qs : ''), true, 302);
        exit;
    }
}
header('Vary: Cookie, Accept-Language');

$t = require __DIR__ . '/content/' . $lang . '.php';
$data = require __DIR__ . '/content/projects.php';
require __DIR__ . '/content/github.php';
$gh = $notFound ? [] : github_data();

$fa = $lang === 'fa';
const SITE = 'https://miladrajabi.com';
const ASSET_V = '20261211b';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
// اعداد در نسخه‌ی فارسی با رقم فارسی
function num(int|string $n, bool $fa): string
{
    $s = is_int($n) ? number_format($n, 0, '.', $fa ? '' : ',') : $n;
    return $fa ? strtr($s, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']) : $s;
}
function icon(string $name): string
{
    $p = [
        'globe' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm6.9 6h-2.9a15.7 15.7 0 0 0-1.4-3.6A8 8 0 0 1 18.9 8ZM12 4c.8 1.2 1.5 2.5 1.9 4h-3.8c.4-1.5 1.1-2.8 1.9-4ZM4.3 14a8 8 0 0 1 0-4h3.4a16.5 16.5 0 0 0 0 4H4.3Zm.8 2h2.9c.3 1.3.8 2.5 1.4 3.6A8 8 0 0 1 5.1 16ZM8 8H5.1a8 8 0 0 1 4.3-3.6C8.8 5.5 8.3 6.7 8 8Zm4 12c-.8-1.2-1.5-2.5-1.9-4h3.8c-.4 1.5-1.1 2.8-1.9 4Zm2.3-6H9.7a14.7 14.7 0 0 1 0-4h4.6a14.7 14.7 0 0 1 0 4Zm.3 5.6c.6-1.1 1.1-2.3 1.4-3.6h2.9a8 8 0 0 1-4.3 3.6Zm1.7-5.6a16.5 16.5 0 0 0 0-4h3.4a8 8 0 0 1 0 4h-3.4Z',
        'github' => 'M12 2a10 10 0 0 0-3.16 19.49c.5.1.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.46-1.16-1.11-1.48-1.11-1.48-.9-.62.07-.61.07-.61 1 .07 1.52 1.02 1.52 1.02.89 1.5 2.33 1.07 2.9.82.09-.64.35-1.07.63-1.32-2.22-.25-4.56-1.1-4.56-4.93 0-1.1.4-2 1.03-2.7-.1-.26-.45-1.28.1-2.66 0 0 .84-.27 2.75 1.03A9.6 9.6 0 0 1 12 6.8c.85 0 1.71.11 2.51.34 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.2 2.4.1 2.66.63.7 1.03 1.6 1.03 2.7 0 3.84-2.34 4.67-4.58 4.92.36.31.68.92.68 1.87v2.77c0 .27.18.59.69.49A10 10 0 0 0 12 2Z',
        'telegram' => 'M9.78 18.65c-.39 0-.33-.15-.47-.52l-1.2-3.95 9.23-5.82c.44-.27.84-.12.51.18l-7.48 6.75-.29 3.01c.42 0 .6-.19.83-.41l1.99-1.93 4.14 3.06c.77.43 1.32.21 1.52-.71l2.75-12.98c.3-1.13-.43-1.64-1.16-1.31L3.16 10.58c-1.1.44-1.09 1.06-.2 1.34l4.35 1.36 10.1-6.37c.48-.29.92-.13.56.19',
        'mail' => 'M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4.24-7.38 4.61a1.2 1.2 0 0 1-1.24 0L4 8.24V6l8 5 8-5v2.24Z',
        'phone' => 'M6.62 10.79a15.07 15.07 0 0 0 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24a11.36 11.36 0 0 0 3.57.57c.55 0 1 .45 1 1V20a1 1 0 0 1-1 1C10.85 21 3 13.15 3 3a1 1 0 0 1 1-1h3.5c.55 0 1 .45 1 1 0 1.24.2 2.45.57 3.57.12.35.03.74-.24 1.02l-2.21 2.2Z',
        'home' => 'M12 3 2 11.5h3V21h5.5v-6h3v6H19v-9.5h3z',
        'grid' => 'M4 4h7v7H4zm9 0h7v7h-7zM4 13h7v7H4zm9 0h7v7h-7z',
        'sun' => 'M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0-5 1.5 3h-3zm0 20-1.5-3h3zM2 12l3-1.5v3zm20 0-3 1.5v-3zM4.9 4.9l3.2 1.1-2.1 2.1zm14.2 14.2-3.2-1.1 2.1-2.1zM4.9 19.1 6 15.9l2.1 2.1zM19.1 4.9 18 8.1 15.9 6z',
        'moon' => 'M20.7 14.4A8.5 8.5 0 0 1 9.6 3.3 9 9 0 1 0 20.7 14.4Z',
        'lock' => 'M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5Zm-3 8V7a3 3 0 1 1 6 0v3H9Z',
    ];
    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . $p[$name] . '"/></svg>';
}
$linkIcon = ['site' => 'globe', 'docs' => 'github', 'source' => 'github', 'bot' => 'telegram', 'channel' => 'telegram'];
$canonical = SITE . ($fa ? '/' : '/en');
$v = '?v=' . ASSET_V;
?>
<!doctype html>
<html lang="<?= e($t['lang']) ?>" dir="<?= e($t['dir']) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($notFound ? $t['not_found_title'] . ' | ' . $t['name'] : $t['meta_title']) ?></title>
<meta name="description" content="<?= e($t['meta_desc']) ?>">
<?php if (!$notFound): ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="fa" href="<?= SITE ?>/">
<link rel="alternate" hreflang="en" href="<?= SITE ?>/en">
<link rel="alternate" hreflang="x-default" href="<?= SITE ?>/">
<?php else: ?>
<meta name="robots" content="noindex">
<?php endif; ?>
<meta property="og:type" content="profile">
<meta property="og:title" content="<?= e($t['meta_title']) ?>">
<meta property="og:description" content="<?= e($t['meta_desc']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= SITE ?>/assets/img/og.png">
<meta property="og:locale" content="<?= e($t['og_locale']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#09090b" media="(prefers-color-scheme: dark)">
<link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg<?= $v ?>">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon-32.png<?= $v ?>">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preload" href="/assets/fonts/<?= $fa ? 'estedad.woff2' : 'geist-latin.woff2' ?>" as="font" type="font/woff2" crossorigin>
<script>try{var s=localStorage.getItem('theme');if(s==='dark'||s==='light')document.documentElement.dataset.theme=s}catch(e){}</script>
<link rel="stylesheet" href="/assets/css/site.css<?= $v ?>">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $t['name'],
    'alternateName' => $fa ? 'Milad Rajabi' : 'میلاد رجبی',
    'url' => SITE,
    'image' => SITE . '/assets/img/icon-512.png',
    'jobTitle' => $fa ? 'توسعه‌دهنده‌ی بک‌اند' : 'Backend developer',
    'sameAs' => ['https://github.com/miladrajabi2002', 'https://t.me/miladrajabi2002'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
<canvas id="sparks" aria-hidden="true"></canvas>
<div class="page" id="home">
  <canvas id="flicker" aria-hidden="true"></canvas>
  <div class="col">
<?php if ($notFound): ?>
    <main class="nf">
      <img class="logo-img logo-light" src="/assets/img/logo.webp" alt="" width="180" height="90">
      <img class="logo-img logo-dark" src="/assets/img/logo-dark.webp" alt="" width="180" height="90">
      <h1>404 · <?= e($t['not_found_title']) ?></h1>
      <p><?= e($t['not_found_body']) ?></p>
      <a class="btn primary" href="<?= e($t['path']) ?>"><?= e($t['not_found_back']) ?></a>
    </main>
<?php else: ?>
    <header class="hero">
      <div class="hero-text">
        <h1><?php foreach ($t['hero_words'] as $i => $w): ?><span class="w" style="--i:<?= $i ?>"><?= e($w) ?></span> <?php endforeach; ?></h1>
        <p class="sub bf" style="--d:3"><?= e($t['hero_sub']) ?></p>
        <ul class="highlights" aria-label="<?= e($t['highlights_label']) ?>">
<?php foreach ($t['highlights'] as $i => $h): ?>
          <li class="bf" style="--d:<?= 4 + $i * 0.5 ?>"><?= e($h) ?></li>
<?php endforeach; ?>
        </ul>
      </div>
      <div class="avatar bf" style="--d:2">
        <img class="logo-light" src="/assets/img/avatar.webp" alt="<?= e($t['avatar_alt']) ?>" width="200" height="200">
        <img class="logo-dark" src="/assets/img/avatar-dark.webp" alt="" width="200" height="200">
      </div>
    </header>

    <main>
      <section class="about" aria-labelledby="about-h">
        <h2 class="h2 bf" style="--d:5" id="about-h"><?= e($t['about_title']) ?></h2>
        <div class="about-body bf" style="--d:6">
<?php foreach ($t['about'] as $p): ?>
          <p><?= $p /* متن ثابت خودمان، با <b> */ ?></p>
<?php endforeach; ?>
        </div>
      </section>

      <section aria-labelledby="skills-h">
        <h2 class="h2 bf" style="--d:7" id="skills-h"><?= e($t['skills_title']) ?></h2>
        <div class="marquee bf" style="--d:8" aria-label="<?= e($t['skills_label']) ?>">
<?php foreach ($data['skills'] as $r => $row): ?>
          <div class="track<?= $r ? ' rev' : '' ?>">
<?php for ($k = 0; $k < 2; $k++): ?>
            <div class="set"<?= $k ? ' aria-hidden="true"' : '' ?>><?php foreach ($row as $s): ?><span class="badge"><?= e($s) ?></span><?php endforeach; ?></div>
<?php endfor; ?>
          </div>
<?php endforeach; ?>
        </div>
      </section>

      <section id="projects" aria-labelledby="projects-h">
        <div class="intro reveal">
          <span class="pill"><?= e($t['projects_pill']) ?></span>
          <h2 id="projects-h"><?= e($t['projects_title']) ?></h2>
          <p><?= e($t['projects_sub']) ?></p>
        </div>
        <div class="projects">
<?php foreach ($data['projects'] as $pr): $tag = $pr['url'] ? 'a' : 'div'; ?>
          <article class="proj<?= $pr['status'] === 'off' ? ' is-off' : '' ?>" data-color="<?= e($pr['color']) ?>">
            <<?= $tag ?> class="proj-vis"<?= $pr['url'] ? ' href="' . e($pr['url']) . '" target="_blank" rel="noopener" aria-label="' . e($pr['name']) . '"' : '' ?>>
              <canvas aria-hidden="true"></canvas>
              <span class="mark"><?= $pr['status'] === 'private' ? icon('lock') : '' ?><?= e($pr['mark']) ?></span>
            </<?= $tag ?>>
            <div class="proj-body">
              <div class="proj-head">
                <h3><?= e($pr['name']) ?></h3>
                <span class="state s-<?= e($pr['status']) ?>"><i></i><?= e($t['status'][$pr['status']]) ?></span>
              </div>
              <p><?= e($pr['desc'][$lang]) ?></p>
              <div class="tags"><?php foreach ($pr['tags'] as $tg): ?><span class="tag"><?= e($tg) ?></span><?php endforeach; ?></div>
<?php if ($pr['links']): ?>
              <div class="plinks">
<?php foreach ($pr['links'] as $l): ?>
                <a class="plink" href="<?= e($l[1]) ?>" target="_blank" rel="noopener"><?= icon($linkIcon[$l[0]]) ?><?= e($l[2] ?? $t['link'][$l[0]]) ?></a>
<?php endforeach; ?>
              </div>
<?php endif; ?>
            </div>
          </article>
<?php endforeach; ?>
        </div>
        <div class="proj-dots" aria-hidden="true"><?php foreach ($data['projects'] as $i => $_): ?><i<?= $i ? '' : ' class="on"' ?>></i><?php endforeach; ?></div>
      </section>

      <section id="github" aria-labelledby="gh-h">
        <div class="gh-head reveal">
          <h2 class="h2" id="gh-h"><?= e($t['gh_title']) ?></h2>
          <span><?= sprintf(e($t['gh_total']), '<b>' . num($gh['total'], $fa) . '</b>') ?></span>
        </div>
        <div class="cal-scroll">
          <div class="cal" id="cal" role="img" aria-label="<?= e($t['gh_aria']) ?>">
<?php
$pad = (int) date('w', strtotime($gh['start']));
echo str_repeat('<i class="pad"></i>', $pad);
$cells = str_split($gh['levels']);
foreach ($cells as $i => $l) {
    echo '<i data-l="', $l, '"', $i === count($cells) - 1 ? ' class="now"' : '', ' style="--c:', intdiv($i + $pad, 7), '"></i>';
}
?>
          </div>
        </div>
        <div class="gh-foot">
          <span><?= e(sprintf($t['gh_foot'], num($gh['repos'], $fa), num((string) $gh['since'], $fa))) ?></span>
          <a href="https://github.com/miladrajabi2002" target="_blank" rel="noopener" dir="ltr">github.com/miladrajabi2002</a>
        </div>
      </section>

      <section class="contact" id="contact" aria-labelledby="contact-h">
        <div class="contact-card reveal">
          <div class="cgrid-wrap" aria-hidden="true"><canvas class="cgrid"></canvas></div>
          <span class="pill"><?= e($t['contact_pill']) ?></span>
          <h2 id="contact-h"><?= e($t['contact_title']) ?></h2>
          <p class="sub"><?= preg_replace('/\{(.+?)\}/u', '<a class="ilink" href="https://t.me/miladrajabi2002" target="_blank" rel="noopener">$1</a>', e($t['contact_sub'])) ?></p>
          <div class="actions">
            <a class="btn primary" href="https://t.me/miladrajabi2002" target="_blank" rel="noopener"><?= icon('telegram') ?><?= e($t['contact_tg']) ?></a>
            <button class="btn" type="button" data-copy="+989128352271"><?= icon('phone') ?><span class="ltr">+98 912 835 2271</span></button>
          </div>
          <p class="note" id="note" aria-live="polite" data-copied="<?= e($t['copied']) ?>" data-fallback="<?= e($t['copy_fallback']) ?>"><?= e($t['copy_hint']) ?></p>
        </div>
      </section>
    </main>
<?php endif; ?>

    <footer><?= e(sprintf($t['footer'], $t['year'])) ?></footer>
  </div>
</div>

<div class="dock-wrap">
  <nav class="dock" id="dock" aria-label="<?= e($t['dock']['nav']) ?>">
    <a class="it" href="<?= $notFound ? e($t['path']) : '#home' ?>" aria-label="<?= e($t['dock']['home']) ?>"><span class="tip"><?= e($t['dock']['home']) ?></span><?= icon('home') ?></a>
    <a class="it" href="<?= $notFound ? e($t['path']) . '#projects' : '#projects' ?>" aria-label="<?= e($t['dock']['projects']) ?>"><span class="tip"><?= e($t['dock']['projects']) ?></span><?= icon('grid') ?></a>
    <span class="sep"></span>
    <a class="it" href="https://github.com/miladrajabi2002" target="_blank" rel="noopener" aria-label="<?= e($t['dock']['github']) ?>"><span class="tip"><?= e($t['dock']['github']) ?></span><?= icon('github') ?></a>
    <a class="it" href="https://t.me/miladrajabi2002" target="_blank" rel="noopener" aria-label="<?= e($t['dock']['telegram']) ?>"><span class="tip"><?= e($t['dock']['telegram']) ?></span><?= icon('telegram') ?></a>
    <a class="it" href="<?= $notFound ? e($t['path']) . '#contact' : '#contact' ?>" aria-label="<?= e($t['dock']['contact']) ?>"><span class="tip"><?= e($t['dock']['contact']) ?></span><?= icon('mail') ?></a>
    <span class="sep"></span>
    <button class="it" type="button" id="themeBtn" aria-label="<?= e($t['dock']['theme']) ?>"><span class="tip"><?= e($t['dock']['theme']) ?></span><span class="i-sun"><?= icon('sun') ?></span><span class="i-moon"><?= icon('moon') ?></span></button>
    <a class="it lang" href="<?= e($t['alt_path']) ?>" hreflang="<?= $fa ? 'en' : 'fa' ?>" lang="<?= $fa ? 'en' : 'fa' ?>" aria-label="<?= e($t['alt_name']) ?>"><span class="tip"><?= e($t['alt_name']) ?></span><?= e($t['alt_label']) ?></a>
  </nav>
</div>

<script src="/assets/js/site.js<?= $v ?>" defer></script>
</body>
</html>
