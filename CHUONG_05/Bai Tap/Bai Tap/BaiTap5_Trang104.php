<?php
// Hàm tìm USCLN theo thuật toán Euclid
function timUSCLN($a, $b) {
    $a = abs((int)$a);
    $b = abs((int)$b);
    while ($b != 0) {
        $temp = $a % $b;
        $a = $b;
        $b = $temp;
    }
    return $a;
}

// Hàm tìm BSCNN dựa vào USCLN
function timBSCNN($a, $b) {
    if ($a == 0 || $b == 0) return 0;
    return abs((int)$a * (int)$b) / timUSCLN($a, $b);
}

$so1 = "";
$so2 = "";
$ketqua = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $so1 = isset($_POST['so1']) ? $_POST['so1'] : "";
    $so2 = isset($_POST['so2']) ? $_POST['so2'] : "";
    $action = isset($_POST['action']) ? $_POST['action'] : "";

    if (filter_var($so1, FILTER_VALIDATE_INT) !== false && filter_var($so2, FILTER_VALIDATE_INT) !== false) {
        if ($so1 == 0 && $so2 == 0) {
            $ketqua = "Không xác định với hai số 0";
        } elseif ($action == 'USCLN') {
            $ketqua = timUSCLN($so1, $so2);
        } elseif ($action == 'BSCNN') {
            $ketqua = timBSCNN($so1, $so2);
        }
    } else {
        $ketqua = "Vui lòng nhập số nguyên hợp lệ!";
    }
}
?>