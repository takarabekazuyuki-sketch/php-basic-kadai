<?php
// --- Step2. クラスを作成する ---

// Foodクラスの定義
class Food {
    private $name;
    private $price;

    // コンストラクタ
    public function __construct(string $name, int $price) {
        $this->name = $name;
        $this->price = $price;
    }

    // priceを出力するメソッド
    public function show_price() {
        echo $this->price . '<br>';
    }
}

// Animalクラスの定義
class Animal {
    private $name;
    private $height;
    private $weight;

    // コンストラクタ
    public function __construct(string $name, int $height, int $weight) {
        $this->name = $name;
        $this->height = $height;
        $this->weight = $weight;
    }

    // heightを出力するメソッド
    public function show_height() {
        echo $this->height . '<br>';
    }
}

// --- Step3. インスタンスを作成し、出力する ---

// インスタンスの作成
$food = new Food('potato', 250);
$animal = new Animal('dog', 60, 5000);

// インスタンスの出力
print_r($food);
echo '<br>';
print_r($animal);
echo '<br>';

// --- Step4. メソッドへアクセスする ---

// メソッドを実行
$food->show_price();
$animal->show_height();
?>