<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $path = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

function seoCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function renderSeoView(string $view, array $variables = []): string
{
    extract($variables, EXTR_SKIP);
    ob_start();
    require $view;
    return (string) ob_get_clean();
}

class SeoTestRooms extends \App\Models\Rooms
{
    public function __construct(private array $items)
    {
    }

    public function getAllRoomIds(): array
    {
        return $this->items;
    }
}

$root = dirname(__DIR__);
$_SESSION = [];
$cases = [
    [
        'view' => $root . '/Views/Home.php',
        'variables' => ['rooms' => []],
        'title' => 'Stay in Pokhara, Nepal — NepalStay',
        'canonical' => 'https://nepalstay.bibeklamsal.tech/',
    ],
    [
        'view' => $root . '/Views/rooms.php',
        'variables' => ['rooms' => []],
        'title' => 'Rooms in Pokhara, Nepal — NepalStay',
        'canonical' => 'https://nepalstay.bibeklamsal.tech/rooms',
    ],
    [
        'view' => $root . '/Views/about.php',
        'title' => 'About NepalStay in Pokhara — NepalStay',
        'canonical' => 'https://nepalstay.bibeklamsal.tech/about',
    ],
    [
        'view' => $root . '/Views/contact.php',
        'title' => 'Booking help in Pokhara — NepalStay',
        'canonical' => 'https://nepalstay.bibeklamsal.tech/contact',
    ],
    [
        'view' => $root . '/Views/roomdetial.php',
        'variables' => [
            'room' => ['id' => 7, 'title' => 'Lake View Room', 'description' => 'A sample room'],
            'title' => 'Lake View Room',
            'price' => 2500,
            'capacity' => 3,
            'amenities' => '[]',
            'images' => [],
        ],
        'title' => 'Lake View Room in Pokhara, Nepal — NepalStay',
        'canonical' => 'https://nepalstay.bibeklamsal.tech/room?room_id=7',
    ],
];

$descriptions = [];
foreach ($cases as $case) {
    $html = renderSeoView($case['view'], $case['variables'] ?? []);
    seoCheck(str_contains($html, '<title>' . $case['title'] . '</title>'), 'Public page title is missing or incorrect.');
    seoCheck(
        preg_match('/<meta name="description" content="([^"]+)">/', $html, $descriptionMatch) === 1,
        'Public page description is missing.'
    );
    $descriptions[] = $descriptionMatch[1];
    seoCheck(str_contains($html, '<meta name="robots" content="index, follow">'), 'Public page is not indexable.');
    seoCheck(str_contains($html, '<link rel="canonical" href="' . $case['canonical'] . '">'), 'Public canonical URL is missing or incorrect.');
    seoCheck(str_contains($html, '<meta property="og:url" content="' . $case['canonical'] . '">'), 'Open Graph URL is missing or incorrect.');
}
seoCheck(count(array_unique($descriptions)) === count($cases), 'Indexable pages must have unique meta descriptions.');
$homeHtml = renderSeoView($root . '/Views/Home.php', ['rooms' => []]);
preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $homeHtml, $homeSchemaMatch);
$homeSchema = json_decode($homeSchemaMatch[1] ?? '', true);
seoCheck(($homeSchema['@graph'][0]['@type'] ?? null) === 'WebSite', 'Homepage WebSite structured data is missing or invalid.');
$roomHtml = renderSeoView($root . '/Views/roomdetial.php', [
    'room' => ['id' => 7, 'title' => 'Lake View Room', 'description' => 'A sample room'],
    'title' => 'Lake View Room',
    'price' => 2500,
    'capacity' => 3,
    'amenities' => '[]',
    'images' => [],
]);
preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $roomHtml, $roomSchemaMatch);
$roomSchema = json_decode($roomSchemaMatch[1] ?? '', true);
seoCheck(($roomSchema['@type'] ?? null) === 'BreadcrumbList', 'Room breadcrumb structured data is missing or invalid.');

$privateHtml = renderSeoView($root . '/Views/partials/header.php', ['pageTitle' => 'Private page']);
seoCheck(str_contains($privateHtml, '<meta name="robots" content="noindex, nofollow">'), 'Private pages must default to noindex.');
seoCheck(!str_contains($privateHtml, '<link rel="canonical"'), 'Private pages must not receive a public canonical URL.');
$searchHtml = renderSeoView($root . '/Views/rooms.php', [
    'rooms' => [],
    'robots' => 'noindex, nofollow',
]);
seoCheck(str_contains($searchHtml, '<meta name="robots" content="noindex, nofollow">'), 'Availability search results must not be indexable.');
seoCheck(!str_contains($searchHtml, '<link rel="canonical"'), 'Availability search results must not advertise an indexable canonical.');

$rooms = new SeoTestRooms([7]);
$controller = new \App\Controllers\SeoController($rooms);
ob_start();
$controller->sitemap();
$sitemap = (string) ob_get_clean();
seoCheck(str_contains($sitemap, '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'), 'Sitemap namespace is incorrect.');
seoCheck(str_contains($sitemap, '<loc>https://nepalstay.bibeklamsal.tech/</loc>'), 'Sitemap homepage is missing.');
seoCheck(str_contains($sitemap, '<loc>https://nepalstay.bibeklamsal.tech/room?room_id=7</loc>'), 'Database-backed room URL is missing from sitemap.');
seoCheck(substr_count($sitemap, '<url>') === 5, 'Sitemap should contain four public pages and the listed room.');
$xml = new DOMDocument();
seoCheck($xml->loadXML($sitemap), 'Sitemap must be well-formed XML.');
$robots = file_get_contents($root . '/robots.txt');
seoCheck(is_string($robots) && str_contains($robots, 'Sitemap: https://nepalstay.bibeklamsal.tech/sitemap.xml'), 'Robots file must point to the sitemap.');

echo "SEO regression checks passed.\n";
