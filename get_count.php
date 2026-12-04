<?php
$file = "counter.txt";

if (!file_exists($file)) {
    file_put_contents($file, 0);
}

echo file_get_contents($file);