<?php
echo '<pre>';
// Tính kế thừa
// - Một class được kế thừa từ class cha của nó thì nó có thể sử dụng các thuộc tính và phương thức của class cha đó
// class con có thể thêm các thuộc tính và phương thức riêng của nó mà không ảnh hưởng tới class cha

class ConNguoi {
	// là đặc điểm hình thành nên đối tượng
	public $hoTen;
	public $namSinh;
	public $canNang;
	public $chieuCao;
	
	public function __construct ($hoTen, $namSinh, $canNang, $chieuCao) {
		$this->hoTen = $hoTen;
		$this->namSinh = $namSinh;
		$this->canNang = $canNang;
		$this->chieuCao = $chieuCao;
	}
	
	// phương thức: hành động, hành vi mà đối tượng có thể thực hiện
	public function bo() {
		echo "Con người bò bằng hai chân hai tay" . PHP_EOL;
	}
	
	public function khoc() {
		echo "Con người khóc huhu!!!!!!!!" . PHP_EOL;
	}
}


class NguoiVN extends ConNguoi {
	public $drama;
	
	public function __construct($hoTen, $namSinh, $canNang, $chieuCao, $drama) {
		parent::__construct($hoTen, $namSinh, $canNang, $chieuCao);
		$this->drama = $drama;
	}

	
	public function handsome() {
		echo "handsome vãi ò......." . PHP_EOL;
	}
	
	public function getInfo() {
		echo "Biến:" . $this-> drama . PHP_EOL;
	}
}

$nguoiVN1 = new NguoiVN('doan', 2026 , 63, 180, 'bốc đầu');

$nguoiVN1->bo();
$nguoiVN1->getInfo();

// PHạm vi truy cập trong class
// - public : Có thể sử dụng ở mọi nơi
// - protected : Có thể sử dụng ở trong class và class kế thừa
//- private: Chỉ có thể sử dụng trong class

class PhamViTruyCap {
	public $public = 'Đây là public';
	protected $protected = 'Đây là protected';
	private $private = 'Đây là private';
	
	public function getPrivate() {
		echo $this->private . PHP_EOL;
	}
}

$truyCap = new PhamViTruyCap();

echo $truyCap->public . PHP_EOL;
// không thể truy cập vì ngoài class
// echo $truyCap->protected . PHP_EOL;
// không thể truy cập vì ngoài class
// echo $truyCap->protected . PHP_EOL;

// 
echo $truyCap->getPrivate();

class TruyCap extends PhamViTruyCap {
	public function getInfo() {
		// Lỗi truy cập
		// echo $this->private;
		echo $this->protected;
	}
}

$truyCap2 = new TruyCap();
$truyCap2->getInfo();































?>