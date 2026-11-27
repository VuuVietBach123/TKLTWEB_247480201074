<?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<div class='col'>";
        for ($j = 1; $j <= 10; $j++) {
            $tich = $i * $j;
            echo "$i &times; $j = $tich<br>";
        }
        echo "</div>";
    }
    ?>