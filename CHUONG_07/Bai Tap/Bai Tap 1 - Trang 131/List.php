<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh Sách Dữ Liệu</title>
    <style>
        .container { width: 550px; border: 2px solid #000; padding: 15px; background: #e6e6e6; font-family: Arial, sans-serif; }
        h3 { text-align: center; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #ccc; }
    </style>
</head>
<body>
<div class="container">
<?php
include 'Connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['bang'])) 
{
    $bang = $_POST['bang'];

    if ($bang == "HANGHOA") 
    {
        echo "<h3>DANH SÁCH HÀNG HÓA</h3>";
        $sql = "SELECT * FROM HANGHOA";
        $result = mysqli_query($conn, $sql);
        $tong = mysqli_num_rows($result);

        echo "<table>
                <tr>
                    <th>Mã hàng</th>
                    <th>Tên hàng</th>
                    <th>mansx</th>
                    <th>namsx</th>
                    <th>gia</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo "<tr>
                    <td>{$row['mahang']}</td>
                    <td>{$row['tenhang']}</td>
                    <td>{$row['mansx']}</td>
                    <td>{$row['namsx']}</td>
                    <td>{$row['gia']}</td>
                  </tr>";
        }
        echo "</table>";

        // Phần thống kê giống Hình 7.4
        echo "<p>Danh sách gồm có <b>$tong</b> mặt hàng, trong đó:</p>";
        $sql_tk = "SELECT NHASANXUAT.tennsx, COUNT(HANGHOA.mahang) AS sl 
                   FROM HANGHOA 
                   INNER JOIN NHASANXUAT ON HANGHOA.mansx = NHASANXUAT.mansx 
                   GROUP BY NHASANXUAT.tennsx";
        $res_tk = mysqli_query($conn, $sql_tk);
        while ($row_tk = mysqli_fetch_assoc($res_tk)) 
        {
            echo "Nhà sản xuất <b>{$row_tk['tennsx']}</b> có: <b>{$row_tk['sl']}</b><br>";
        }

    }
    else if ($bang == "KHACHHANG") 
    {
        echo "<h3>DANH SÁCH KHÁCH HÀNG</h3>";
        $sql = "SELECT * FROM KHACHHANG";
        $result = mysqli_query($conn, $sql);
        $tong = mysqli_num_rows($result);

        echo "<table>
                <tr><th>Mã KH</th><th>Tên KH</th><th>Địa chỉ</th><th>Điện thoại</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo "<tr>
                    <td>{$row['makh']}</td>
                    <td>{$row['tenkh']}</td>
                    <td>{$row['diachi']}</td>
                    <td>{$row['dienthoai']}</td>
                  </tr>";
        }
        echo "</table>";
        echo "<p>Danh sách gồm có <b>$tong</b> khách hàng.</p>";

    } 
    else if ($bang == "NHASANXUAT") 
    {
        echo "<h3>DANH SÁCH NHÀ SẢN XUẤT</h3>";
        $sql = "SELECT * FROM NHASANXUAT";
        $result = mysqli_query($conn, $sql);
        $tong = mysqli_num_rows($result);

        echo "<table>
                <tr><th>Mã NSX</th><th>Tên Nhà Sản Xuất</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>{$row['mansx']}</td><td>{$row['tennsx']}</td></tr>";
        }
        echo "</table>";
        echo "<p>Danh sách gồm có <b>$tong</b> nhà sản xuất.</p>";

    } 
    else if ($bang == "HOADON") 
    {
        echo "<h3>DANH SÁCH HÓA ĐƠN</h3>";
        $sql = "SELECT * FROM HOADON";
        $result = mysqli_query($conn, $sql);
        $tong = mysqli_num_rows($result);

        echo "<table>
                <tr><th>Mã HĐ</th><th>Mã KH</th><th>Mã Hàng</th><th>Số Lượng</th><th>Ngày Lập</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo "<tr>
                    <td>{$row['mahd']}</td>
                    <td>{$row['makh']}</td>
                    <td>{$row['mahang']}</td>
                    <td>{$row['soluong']}</td>
                    <td>{$row['ngaylap']}</td>
                  </tr>";
        }
        echo "</table>";
        echo "<p>Danh sách gồm có <b>$tong</b> hóa đơn.</p>";
    }
}
mysqli_close($conn);
?>
</div>
</body>
</html>