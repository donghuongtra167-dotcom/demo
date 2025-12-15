<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách sinh viên</title>
<style>
   html, body {
        font-size: 16px;
        font-family: Arial, sans-serif;
        text-align: center;
        background-color: #f5f8fa;
        overflow-x: auto; /* Cho phép cuộn ngang nếu màn hình nhỏ */
    }

    h2 {
        color: red;
        font-size: 36px;
        margin-top: 30px;
        white-space: nowrap;
    }
    .table-container {
        width: 100%;
        overflow-x: auto; /* Khi thu nhỏ -> xuất hiện thanh cuộn */
    }
    table {
        margin: 30px auto;
        border-collapse: collapse;
        width: 80%;
        min-width: 700px; /* Không cho bảng nhỏ hơn mức này */
        table-layout: fixed; /* Giữ kích thước cột cố định */
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        border: 1px solid #ccc;
    }

    th {
        background-color: #007acc;
        color: white;
    }

    /* Màu xen kẽ giữa các dòng */
    tr:nth-child(even) {
        background-color: #e6f2ff;
    }
    tr:nth-child(odd) {
        background-color: white;
    }
     tr:hover {
        background-color: #bdc3c6ff; /* xanh sáng hơn khi hover */
        transition: 0.3s;}
</style>
</head>
<body>

    <?php
class Nguoi {
    public $hoTen;
    public $ngaySinh;
    public $gioiTinh;

    public function __construct($hoTen, $ngaySinh, $gioiTinh) {
        $this->hoTen = $hoTen;
        $this->ngaySinh = $ngaySinh;
        $this->gioiTinh = $gioiTinh;
    }

    public function hienThi() {
        return "<td>{$this->hoTen}</td><td>{$this->ngaySinh}</td><td>{$this->gioiTinh}</td>";
    }
}

class SinhVien extends Nguoi {
    public $maSV;
    public $nganh;

    public function __construct($maSV, $hoTen, $ngaySinh, $gioiTinh, $nganh) {
        parent::__construct($hoTen, $ngaySinh, $gioiTinh);
        $this->maSV = $maSV;
        $this->nganh = $nganh;
    }

    public function hienThi() {
        return "<tr><td>{$this->maSV}</td>" . parent::hienThi() . "<td>{$this->nganh}</td></tr>";
    }
}

// Tạo mảng 10 sinh viên
$dsSinhVien = [
    new SinhVien("SV01", "Nguyen Van A", "2003-01-15", "Nam", "CNTT"),
    new SinhVien("SV02", "Tran Thi B", "2003-03-22", "Nữ", "Kinh tế"),
    new SinhVien("SV03", "Le Van C", "2002-11-09", "Nam", "Kế toán"),
    new SinhVien("SV04", "Pham Thi D", "2003-07-05", "Nữ", "Luật"),
    new SinhVien("SV05", "Nguyen Van E", "2003-02-28", "Nam", "Du lịch"),
    new SinhVien("SV06", "Do Thi F", "2002-09-11", "Nữ", "Ngoại ngữ"),
    new SinhVien("SV07", "Tran Van G", "2003-10-19", "Nam", "CNTT"),
    new SinhVien("SV08", "Hoang Thi H", "2003-12-30", "Nữ", "Quản trị KD"),
    new SinhVien("SV09", "Vu Van I", "2003-04-03", "Nam", "Tài chính"),
    new SinhVien("SV10", "Pham Thi J", "2003-06-27", "Nữ", "Marketing")
];

// Hiển thị bảng sinh viên
echo "<h2>Danh sách sinh viên</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Mã SV</th><th>Họ tên</th><th>Ngày sinh</th><th>Giới tính</th><th>Ngành</th></tr>";

foreach ($dsSinhVien as $sv) {
    echo $sv->hienThi();
}

echo "</table>";
?>
</body>
</html>
