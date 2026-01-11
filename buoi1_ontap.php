<?php
echo '<pre>';
// - Các kiểu dữ liệu
// - Mảng trong PHP (mảng tuần tự, mảng liên hợp, mảng đa chiều - dữ liệu trong csdl)
// - Vòng lặp (for, foreach)
// - Câu điều kiện
// - Làm việc với form (get, post)
// - làm việc với session và cookie
// - lập trình hướng đối tượng (oop) - tính đóng gói, tính kế thừa là tối ưu nhất cho php
// Có 4 tính chất:
// + Đóng gói (class)
// + Kế thừa (extend)
// + Tính trừu tượng (abtract)
// + Đa hình (interface)
// 
// Tính đóng gói
// - Tính đóng gói thể hiện qua CLASS
// - Đóng gói sử dụng để đóng gói lại các thuộc tính và phương thức
// 
// 
// +

class TenClass
{
    // khai báo các thuộc tính (là các biến trong class)
    public $tenBien; //public, protected, private

    //khai báo phương thức (là các hàm trong class)
    public function tenHam()
    {
        // Nội dung của hàm
    }
}


// Khởi tạo đối tượng
$tenDoiTuong = new TenClass();


//Khai báo 1 class Sinh Vien có các thuộc tính : họ tên, mã sinh viên, địa chỉ, năm sinh
// tạo phương set giá trị cho các thuộc tính trên
// tạo phương thức tính tuổi để tính tuổi của sinh viên
// tạo phương thức hiện thị toàn bộ dữ liệu sinh viên
// khởi tạo 3 đối tượng sinh viên


class Student
{
    public $name;
    public $studentCode;
    public $address;
    public $birth;

    function __construct($name, $studentCode, $address, $birth)
    {
        $this->name = $name;
        $this->studentCode = $studentCode;
        $this->address = $address;
        $this->birth = $birth;
    }

    function getAge()
    {
        return 2026 - $this->birth;
    }

    function getInfo()
    {
        $name = $this->name;
        $studentCode = $this->studentCode;
        $address = $this->address;
        $birth = $this->birth;
        echo "Tên sinh viên $name" . PHP_EOL;
        echo "Tên sinh viên $studentCode" . PHP_EOL;
        echo "Tên sinh viên $address" . PHP_EOL;
        echo "Tên sinh viên $birth" . PHP_EOL;
    }
}

$student1 = new Student('doan', 'ph62724', 'hn', 2010);

$student1->getInfo();
$age = $student1->getAge();
echo $age . PHP_EOL;

$student2 = new Student('doan2', 'ph62724', 'hn2', 2010);

$student2->getInfo();

$student3 = new Student('doan3', 'ph62724', 'hn3', 2010);

$student3->getInfo();

// echo "Tên sinh viên" . " " . $this->name . PHP_EOL;
//     echo "Tên sinh viên" . " " . $this->studentCode . PHP_EOL;
//     echo "Tên sinh viên" . " " . $this->address . PHP_EOL;
//     echo "Tên sinh viên" . " " . $this->birth . PHP_EOL;