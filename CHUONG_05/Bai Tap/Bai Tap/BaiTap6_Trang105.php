<?php
    for ($n = 0; $n <= 6; $n++) {
        echo "<tr>";
        echo "<td>$n</td>";
        echo "<td>" . ($n * $n) . "</td>";
        echo "</tr>";
    }
    echo "<tr><td>...</td><td>...</td></tr>";
    echo "<tr><td>50</td><td>" . (50 * 50) . "</td></tr>";
    ?>