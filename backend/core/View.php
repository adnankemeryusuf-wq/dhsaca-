<?php
final class View {
    public static function render(string $view, array $data = [], string $layout = 'layouts/app'): void {
        extract($data, EXTR_SKIP);
        $viewFile   = ROOT_PATH . '/app/views/' . $view . '.php';
        $layoutFile = ROOT_PATH . '/app/views/' . $layout . '.php';
        if (!file_exists($viewFile)) { http_response_code(500); exit("View missing: $view"); }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }
}