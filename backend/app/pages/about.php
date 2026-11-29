<?php
/** app/pages/about.php */

$stats = [
    'members'   => (int) Database::value("SELECT COUNT(*) FROM members"),
    'batches'   => (int) Database::value("SELECT COUNT(DISTINCT batch_year) FROM secondary_education WHERE batch_year IS NOT NULL"),
    'countries' => (int) Database::value("SELECT COUNT(DISTINCT country) FROM contacts WHERE country <> ''"),
    'events'    => (int) Database::value("SELECT COUNT(*) FROM events WHERE status = 'completed'"),
];

View::render('pages/about', [
    'title' => 'About Us',
    'stats' => $stats,
]);