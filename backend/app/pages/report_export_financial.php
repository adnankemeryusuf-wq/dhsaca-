<?php
require_role(['work_manager','accountant','board','super_admin']);
$year = (int)($_GET['year'] ?? date('Y'));
$rows = Database::all("
    SELECT p.created_at, m.membership_no, m.first_name, m.father_name,
           p.type, p.amount, p.currency, p.method, p.reference, p.receipt_no,
           p.status, p.paid_at, p.note
      FROM payments p JOIN members m ON m.id = p.member_id
     WHERE YEAR(p.created_at) = ?
     ORDER BY p.created_at DESC", [$year]);
csv_download("dhsaca-financial-$year.csv", $rows);