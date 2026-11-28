<?php
//интерфейс Loggable
interface Loggable {
    public function log(string $message): void;
    public function getLogs(): array;
}

//интерфейс Storable
interface Storable {
    public function save(): bool;
    public function load(int $id): mixed;
}

//класс Article реализует оба интерфейса
class Article implements Loggable, Storable {
    private string $title;
    private string $text;
    private array $logs = [];

    public function __construct(string $title, string $text) {
        $this->title = $title;
        $this->text = $text;
    }

    public function log(string $message): void {
        $this->logs[] = $message;
    }

    public function getLogs(): array {
        return $this->logs;
    }

    public function save(): bool {
        $this->log('Статья сохранена');
        return true;
    }

    public function load(int $id): mixed {
        return "Заглушка: статья #$id загружена";
    }

    public function getTitle(): string {
        return $this->title;
    }
}

//функция process принимает любой объект Storable
function process(Storable $item): void {
    $item->save();
}

//демонстрация работы
$article = new Article('Первая статья', 'Текст первой статьи');

$article->log('Статья создана');
$article->log('Добавлен текст');

echo "Логи:\n";
foreach ($article->getLogs() as $log) {
    echo "- $log\n";
}

echo "\nСохранение: ";
var_dump($article->save());

echo "Загрузка: " . $article->load(1) . "\n";

echo "\nВызов функции process:\n";
process($article);
foreach ($article->getLogs() as $log) {
    echo "- $log\n";
}