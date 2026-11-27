<?php
function timMax($arr) { return max($arr); }
function timMin($arr) { return min($arr); }

function laSoChinhPhuong($n) {
    $sqrt = sqrt($n);
    return ($sqrt * $sqrt == $n);
}

function timSoChinhPhuong($arr) {
    $ketqua = [];
    foreach ($arr as $val) {
        if ($val >= 0 && laSoChinhPhuong($val)) {
            $ketqua[] = $val;
        }
    }
    return $ketqua;
}

function laySoChan($arr) {
    return array_filter($arr, function($v) { return $v % 2 == 0; });
}

function laySoLe($arr) {
    return array_filter($arr, function($v) { return $v % 2 != 0; });
}

$ketqua = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $chuoi = trim($_POST['mang']);
    $hanhdong = $_POST['hanhdong'];
    
    if ($chuoi !== "") {
        $arr = array_map('intval', explode(",", $chuoi));
        
        switch ($hanhdong) {
            case 'max': $ketqua = "Số lớn nhất: " . timMax($arr); break;
            case 'min': $ketqua = "Số nhỏ nhất: " . timMin($arr); break;
            case 'chinhphuong': 
                $cp = timSoChinhPhuong($arr);
                $ketqua = "Các số chính phương: " . (empty($cp) ? "Không có" : implode(", ", $cp));
                break;
            case 'chan': 
                $chan = laySoChan($arr);
                $ketqua = "Các số chẵn: " . (empty($chan) ? "Không có" : implode(", ", $chan));
                break;
            case 'le': 
                $le = laySoLe($arr);
                $ketqua = "Các số lẻ: " . (empty($le) ? "Không có" : implode(", ", $le));
                break;
            case 'sapxep':
                sort($arr);
                $ketqua = "Mảng tăng dần: " . implode(", ", $arr);
                break;
        }
    }
}
?>