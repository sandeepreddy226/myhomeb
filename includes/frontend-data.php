<?php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}

require_once __DIR__ . '/../admin/config/constants.php';
require_once __DIR__ . '/../admin/config/db.php';

if (!function_exists('mh_esc')) {
    function mh_esc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('mh_hero_title_html')) {
    function mh_hero_title_html(?string $title, ?string $highlight = null): string
    {
        $title = trim((string) $title);
        $highlight = trim((string) $highlight);

        if ($title === '' && $highlight === '') {
            return '';
        }

        if ($highlight === '') {
            return mh_esc($title);
        }

        if ($title !== '') {
            $pos = function_exists('mb_stripos')
                ? mb_stripos($title, $highlight)
                : stripos($title, $highlight);

            if ($pos !== false) {
                $length = function_exists('mb_strlen') ? mb_strlen($highlight) : strlen($highlight);
                $before = function_exists('mb_substr') ? mb_substr($title, 0, $pos) : substr($title, 0, $pos);
                $matched = function_exists('mb_substr') ? mb_substr($title, $pos, $length) : substr($title, $pos, $length);
                $after = function_exists('mb_substr') ? mb_substr($title, $pos + $length) : substr($title, $pos + $length);

                return mh_esc($before) . '<span>' . mh_esc($matched) . '</span>' . mh_esc($after);
            }
        }

        if ($title === '') {
            return '<span>' . mh_esc($highlight) . '</span>';
        }

        return mh_esc($title) . ' <span>' . mh_esc($highlight) . '</span>';
    }
}

if (!function_exists('mh_excerpt')) {
    function mh_excerpt(?string $text, int $limit = 130): string
    {
        $text = trim(strip_tags((string) $text));
        if ($text === '') {
            return '';
        }

        if (function_exists('mb_strlen') && mb_strlen($text) > $limit) {
            return rtrim(mb_substr($text, 0, $limit - 3)) . '...';
        }

        return strlen($text) > $limit ? rtrim(substr($text, 0, $limit - 3)) . '...' : $text;
    }
}

