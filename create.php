<?php
$data = array(
  ['GOOG', 'Google Inc.', '800','google.png'],
  ['AAPL', 'Apple Inc.', '500','apple.png'],
  ['AMZN', 'Amazon.com Inc.', '250','apple.png'],
  ['YHOO', 'Yahoo! Inc.', '250','apple.png'],
  ['FB', 'Facebook, Inc.', '30','apple.png'],
  );

$path = __DIR__;
//echo($path);

//DIRECTORY_SEPERATOR places in the correct seperater for the operating system it is on. 
$filename = __DIR__ . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . "stock.csv";

echo($filename);

//opens file handle
$file = fopen($filename, "wb"); 


//'rb' read file
//'wb' write file - overrides any exiting data
//'ab' append to file - adds data to the end of a file

//loops through data and writes to file
foreach($data as $row){
    fputcsv($file, $row);
}
//closes file handle- Always close your file streams when finished using it.
fclose($file);
?>
