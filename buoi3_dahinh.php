<?php

//Tính đa hình trong OOP (interface)

// - Không phải là một class
// - interface là một khuôn mẫu để tạo ra bộ khung cho các class
// - Giống như một bản hợp đồng, bắt buộc các class 
// sử dụng phải có đầy đủ các phương thức trong interface đó

interface DiChuyen
{
    // Một số đặc điểm của interface
    //1. Không khai báo thuộc tính
    // public $hoten; // Báo lỗi

    // 2. Chỉ được khai báo phương thức
    // Không triển khai nội dung của phương thức
    public function diBo();
    public function chayBo();

    // 3. Phạm vi truy cập chỉ được sử dụng public
}

// 4. Không được khởi tạo đối tượng từ interface

class NguoiLon implements DiChuyen
{
    public function diBo()
    {
        echo "Người lớn đi bộ bằng 2 chân";
    }
    public function chayBo()
    {
        echo "Người lớn chạy bộ bằng 2 chân";
    }

    //5. Trong class vẫn có thể khai báo các thuộc tính
    // và phương thức riêng của class đó.
}

$conNguoi = new NguoiLon();
$conNguoi->chayBo();
$conNguoi->diBo();

// 6. Một class có thể implements nhiều interface

interface Dichuyen2
{
    public function bay();
}

class ConCho implements DiChuyen, Dichuyen2
{
    public function chayBo()
    {
        echo 'Con chó đang chạy';
    }

    public function diBo()
    {
        echo 'Con chó đang đi';
    }

    public function bay()
    {
        echo 'Con chó đang bay';
    }
}

//7. Các interface có thể kế thừa lẫn nhau

interface Dichuyen3 extends DiChuyen, Dichuyen2
{
    public function dichuyen3();
}

class ConMeo implements Dichuyen3
{
    public function chayBo()
    {
        echo 'Con chó đang chạy';
    }

    public function diBo()
    {
        echo 'Con chó đang đi';
    }

    public function bay()
    {
        echo 'Con chó đang bay';
    }

    public function dichuyen3()
    {
        echo 'Con chó đang di chuyển 3';
    }
}