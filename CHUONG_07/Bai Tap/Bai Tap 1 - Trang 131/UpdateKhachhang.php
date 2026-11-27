<?php
include 'Connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $makh = $_POST['makh'];
    $tenkh = $_POST['tenkh'];
    $diachi = $_POST['diachi'];
    $dienthoai = $_POST['dienthoai'];

    $sql = "UPDATE KHACHHANG 
            SET tenkh='$tenkh', diachi='$diachi', dienthoai='$dienthoai' 
            WHERE makh='$makh'";

    if (mysqli_query($conn, $sql)) 
    {
        if (mysqli_affected_rows($conn) > 0) 
        {
            echo "Cập nhật thông tin khách hàng thành công!";
        } 
        else 
        {
            echo "Không tìm thấy mã khách hàng '$makh' hoặc dữ liệu không thay đổi.";
        }
    } 
    else 
    {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>