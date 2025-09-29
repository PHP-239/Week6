<?php
    $filename = "stock.csv";
    $csvPath = __DIR__ . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . $filename;

    //checok if file exists
    if(!file_exists($filename)){
        die("File not found: $filename");
    }
    //open file handle in read mode
    $file = fopen($filename, "rb");

    //initialize empty array
    $data = array();
?>