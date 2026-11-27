<?php
$ketqua_xuat = "";
$tong_chan = 0;
$tong_le = 0;
$max = "";
$min = "";
$mang_dao = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_string = trim($_POST['mang']);
    if ($input_string !== "") {
        // Chuyển chuỗi nhập vào (phân tách bằng dấu phẩy) thành mảng
        $arr = explode(",", $input_string);
        $arr = array_map('trim', $arr); // Loại bỏ khoảng trắng thừa

        // Kiểm tra xem tất cả phần tử có phải là số nguyên không
        $is_valid = true;
        foreach ($arr as $val) {
            if (!is_numeric($val)) {
                $is_valid = false;
                break;
            }
        }

        if ($is_valid && count($arr) > 0) {
            // a. Xuất mảng lên trang Web
            $ketqua_xuat = implode(", ", $arr);

            // c. Đếm tổng số chẵn & d. Tính tổng các số lẻ
            foreach ($arr as $val) {
                if ($val % 2 == 0) {
                    $tong_chan++;
                } else {
                    $tong_le += $val;
                }
            }

            // e. Xuất giá trị lớn nhất, nhỏ nhất
            $max = max($arr);
            $min = min($arr);

            // f. Xuất đảo ngược các giá trị trong mảng
            $mang_dao = array_reverse($arr);
        } else {
            $ketqua_xuat = "Vui lòng nhập các số hợp lệ, cách nhau bằng dấu phẩy!";
        }
    }
}
?>