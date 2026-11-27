<?php
    $color = ['black', 'blue', 'green', 'red', 'brown', 'magenta', 'orange', 'purple'];
    foreach ($color as $c) {
        // Hiển thị chữ có màu sắc tương ứng với tên màu
        echo "<li style=\"color: $c;\">$c</li>";
    }
    ?>