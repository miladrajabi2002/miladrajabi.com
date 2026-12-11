<?php
// داده‌ی گیت‌هاب: هر ۶ ساعت یک بار از github.com گرفته و در temp کش می‌شود.
// اگر گیت‌هاب در دسترس نبود، کش قدیمی و در نهایت داده‌ی ثابت پایین استفاده می‌شود.

const GH_USER = 'miladrajabi2002';
const GH_TTL = 6 * 3600;

function gh_fetch(string $url): ?string
{
    $ctx = stream_context_create(['http' => [
        'timeout' => 4,
        'header' => "User-Agent: miladrajabi.com\r\nAccept: text/html,application/json\r\n",
        'ignore_errors' => true,
    ]]);
    $body = @file_get_contents($url, false, $ctx);
    if ($body === false) {
        return null;
    }
    $status = $http_response_header[0] ?? '';
    return str_contains($status, ' 200') ? $body : null;
}

function gh_parse_calendar(string $html): ?array
{
    preg_match_all('/data-date="(\d{4}-\d{2}-\d{2})"[^>]*data-level="(\d)"/', $html, $m, PREG_SET_ORDER);
    if (count($m) < 300) {
        return null;
    }
    usort($m, fn($a, $b) => strcmp($a[1], $b[1]));
    $total = preg_match('/([\d,]+)\s+contributions?\s+in the last year/', $html, $t) ? (int) str_replace(',', '', $t[1]) : null;
    return [
        'start' => $m[0][1],
        'levels' => implode('', array_map(fn($c) => $c[2], $m)),
        'total' => $total,
    ];
}

function github_data(): array
{
    $fallback = [
        'start' => '2025-11-02',
        'levels' => '0000000000000000000000000000000000000000000000000000000000000000000000000000000000000000000002200100100000000000000000000000000000000000000000000000000000000000000000000200121000140000000000000000000000000000000000000000002112201000100011221223124244211232322111212110101011110001001000001132110112111111122121221212211100100111110003121200103123122210102110001101122',
        'total' => 1096,
        'repos' => 12,
        'since' => 2019,
    ];
    $file = sys_get_temp_dir() . '/miladrajabi-github.json';
    $cached = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
    if (is_array($cached) && time() - filemtime($file) < GH_TTL) {
        return $cached + $fallback;
    }

    $data = $cached ?: $fallback;
    $html = gh_fetch('https://github.com/users/' . GH_USER . '/contributions');
    if ($html && ($cal = gh_parse_calendar($html))) {
        $data = array_merge($data, array_filter($cal, fn($v) => $v !== null));
    }
    $user = gh_fetch('https://api.github.com/users/' . GH_USER);
    if ($user && ($u = json_decode($user, true)) && isset($u['public_repos'])) {
        $data['repos'] = (int) $u['public_repos'];
        $data['since'] = (int) substr((string) $u['created_at'], 0, 4);
    }
    // حتی در خطا هم فایل را تازه می‌کنیم تا هر درخواست دوباره گیت‌هاب را صدا نزند
    @file_put_contents($file, json_encode($data), LOCK_EX);
    return $data + $fallback;
}
