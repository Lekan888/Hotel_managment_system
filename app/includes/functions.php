<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function nextId(PDO $pdo, string $table, string $column): int {
    // The current project uses manually allocated IDs for these tables.
    $allowed = ['bookings','payments','check_ins','check_outs'];
    if (!in_array($table, $allowed, true)) throw new RuntimeException('Invalid table');
    $stmt = $pdo->query("SELECT COALESCE(MAX(`{$column}`), 0) + 1 FROM `{$table}`");
    return (int)$stmt->fetchColumn();
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
function statusClass($status): string {
    $s = strtolower(str_replace([' ', '-'], '', (string)$status));
    return match ($s) {
        'available', 'completed', 'checkedin' => 'status-good',
        'occupied', 'reserved', 'confirmed', 'pending' => 'status-warn',
        'cancelled', 'failed' => 'status-bad',
        default => 'status-neutral'
    };
}
