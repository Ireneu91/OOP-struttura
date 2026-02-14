<?php

require __DIR__ . '/../autoload.php';
require __DIR__ . '/../config.php';

$dbName = "medagliere";
$author = "Irene Ucciero";
$query = "SHOW TABLES";
//$query2 = "USE $database;";
$database = Database::instance();
//$sth = $database->query($query2);
$sth = $database->query($query);
$tables = $sth->fetchAll(); // restituisce tutti i dati della query SQL in un array associativo

foreach($tables as $table){
    // $table è un array di array, chiedo la prima chiave
    $table = $table[array_key_first($table)];
    echo "Building $table".PHP_EOL;
    $output = [];
    $retval = null;
    echo $cmd = "php orm.php -t $table -d $dbName -a \"$author\"";
    exec($cmd, $output, $retval);
    $retOutput = implode(PHP_EOL, $output);
    echo $retOutput.PHP_EOL;
}