<?php
class Controller
{
    public function __construct(protected PDO $pdo)
    {
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__) . '/views/header.php';
        require dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/footer.php';
    }

    protected function error(int $status, string $message): void
    {
        http_response_code($status);
        $this->render('error', ['title' => 'Помилка', 'message' => $message]);
    }

    protected function checkCsrf(): bool
    {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            $this->error(403, 'Оновіть сторінку та повторіть дію.');
            return false;
        }
        return true;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url, true, 303);
    }
}
