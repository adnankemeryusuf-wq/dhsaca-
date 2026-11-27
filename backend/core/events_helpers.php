<?php
/** core/events_helpers.php */

function event_type_label(string $t): string {
    return [
        'GA'         => 'General Assembly',
        'urgent'     => 'Urgent Meeting',
        'reunion'    => 'Reunion',
        'fundraiser' => 'Fundraiser',
    ][$t] ?? ucfirst($t);
}
function event_type_class(string $t): string {
    return [
        'GA'         => 'badge-ga',
        'urgent'     => 'badge-urgent',
        'reunion'    => 'badge-reunion',
        'fundraiser' => 'badge-fundraiser',
    ][$t] ?? 'badge-ga';
}
function event_status_class(string $s): string {
    return [
        'draft'     => 'text-bg-secondary',
        'published' => 'text-bg-primary',
        'cancelled' => 'text-bg-danger',
        'completed' => 'text-bg-success',
    ][$s] ?? 'text-bg-secondary';
}
function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
    $text = preg_replace('~[^-\w]+~', '', $text);
    return trim(strtolower($text), '-') ?: 'event';
}
function unique_event_slug(string $title, ?int $ignoreId = null): string {
    $base = slugify($title);
    $slug = $base;
    $i = 1;
    while (true) {
        $sql = "SELECT id FROM events WHERE slug = ?";
        $p   = [$slug];
        if ($ignoreId) { $sql .= " AND id <> ?"; $p[] = $ignoreId; }
        if (!Database::value($sql, $p)) return $slug;
        $slug = $base . '-' . (++$i);
    }
}
/** Aggregate RSVP counts for an event */
function event_rsvp_counts(int $eventId): array {
    $rows = Database::all("SELECT response, COUNT(*) n FROM event_rsvp
                            WHERE event_id = ? GROUP BY response", [$eventId]);
    $out = ['yes'=>0,'no'=>0,'maybe'=>0,'total'=>0];
    foreach ($rows as $r) { $out[$r['response']] = (int)$r['n']; $out['total'] += (int)$r['n']; }
    return $out;
}
/** Attendance count */
function event_attendance_count(int $eventId): int {
    return (int) Database::value("SELECT COUNT(*) FROM attendance
                                   WHERE event_id = ? AND present = 1", [$eventId]);
}
/** Is this event visible to the given member? */
function event_visible_to(array $ev, ?array $member, string $role): bool {
    if ($ev['visibility'] === 'all') return true;
    if ($ev['visibility'] === 'batch' && $member && (int)$member['batch_year'] === (int)$ev['batch_year']) return true;
    if ($ev['visibility'] === 'role'  && $role === $ev['role_target']) return true;
    return false;
}