<?php
declare(strict_types=1);

use flight\Engine;

/**
 * Escape HTML output
 */
function e(string|int|float|bool|null $value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Set flash message
 */
function flash(string $type, string $message): void {
    $_SESSION['_flash'][$type] = $message;
}

/**
 * Get flash message
 */
function get_flash(string $type): ?string {
    if (isset($_SESSION['_flash'][$type])) {
        $message = $_SESSION['_flash'][$type];
        unset($_SESSION['_flash'][$type]);
        return $message;
    }
    return null;
}

/**
 * Get all flash messages
 */
function get_all_flash(): array {
    $flashes = $_SESSION['_flash'] ?? [];
    $_SESSION['_flash'] = [];
    return $flashes;
}

/**
 * Generate CSRF token
 */
function csrf_token(): string {
    if (!isset($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Generate CSRF hidden field
 */
function csrf_field(): string {
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verify CSRF token
 */
function verify_csrf_token(string $token): bool {
    return isset($_SESSION['_csrf_token']) && hash_equals($_SESSION['_csrf_token'], $token);
}

/**
 * Get old input value
 */
function old(string $key, $default = '') {
    return $_SESSION['_old'][$key] ?? $default;
}

/**
 * Set old input values
 */
function set_old_input(array $data): void {
    $_SESSION['_old'] = $data;
}

/**
 * Clear old input
 */
function clear_old_input(): void {
    unset($_SESSION['_old']);
}

/**
 * Redirect to URL
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Get current authenticated user ID
 */
function current_user_id(): ?int {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current authenticated user
 */
function current_user(): ?array {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;
    if ($user === null) {
        $pdo = Flight::get('db');
        $stmt = $pdo->prepare('SELECT id, name, email, role, is_active, created_at FROM user WHERE id = ? AND is_active = 1');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    }

    return $user ?: null;
}

function profile_photo_url(?array $user): ?string {
    if ($user === null || !isset($user['id'])) {
        return null;
    }

    foreach (['jpg', 'png', 'webp'] as $extension) {
        $relativePath = '/assets/images/profiles/user-' . (int) $user['id'] . '.' . $extension;
        $filePath = __DIR__ . '/../../public' . $relativePath;
        if (is_file($filePath)) {
            return $relativePath . '?v=' . (int) filemtime($filePath);
        }
    }

    return null;
}

/**
 * Check if user has role
 */
function has_role(string $role): bool {
    $user = current_user();
    return $user !== null && $user['role'] === $role;
}

/**
 * Check if user has any of the given roles
 */
function has_any_role(array $roles): bool {
    $user = current_user();
    return $user !== null && in_array($user['role'], $roles, true);
}

/**
 * Check permission based on action matrix
 */
function can(string $action, string $resource = null): bool {
    $user = current_user();
    if ($user === null) {
        return false;
    }
    
    $role = $user['role'];
    
    // Define permission matrix
    $permissions = [
        'visitor' => [
            'home' => true,
            'login' => true,
            'register' => true,
        ],
        'user' => [
            'home' => true,
            'login' => true,
            'register' => true,
            'logout' => true,
            'profile' => true,
            'clients.list' => true,
            'clients.create' => true,
            'clients.edit' => true,
            'clients.delete' => false,
            'vehicles.list' => true,
            'vehicles.view' => true,
            'vehicles.create' => false,
            'vehicles.edit' => false,
            'vehicles.delete' => false,
            'categories.list' => true,
            'categories.create' => false,
            'categories.edit' => false,
            'categories.delete' => false,
            'agencies.list' => true,
            'agencies.create' => false,
            'agencies.edit' => false,
            'agencies.delete' => false,
            'rentals.list' => true,
            'rentals.create' => true,
            'rentals.edit_own' => true,
            'rentals.edit_all' => false,
            'rentals.delete' => false,
            'dashboard' => false,
            'admin.users' => false,
            'audit' => false,
            'trash' => false,
        ],
        'manager' => [
            'home' => true,
            'login' => true,
            'register' => true,
            'logout' => true,
            'profile' => true,
            'clients.list' => true,
            'clients.create' => true,
            'clients.edit' => true,
            'clients.delete' => true,
            'vehicles.list' => true,
            'vehicles.view' => true,
            'vehicles.create' => true,
            'vehicles.edit' => true,
            'vehicles.delete' => true,
            'categories.list' => true,
            'categories.create' => true,
            'categories.edit' => true,
            'categories.delete' => true,
            'agencies.list' => true,
            'agencies.create' => true,
            'agencies.edit' => true,
            'agencies.delete' => true,
            'rentals.list' => true,
            'rentals.create' => true,
            'rentals.edit_own' => true,
            'rentals.edit_all' => true,
            'rentals.delete' => true,
            'dashboard' => true,
            'admin.users' => false,
            'audit' => false,
            'trash' => false,
        ],
        'admin' => [
            'home' => true,
            'login' => true,
            'register' => true,
            'logout' => true,
            'profile' => true,
            'clients.list' => true,
            'clients.create' => true,
            'clients.edit' => true,
            'clients.delete' => true,
            'vehicles.list' => true,
            'vehicles.view' => true,
            'vehicles.create' => true,
            'vehicles.edit' => true,
            'vehicles.delete' => true,
            'categories.list' => true,
            'categories.create' => true,
            'categories.edit' => true,
            'categories.delete' => true,
            'agencies.list' => true,
            'agencies.create' => true,
            'agencies.edit' => true,
            'agencies.delete' => true,
            'rentals.list' => true,
            'rentals.create' => true,
            'rentals.edit_own' => true,
            'rentals.edit_all' => true,
            'rentals.delete' => true,
            'dashboard' => true,
            'admin.users' => true,
            'audit' => true,
            'trash' => true,
        ],
    ];
    
    $permissionKey = $resource ? "{$action}.{$resource}" : $action;
    return $permissions[$role][$permissionKey] ?? false;
}

/**
 * Format date from YYYY-MM-DD to DD/MM/YYYY
 */
function format_date(?string $date): string {
    if ($date === null || $date === '') {
        return '';
    }
    $dateTime = DateTime::createFromFormat('Y-m-d', $date);
    return $dateTime ? $dateTime->format('d/m/Y') : $date;
}

/**
 * Format money (Ariary)
 */
function format_money(int $amount): string {
    return number_format($amount, 0, ',', ' ') . ' Ar';
}

/**
 * Log error to file
 */
function log_error(string $message, array $context = []): void {
    $logDir = __DIR__ . '/../storage/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/app.log';
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = $context ? ' ' . json_encode($context) : '';
    file_put_contents($logFile, "[$timestamp] $message$contextStr\n", FILE_APPEND);
}

/**
 * Generate unique form token (anti-double-submit)
 */
function form_token(): string {
    $token = bin2hex(random_bytes(32));
    $_SESSION['_form_tokens'][$token] = time();
    return $token;
}

/**
 * Verify and consume form token
 */
function verify_form_token(string $token): bool {
    if (!isset($_SESSION['_form_tokens'][$token])) {
        return false;
    }
    unset($_SESSION['_form_tokens'][$token]);
    return true;
}

/**
 * Clean expired form tokens (older than 1 hour)
 */
function clean_expired_form_tokens(): void {
    if (!isset($_SESSION['_form_tokens'])) {
        return;
    }
    $now = time();
    foreach ($_SESSION['_form_tokens'] as $token => $time) {
        if ($now - $time > 3600) {
            unset($_SESSION['_form_tokens'][$token]);
        }
    }
}

/**
 * Generate pagination HTML with modern circular button style
 */
function render_pagination(int $currentPage, int $totalPages, int $totalItems, string $baseUrl, array $params = []): string {
    if ($totalPages <= 1) {
        return '';
    }

    $html = '<div class="pagination">';

    // Left side: info + page links
    $html .= '<div class="pagination-left">';
    $html .= '<span class="pagination-info">Page ' . $currentPage . ' sur ' . $totalPages . ' - Total: ' . $totalItems . '</span>';
    $html .= '<div class="pagination-links">';

    // Previous button
    $prevDisabled = $currentPage <= 1 ? 'disabled' : '';
    $prevParams = array_merge($params, ['page' => $currentPage - 1]);
    $prevUrl = $baseUrl . '?' . http_build_query($prevParams);
    $html .= '<a href="' . e($prevUrl) . '" class="pagination-btn" ' . $prevDisabled . '>&lt;</a>';

    // Page numbers with ellipsis
    $delta = 2;
    $range = [];
    $rangeWithDots = [];
    $lastPage = $totalPages;

    for ($i = 1; $i <= $lastPage; $i++) {
        if ($i === 1 || $i === $lastPage || ($i >= $currentPage - $delta && $i <= $currentPage + $delta)) {
            $range[] = $i;
        }
    }

    $l = null;
    foreach ($range as $i) {
        if ($l !== null) {
            if ($i - $l > 1) {
                $rangeWithDots[] = '...';
            }
        }
        $rangeWithDots[] = $i;
        $l = $i;
    }

    foreach ($rangeWithDots as $page) {
        if ($page === '...') {
            $html .= '<span class="pagination-ellipsis">...</span>';
        } else {
            $pageParams = array_merge($params, ['page' => $page]);
            $pageUrl = $baseUrl . '?' . http_build_query($pageParams);
            $activeClass = $page === $currentPage ? 'active' : '';
            $html .= '<a href="' . e($pageUrl) . '" class="pagination-page ' . $activeClass . '">' . $page . '</a>';
        }
    }

    // Next button
    $nextDisabled = $currentPage >= $totalPages ? 'disabled' : '';
    $nextParams = array_merge($params, ['page' => $currentPage + 1]);
    $nextUrl = $baseUrl . '?' . http_build_query($nextParams);
    $html .= '<a href="' . e($nextUrl) . '" class="pagination-btn" ' . $nextDisabled . '>&gt;</a>';

    $html .= '</div>';
    $html .= '</div>';

    // Right side: Go to page
    $html .= '<div class="pagination-right">';
    $html .= '<div class="pagination-go">';
    $html .= '<label for="goto-page">Aller à la page:</label>';
    $html .= '<select id="goto-page" onchange="window.location.href=\'' . $baseUrl . '?page=\' + this.value + \'&' . http_build_query($params) . '\'">';
    for ($i = 1; $i <= $totalPages; $i++) {
        $selected = $i === $currentPage ? ' selected' : '';
        $html .= '<option value="' . $i . '"' . $selected . '>' . $i . '</option>';
    }
    $html .= '</select>';
    $html .= '</div>';
    $html .= '</div>';

    $html .= '</div>';

    return $html;
}
