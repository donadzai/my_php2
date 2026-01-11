<?php
echo '<pre>';
// bài 2:
// tạo class cha PhuongTien, có các thuộc tính protected
// hangSanXuat, tenPhuongTien, namSanXuat, giaBan
// Có các phương thức:
// Set các giá trị cho thuộc tính
// Hiển thị các thông tin cơ bản

// Tạo class con XeMay kế thừa từ PhuongTien
// Thêm các thuộc tính riêng private: congSuat
// Tạo phương thức hiển thị toàn bộ thông tin của XeMay

// Tạo class con Oto kế thừa từ PhuongTien
// Thêm thuộc tính riêng private: soChoNgoi
// Tạo phương thức hiển thị toàn bộ thông tin của Oto


class Vihicle {
	// là đặc điểm hình thành nên đối tượng
	protected $brand;
	protected $name;
	protected $year;
	protected $price;
	
	public function __construct ($brand, $name, $year, $price) {
		$this->brand = $brand;
		$this->name = $name;
		$this->year = $year;
		$this->price = $price;
	}
	
	// phương thức: hành động, hành vi mà đối tượng có thể thực hiện
	public function getInfo() {
		echo "Tên thương hiệu " . $this->brand . PHP_EOL;
		echo "Tên xe " . $this->name . PHP_EOL;
		echo "Năm sản xuất " . $this->year . PHP_EOL;
		echo "Giá bán " . $this->price . PHP_EOL;
	}
}


class Motobike extends Vihicle {
	private $engine;
	
	public function __construct($brand, $name, $year, $price, $engine) {
		parent::__construct($brand, $name, $year, $price);
		$this->engine = $engine;
	}

	
	public function getInfo() {
		echo "Tên thương hiệu " . $this->brand . PHP_EOL;
		echo "Tên xe " . $this->name . PHP_EOL;
		echo "Năm sản xuất " . $this->year . PHP_EOL;
		echo "Giá bán " . $this->price . PHP_EOL;
		echo "Công suất " . $this->engine . PHP_EOL;
	}
}

class Car extends Vihicle {
	private $seatNumber;
	
	public function __construct($brand, $name, $year, $price, $seatNumber) {
		parent::__construct($brand, $name, $year, $price);
		$this->seatNumber = $seatNumber;
	}

	
	public function getInfo() {
		echo "Tên thương hiệu " . $this->brand . PHP_EOL;
		echo "Tên xe " . $this->name . PHP_EOL;
		echo "Năm sản xuất " . $this->year . PHP_EOL;
		echo "Giá bán " . $this->price . PHP_EOL;
		echo "Chỗ ngồi " . $this->seatNumber . PHP_EOL;
	}
}

$vihicle = new Vihicle('Hãng sản xuất', 'Tên phương tiện' , 2020 , 'Giá tiền');
$vihicle->getInfo();

echo "--------------------------------------------------------------------------------" . PHP_EOL;

$motobike = new Motobike('honda' , 'wave', 2020 , 20000000, 110);
$motobike->getInfo();

echo "--------------------------------------------------------------------------------" . PHP_EOL;

$car = new Car('bmw' , 'bmw i10', 2020 , 20000000, 2);
$car->getInfo();
?>