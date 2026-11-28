<?php
//интерфейс Shape
interface Shape {
    public function area(): float;
    public function perimeter(): float;
}

//класс прямоугольник
class Rectangle implements Shape {
    private float $a;
    private float $b;

    public function __construct(float $a, float $b) {
        $this->a = $a;
        $this->b = $b;
    }

    public function area(): float {
        return $this->a * $this->b;
    }

    public function perimeter(): float {
        return 2 * ($this->a + $this->b);
    }
}

//класс круг
class Circle implements Shape {
    private float $radius;

    public function __construct(float $radius) {
        $this->radius = $radius;
    }

    public function area(): float {
        return M_PI * $this->radius ** 2;
    }

    public function perimeter(): float {
        return 2 * M_PI * $this->radius;
    }
}

//создаём массив из фигур разных типов
$shapes = [
    new Rectangle(5, 3),
    new Circle(4),
    new Rectangle(10, 2),
    new Circle(7)
];

//выводим площадь и периметр каждой фигуры
foreach ($shapes as $shape) {
    $name = get_class($shape);
    echo "$name: площадь = " . round($shape->area(), 2)
       . ", периметр = " . round($shape->perimeter(), 2) . "\n";
}