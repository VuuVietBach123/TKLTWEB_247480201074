<?php
include 'Connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $mahd = $_POST['mahd'];
    $makh = $_POST['makh'];
    $mahang = $_POST['mahang'];
    $soluong = $_POST['soluong'];
    $ngaylap = $_POST['ngaylap'];

    $sql = "INSERT INTO HOADON (mahd, makh, mahang, soluong, ngaylap) 
            VALUES ('$mahd', '$makh', '$mahang', '$soluong', '$ngaylap')";

    if (mysqli_query($conn, $sql)) 
    {
        echo "Thêm hóa đơn thành công! <a href='InsertHoadon.html'>Quay lại</a>";
    } 
    else 
    {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>