<?php
//трейт JsonExporter
trait JsonExporter {
    public function describe(): string {
        return json_encode(['type' => 'report', 'format' => 'json']);
    }
}

//трейт XmlExporter
trait XmlExporter {
    public function describe(): string {
        return '<report format="xml"><type>report</type></report>';
    }
}

//класс Report с разрешением конфликта
class Report {
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }
}

//демонстрация части А
echo "=== Часть А ===\n";
$report = new Report();
echo "Json (по умолчанию): " . $report->describe() . "\n";
echo "Xml (через alias): " . $report->describeAsXml() . "\n";

//трейт Loggable (из задания 3)
trait Loggable2 {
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

//трейт CrudOperations подключает Loggable2
trait CrudOperations {
    use Loggable2;

    public function create(string $name): void {
        $this->log('Создан: ' . $name);
    }

    public function read(): string {
        $this->log('Прочитано');
        return 'данные';
    }

    public function update(string $name): void {
        $this->log('Обновлён: ' . $name);
    }

    public function delete(): void {
        $this->log('Удалён');
    }
}

//класс Product использует CrudOperations
class Product {
    use CrudOperations;

    private string $name;

    public function __construct(string $name) {
        $this->name = $name;
        $this->create($name);
    }

    public function getName(): string {
        return $this->name;
    }
}

//демонстрация части Б
echo "\n=== Часть Б ===\n";
$product = new Product('Телефон');
echo "Товар: " . $product->getName() . "\n";
$product->read();
$product->update('Смартфон');
$product->delete();
echo "Все логи:\n";
$product->printLogs();