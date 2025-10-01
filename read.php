<?php
   

function getData(){
     $filename = "stock.csv";
        $csvPath = __DIR__ . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . $filename;
    //checok if file exists
    if(!file_exists($csvPath)){
        die("File not found: $filename");
    }
    //open file handle in read mode
    $file = fopen($csvPath, 'rb');

    //initialize empty array
    $stocks = array();

    while(!feof($file)){
        //Read a line from the file and parse for CSV fields
        $stock = fgetcsv($file);
        //if the line is false(usually end of file or there's an error) then skip it this iteration of the loop
        if($stock === false){
            continue;
        }
        //add CSV row to data array
        $stocks[] = $stock;
    }

    fclose($file);
    print_r($stocks);
    return $stocks;
}
?>