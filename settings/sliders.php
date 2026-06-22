<?php

require_once __DIR__.'/database.php';

function kodaktuelHeroSliders(): array
{
    $connection = kodaktuelDatabase();

    if (! $connection) {
        return kodaktuelFallbackSliders();
    }

    try {
        $statement = $connection->query(
            "select
                title,
                description,
                image_path,
                image_alt,
                button_text,
                button_url
            from web_sliders
            where deleted_at is null
                and is_active = true
                and (starts_at is null or starts_at <= now())
                and (ends_at is null or ends_at >= now())
            order by sort_order asc, id asc",
        );

        $sliders = array_map(
            static fn (array $slider): array => [
                'title' => $slider['title'] ?? '',
                'description' => $slider['description'] ?? '',
                'imageUrl' => kodaktuelStorageUrl($slider['image_path'] ?? ''),
                'imageAlt' => $slider['image_alt'] ?: ($slider['title'] ?? 'Kod Aktüel slider görseli'),
                'buttonText' => $slider['button_text'] ?? '',
                'buttonUrl' => $slider['button_url'] ?? '',
            ],
            $statement->fetchAll(),
        );

        return count($sliders) > 0 ? $sliders : kodaktuelFallbackSliders();
    } catch (Throwable $exception) {
        error_log('Kod Aktuel hero sliders query failed: '.$exception->getMessage());

        return kodaktuelFallbackSliders();
    }
}

function kodaktuelStorageUrl(string $path): string
{
    $path = ltrim($path, '/');

    if ($path === '') {
        return '/assets/imgs/banner_image.png';
    }

    return 'https://workspace.kodaktuel.com/storage/'.$path;
}

function kodaktuelFallbackSliders(): array
{
    return [
        [
            'title' => 'Kod Aktüel',
            'description' => 'Güçlü Web Çözümleriyle Dijital Dünyada Öne Çıkın.',
            'imageUrl' => '/assets/imgs/banner_image.png',
            'imageAlt' => 'Kod Aktüel hero görseli',
            'buttonText' => '',
            'buttonUrl' => '',
        ],
    ];
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
