<?php
include 'Connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $makh = $_POST['makh'];

    $sql = "DELETE FROM KHACHHANG WHERE makh='$makh'";

    if (mysqli_query($conn, $sql)) 
    {
        if (mysqli_affected_rows($conn) > 0) 
        {
            echo "Đã xóa khách hàng có mã '$makh' thành công!";
        } 
        else 
        {
            echo "Không tìm thấy mã khách hàng '$makh'.";
        }
    } 
    else 
    {
        echo "Lỗi (có thể do ràng buộc khóa ngoại với bảng Hóa đơn): " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>