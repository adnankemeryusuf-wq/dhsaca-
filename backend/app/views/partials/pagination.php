<?php
/** @var int $page  @var int $pages  @var array $query  @var string $base */
function render_pagination(int $page, int $pages, string $base = '', array $query = []): void {
    if ($pages <= 1) return;
    $base = $base ?: strtok($_SERVER['REQUEST_URI'], '?');
    $link = fn(int $p) => $base . '?' . http_build_query(array_merge($query, ['page' => $p]));

    $start = max(1, $page - 2);
    $end   = min($pages, $page + 2);

    echo '<nav aria-label="pagination"><ul class="pagination justify-content-center mt-4">';

    echo $page > 1
        ? '<li class="page-item"><a class="page-link" href="'.e($link($page-1)).'">«</a></li>'
        : '<li class="page-item disabled"><span class="page-link">«</span></li>';

    if ($start > 1) {
        echo '<li class="page-item"><a class="page-link" href="'.e($link(1)).'">1</a></li>';
        if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
    }

    for ($i = $start; $i <= $end; $i++) {
        echo $i === $page
            ? '<li class="page-item active"><span class="page-link">'.$i.'</span></li>'
            : '<li class="page-item"><a class="page-link" href="'.e($link($i)).'">'.$i.'</a></li>';
    }

    if ($end < $pages) {
        if ($end < $pages - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
        echo '<li class="page-item"><a class="page-link" href="'.e($link($pages)).'">'.$pages.'</a></li>';
    }

    echo $page < $pages
        ? '<li class="page-item"><a class="page-link" href="'.e($link($page+1)).'">»</a></li>'
        : '<li class="page-item disabled"><span class="page-link">»</span></li>';

    echo '</ul></nav>';
}