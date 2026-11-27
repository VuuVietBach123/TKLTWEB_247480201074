<?php
$ketqua = "";
$matrix_html = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Giả lập ma trận mẫu 4x5 giống đề bài
    $matrix = [
        [1.1, 2.3, 3.1, 4.0, 5.0],
        [6.2, 7.7, 8.8, 9.5, 1.2],
        [4.6, 1.9, 3.6, 8.9, 1.5],
        [1.6, 1.7, 1.8, 1.9, 2.0]
    ];
    
    $action = $_POST['action'];
    
    // Các hàm xử lý ma trận
    function maxMatrix($m) {
        $max = $m[0][0];
        foreach($m as $row) foreach($row as $val) if($val > $max) $max = $val;
        return $max;
    }
    function minMatrix($m) {
        $min = $m[0][0];
        foreach($m as $row) foreach($row as $val) if($val < $min) $min = $val;
        return $min;
    }
    function sumMatrix($m) {
        $sum = 0;
        foreach($m as $row) foreach($row as $val) $sum += $val;
        return $sum;
    }

    switch($action) {
        case 'max': $ketqua = "Số lớn nhất trong ma trận: " . maxMatrix($matrix); break;
        case 'min': $ketqua = "Số nhỏ nhất trong ma trận: " . minMatrix($matrix); break;
        case 'sum': $ketqua = "Tổng các số trong ma trận: " . sumMatrix($matrix); break;
    }

    // d. In ma trận dạng bảng toán học
    $matrix_html = "<table>";
    foreach($matrix as $row) {
        $matrix_html .= "<tr>";
        foreach($row as $val) {
            $matrix_html .= "<td>$val</td>";
        }
        $matrix_html .= "</tr>";
    }
    $matrix_html .= "</table>";
}
?>