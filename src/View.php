<?php
declare(strict_types=1);

/** Рендерит шаблоны PHP или Twig, не смешивая SQL и HTML. */
final class View
{
    /**
     * Задаёт каталог проекта для поиска шаблонов.
     * @param string $root Корневая папка проекта.
     * @return void
     */
    public function __construct(private string $root) {}

    /**
     * Отображает указанный шаблон выбранным механизмом.
     * @param string $page Имя зарегистрированного шаблона.
     * @param array<string,mixed> $data Подготовленные данные страницы.
     * @param string $engine native или twig.
     * @return void
     */
    public function render(string $page, array $data, string $engine = 'native'): void
    {
        if (!in_array($page, ['home', 'list', 'edit', 'auth', 'account', 'denied'], true)) {
            throw new InvalidArgumentException('Неизвестная страница шаблона.');
        }
        $data['engine'] = $engine;
        $data['user'] = currentUser();
        $data['flash'] = flash_take();
        $data['csrf'] = csrf_token();
        $data['hasTwig'] = is_file($this->root . '/vendor/autoload.php');
        $path = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
        $query = $_GET;
        $data['nativeSwitch'] = $path . '?' . http_build_query(array_merge($query, ['view' => 'native']));
        $data['twigSwitch'] = $path . '?' . http_build_query(array_merge($query, ['view' => 'twig']));
        if ($engine === 'twig') {
            if (!$data['hasTwig']) {
                http_response_code(503);
                echo 'Twig пока не установлен. Выполните в папке проекта: composer install';
                return;
            }
            require_once $this->root . '/vendor/autoload.php';
            $loader = new Twig\Loader\FilesystemLoader($this->root . '/templates/twig');
            $twig = new Twig\Environment($loader, ['autoescape' => 'html', 'strict_variables' => true]);
            $twig->addFilter(new Twig\TwigFilter('currency', [self::class, 'currency']));
            echo $twig->render($page . '.twig', $data);
            return;
        }
        extract($data, EXTR_SKIP);
        $viewFile = $this->root . '/templates/native/' . $page . '.php';
        ob_start();
        require $viewFile;
        $content = (string)ob_get_clean();
        require $this->root . '/templates/native/layout.php';
    }

    /**
     * Форматирует стоимость для отображения в каталоге.
     * @param float|string|int $value Стоимость из базы данных.
     * @return string Стоимость с двумя дробными знаками и валютой.
     */
    public static function currency(float|string|int $value): string
    {
        return number_format((float)$value, 2, ',', ' ') . ' MDL';
    }
}
