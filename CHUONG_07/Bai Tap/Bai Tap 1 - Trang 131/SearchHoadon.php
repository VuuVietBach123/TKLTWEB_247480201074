<?php
include 'Connection.php';

if (isset($_GET['keyword'])) 
{
    $keyword = $_GET['keyword'];

    // Kết nối bảng HOADON, KHACHHANG và HANGHOA để hiển thị thông tin đầy đủ
    $sql = "SELECT HOADON.mahd, KHACHHANG.makh, KHACHHANG.tenkh, HANGHOA.tenhang, HOADON.soluong, HOADON.ngaylap 
            FROM HOADON 
            INNER JOIN KHACHHANG ON HOADON.makh = KHACHHANG.makh 
            INNER JOIN HANGHOA ON HOADON.mahang = HANGHOA.mahang
            WHERE KHACHHANG.makh LIKE '%$keyword%' OR KHACHHANG.tenkh LIKE '%$keyword%'";

    $result = mysqli_query($conn, $sql);

    echo "<h3>KẾT QUẢ TÌM KIẾM</h3>";
    if (mysqli_num_rows($result) > 0)
    {
        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <tr>
                    <th>Mã HĐ</th>
                    <th>Mã KH</th>
                    <th>Tên Khách Hàng</th>
                    <th>Tên Hàng Đã Mua</th>
                    <th>Số Lượng</th>
                    <th>Ngày Lập</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) 
        {
            echo "<tr>
                    <td>{$row['mahd']}</td>
                    <td>{$row['makh']}</td>
                    <td>{$row['tenkh']}</td>
                    <td>{$row['tenhang']}</td>
                    <td>{$row['soluong']}</td>
                    <td>{$row['ngaylap']}</td>
                  </tr>";
        }
        echo "</table>";
    } 
    else 
    {
        echo "Không tìm thấy lịch sử mua hàng của khách hàng này.";
    }
}
mysqli_close($conn);
?>