if (!function_exists('mh_asset_url')) {
    function mh_asset_url(?string $path, string $uploadDir = ''): string
    {
        $path = trim(str_replace('\\', '/', (string) $path));
        if ($path === '') {
            return 'assets/images/resources/error-page-img1.png';
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        if (strpos($path, 'assets/') === 0 || strpos($path, 'uploads/') === 0) {
            return $path;
        }

        return trim($uploadDir, '/') . '/' . basename($path);
    }
}

if (!function_exists('mh_settings_defaults')) {
    function mh_settings_defaults(): array
    {
        return [
            'site_logo' => '',
            'favicon' => '',
            'footer_logo' => '',
            'site_name' => 'My Home Organization',
            'site_description' => 'My Home Organisation is an independent non-profit charitable trust and has no affiliation with any other organisation or company business using the name "My Home".',
            'email' => 'rozychristina165@gmail.com',
            'phone' => '+91 9676101012, +91 9392821012, +91 8688661012',
            'address' => 'My Home Organisation, Plot No. 15, Sai Bhavani Nagar, Ayyappa Temple Road opposite Sai Bhavani Nagar Electrical Substation, Boduppal, Medchal Malkajgiri, Hyderabad',
            'google_map_link' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.902524962234!2d78.57345637369001!3d17.41646490196972!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb9eb0b7ff9ca3%3A0xf7d6ae51742ace66!2sSai%20Bhavani%20Nagar%20Electrical%20Substation!5e0!3m2!1sen!2sin!4v1783417326056!5m2!1sen!2sin',
            'facebook' => '',
            'instagram' => '',
            'twitter' => '',
            'linkedin' => '',
            'youtube' => '',
            'pinterest' => '',
            'meta_title' => 'My Home Organization | Education, Food, Healthcare & Community Welfare',
            'meta_description' => 'My Home Organization is an independent non-profit charitable trust dedicated to supporting orphaned children, elderly people, homeless individuals, widows, education, food assistance, healthcare, and community welfare through compassion and service.',
            'meta_keywords' => 'My Home Organization, NGO Hyderabad, Charity Trust, Non Profit Organization, Elderly Care, Orphan Support, Food Distribution, Education Support',
            'analytics_code' => '',
        ];
    }
}

if (!function_exists('mh_site_settings')) {
    function mh_site_settings(): array
    {
        static $settings = null;

        if ($settings !== null) {
            return $settings;
        }

        $defaults = mh_settings_defaults();
        $row = mh_fetch_one("SELECT * FROM site_settings ORDER BY id ASC LIMIT 1") ?: [];
        $settings = array_merge($defaults, array_filter($row, static function ($value) {
            return $value !== null && $value !== '';
        }));

        return $settings;
    }
}

if (!function_exists('mh_setting')) {
    function mh_setting(string $key, string $default = ''): string
    {
        $settings = mh_site_settings();
        return (string) ($settings[$key] ?? $default);
    }
}

if (!function_exists('mh_settings_image')) {
    function mh_settings_image(string $key, string $fallback): string
    {
        $value = mh_setting($key);
        return $value !== '' ? mh_asset_url($value, 'uploads/settings') : $fallback;
    }
}

if (!function_exists('mh_phone_items')) {
    function mh_phone_items(?string $phones): array
    {
        $parts = preg_split('/[,;\r\n]+/', (string) $phones) ?: [];
        $items = [];

        foreach ($parts as $phone) {
            $phone = trim($phone);
            if ($phone === '') {
                continue;
            }

            $items[] = [
                'label' => $phone,
                'href' => preg_replace('/[^0-9+]/', '', $phone),
            ];
        }

        return $items;
    }
}

if (!function_exists('mh_social_links')) {
    function mh_social_links(): array
    {
        $settings = mh_site_settings();
        return array_filter([
            'facebook' => ['url' => $settings['facebook'] ?? '', 'icon' => 'icon-facebook-app-symbol', 'label' => 'Facebook'],
            'twitter' => ['url' => $settings['twitter'] ?? '', 'icon' => 'icon-twitter', 'label' => 'Twitter'],
            'instagram' => ['url' => $settings['instagram'] ?? '', 'icon' => 'icon-instagram', 'label' => 'Instagram'],
            'linkedin' => ['url' => $settings['linkedin'] ?? '', 'icon' => 'fab fa-linkedin-in', 'label' => 'LinkedIn'],
            'youtube' => ['url' => $settings['youtube'] ?? '', 'icon' => 'fab fa-youtube', 'label' => 'YouTube'],
            'pinterest' => ['url' => $settings['pinterest'] ?? '', 'icon' => 'icon-pinterest', 'label' => 'Pinterest'],
        ], static function ($item) {
            return trim((string) $item['url']) !== '';
        });
    }
}

if (!function_exists('mh_fetch_all')) {
    function mh_fetch_all(string $sql, array $params = []): array
    {
        global $pdo;

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('mh_fetch_one')) {
    function mh_fetch_one(string $sql, array $params = []): ?array
    {
        global $pdo;

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $row = $stmt->fetch();
            return $row ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('mh_count_rows')) {
    function mh_count_rows(string $table, string $where = '1=1'): int
    {
        global $pdo;

        try {
            return (int) $pdo->query("SELECT COUNT(*) FROM {$table} WHERE {$where}")->fetchColumn();
        } catch (Throwable $e) {
            return 0;
        }
    }
}

if (!function_exists('mh_page')) {
    function mh_page(): int
    {
        return max(1, (int) ($_GET['page'] ?? 1));
    }
}

if (!function_exists('mh_paginate')) {
    function mh_paginate(int $totalItems, int $perPage): array
    {
        $perPage = max(1, $perPage);
        $totalPages = $totalItems > 0 ? (int) ceil($totalItems / $perPage) : 0;
        $page = mh_page();

        if ($totalPages > 0) {
            $page = min($page, $totalPages);
        } else {
            $page = 1;
        }

        return [
            'page' => $page,
            'per_page' => $perPage,
            'offset' => ($page - 1) * $perPage,
            'total_items' => $totalItems,
            'total_pages' => $totalPages,
        ];
    }
}

if (!function_exists('mh_pagination_url')) {
    function mh_pagination_url(string $baseFile, int $page): string
    {
        return mh_esc($baseFile) . '?page=' . $page;
    }
}

if (!function_exists('mh_pagination_pages')) {
    function mh_pagination_pages(int $currentPage, int $totalPages): array
    {
        if ($totalPages <= 7) {
            return range(1, $totalPages);
        }

        $pages = [1];

        $start = max(2, $currentPage - 1);
        $end = min($totalPages - 1, $currentPage + 1);

        if ($start > 2) {
            $pages[] = 'ellipsis-start';
        }

        for ($i = $start; $i <= $end; $i++) {
            $pages[] = $i;
        }

        if ($end < $totalPages - 1) {
            $pages[] = 'ellipsis-end';
        }

        $pages[] = $totalPages;

        return $pages;
    }
}

if (!function_exists('mh_render_pagination')) {
    function mh_render_pagination(int $currentPage, int $totalPages, string $baseFile): void
    {
        if ($totalPages <= 1) {
            return;
        }

        $pages = mh_pagination_pages($currentPage, $totalPages);
        ?>
        <div class="row">
            <div class="col-12">
                <nav class="blog-list__pagination mh-list-pagination" aria-label="Page navigation">
                    <ul class="pg-pagination list-unstyled">
                        <li class="mh-page-nav <?php echo $currentPage <= 1 ? 'disabled' : ''; ?>">
                            <?php if ($currentPage > 1): ?>
                                <a href="<?php echo mh_pagination_url($baseFile, $currentPage - 1); ?>" aria-label="Previous page">
                                    <i class="fas fa-angle-left"></i>
                                </a>
                            <?php else: ?>
                                <span aria-hidden="true"><i class="fas fa-angle-left"></i></span>
                            <?php endif; ?>
                        </li>

                        <?php foreach ($pages as $page): ?>
                            <?php if (is_string($page)): ?>
                                <li class="mh-page-ellipsis"><span>&hellip;</span></li>
                            <?php elseif ((int) $page === $currentPage): ?>
                                <li class="active"><span><?php echo (int) $page; ?></span></li>
                            <?php else: ?>
                                <li>
                                    <a href="<?php echo mh_pagination_url($baseFile, (int) $page); ?>"><?php echo (int) $page; ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <li class="mh-page-nav <?php echo $currentPage >= $totalPages ? 'disabled' : ''; ?>">
                            <?php if ($currentPage < $totalPages): ?>
                                <a href="<?php echo mh_pagination_url($baseFile, $currentPage + 1); ?>" aria-label="Next page">
                                    <i class="fas fa-angle-right"></i>
                                </a>
                            <?php else: ?>
                                <span aria-hidden="true"><i class="fas fa-angle-right"></i></span>
                            <?php endif; ?>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <?php
    }
}
