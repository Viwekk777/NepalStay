<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Rooms;

class SeoController
{
    public function __construct(private Rooms $rooms)
    {
    }

    public function sitemap(): void
    {
        $urls = [
            'https://nepalstay.bibeklamsal.tech/',
            'https://nepalstay.bibeklamsal.tech/rooms',
            'https://nepalstay.bibeklamsal.tech/about',
            'https://nepalstay.bibeklamsal.tech/contact',
        ];

        foreach ($this->rooms->getAllRoomIds() as $roomId) {
            $urls[] = 'https://nepalstay.bibeklamsal.tech/room?' . http_build_query([
                'room_id' => $roomId,
            ]);
        }

        header('Content-Type: application/xml; charset=UTF-8');
        header('Cache-Control: public, max-age=3600');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            echo '  <url><loc>' . htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>' . "\n";
        }
        echo '</urlset>';
    }
}
