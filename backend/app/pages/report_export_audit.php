<?php
require_role(['board','super_admin']);
$rows = Database::all("
    SELECT al.created_at, u.email, al.action, al.entity, al.entity_id, al.ip_address
      FROM audit_logs al LEFT JOIN users u ON u.id = al.user_id
     ORDER BY al.created_at DESC LIMIT 5000");
csv_download('dhsaca-audit-' . date('Y-m-d') . '.csv', $rows);