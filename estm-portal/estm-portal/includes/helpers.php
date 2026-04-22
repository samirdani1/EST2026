<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('is_post')) {
    function is_post(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        return is_string($path) && $path !== '' ? $path : '/';
    }
}

if (!function_exists('query_url')) {
    function query_url(array $changes = []): string
    {
        $params = $_GET;

        foreach ($changes as $key => $value) {
            if ($value === null || $value === '' || $value === 0 || $value === '0') {
                unset($params[$key]);
                continue;
            }

            $params[$key] = $value;
        }

        $query = http_build_query($params);
        $path = current_path();

        return $query !== '' ? $path . '?' . $query : $path;
    }
}

if (!function_exists('pagination_pages')) {
    function pagination_pages(int $currentPage, int $totalPages, int $radius = 2): array
    {
        if ($totalPages <= 1) {
            return [1];
        }

        $start = max(1, $currentPage - $radius);
        $end = min($totalPages, $currentPage + $radius);

        return range($start, $end);
    }
}

if (!function_exists('generate_filename')) {
    function generate_filename(string $originalName): string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        return bin2hex(random_bytes(16)) . ($extension ? '.' . $extension : '');
    }
}

if (!function_exists('allowed_document_extensions')) {
    function allowed_document_extensions(): array
    {
        return ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'zip'];
    }
}

if (!function_exists('allowed_document_mime_types')) {
    function allowed_document_mime_types(): array
    {
        return [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/x-zip-compressed',
        ];
    }
}

if (!function_exists('delete_physical_file')) {
    function delete_physical_file(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $cleanPath = str_replace(['../', '..\\'], '', $relativePath);
        $fullPath = dirname(__DIR__) . '/' . ltrim($cleanPath, '/');

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_input')) {
    function csrf_input(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_or_die')) {
    function verify_csrf_or_die(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            exit('Requête invalide (CSRF).');
        }
    }
}
