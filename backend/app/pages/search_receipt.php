<?php
/** app/pages/search_receipt.php */

$q = trim($_GET['q'] ?? '');
$results = [];

if ($q !== '') {
    // Search by Receipt No, Phone, Membership No, or Member Name
    $results = Database::all("
        SELECT p.*, m.first_name, m.father_name, m.membership_no, u.phone
        FROM payments p
        JOIN members m ON m.id = p.member_id
        JOIN users u ON u.id = m.user_id
        WHERE p.receipt_no = ? 
           OR u.phone LIKE ? 
           OR m.membership_no = ?
           OR CONCAT(m.first_name, ' ', m.father_name) LIKE ?
        ORDER BY p.created_at DESC
        LIMIT 50
    ", [$q, "%$q%", $q, "%$q%"]);
}

View::render('pages/search_receipt', [
    'title' => 'Search Receipts',
    'q' => $q,
    'results' => $results
]);