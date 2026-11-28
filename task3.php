<?php
//трейт Loggable
trait Loggable {
    private array $logs = [];

    public function log(string $message): void {
        $this->logs[] = date('Y-m-d H:i:s') . ' — ' . $message;
    }

    public function printLogs(): void {
        foreach ($this->logs as $log) {
            echo $log . "\n";
        }
    }
}

//трейт Timestampable
trait Timestampable {
    private ?string $createdAt = null;

    public function setCreatedAt(): void {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }
}

//класс Order использует оба трейта
class Order {
    use Loggable, Timestampable;

    private string $item;

    public function __construct(string $item) {
        $this->item = $item;
        $this->setCreatedAt();
        $this->log('Создан заказ: ' . $item);
    }

    public function getItem(): string {
        return $this->item;
    }
}

//класс User использует только Loggable
class User {
    use Loggable;

    private string $name;

    public function __construct(string $name) {
        $this->name = $name;
        $this->log('Пользователь зарегистрирован: ' . $name);
    }

    public function getName(): string {
        return $this->name;
    }
}

//демонстрация работы Order
echo "=== Заказ ===\n";
$order = new Order('Ноутбук');
echo "Товар: " . $order->getItem() . "\n";
echo "Создан: " . $order->getCreatedAt() . "\n";
$order->log('Заказ оплачен');
$order->printLogs();

//демонстрация работы User
echo "\n=== Пользователь ===\n";
$user = new User('Иван');
echo "Имя: " . $user->getName() . "\n";
$user->log('Вход в систему');
$user->printLogs();