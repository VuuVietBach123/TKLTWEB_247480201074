<?php
function taoDaySo() {
    $ketqua = "";
    for ($i = 1; $i <= 100; $i++) {
        if ($i % 2 == 0) {
            // Số chẵn in đậm
            $ketqua .= "<b>$i</b> ";
        } else {
            // Số lẻ in thường
            $ketqua .= "$i ";
        }
    }
    return $ketqua;
}
?>