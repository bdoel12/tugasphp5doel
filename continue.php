<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i == 5) {
        echo "Angka 5 dilewati! <br>";
        continue;
    }
    echo "Angka: " . $i . "<br>";
}
?>