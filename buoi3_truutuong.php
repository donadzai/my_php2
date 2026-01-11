<?php
// Tính trừu tượng trong oop (abstract)
// Những gì ta không cụ thể hóa được thì gọi là trừu tượng

// Khai báo class trừu tượng

abstract class DongVat
{
    //Một số đặc điểm của trừu tượng
    //1. Một class được gọi là abstract class
    // thì phải chứa abstract function

    abstract public function diChuyen();
    // 2. abstract function chỉ được khai báo, không được triển khai nội dung

    // 3. Trong abstract class vẫn có thể khai báo thuộc tính và phương thức như bình thường

    public $name;

    public function an()
    {
        echo "Động vật phải ăn để sống";
    }

    // 4. chỉ có abstract function, KHÔNG có thuộc tính trừu tượng
    // abstract public $year; //Lỗi


    // 5. Phạm vi truy cập chỉ được sử dụng public và protected
}

//6. abstract class sinh ra để được thừa kế nên không được khởi tạo đối tượng từ abstract class

class NguoiYeuCu extends DongVat
{
    public $gioiTinh;

    public function __construct($gioiTinh)
    {
        $this->gioiTinh = $gioiTinh;
    }
    //7. Class kế thừa lại abstract class thì phải định nghĩa 
    // và triển khai tất cả các abstract function có trong abstract class đó

    public function diChuyen()
    {
        echo "Người yêu cũ di chuyển bằng 2 chân";
    }

    public function camSung()
    {
        echo "Người yêu cũ cắm tôi";
    }
}

$nyc = new NguoiYeuCu('female');

echo $nyc->gioiTinh;