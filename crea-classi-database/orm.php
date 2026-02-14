<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../autoload.php';
require __DIR__ . '/../config.php';

function help(){
    echo "Usage:".PHP_EOL; // PHP_EOL per andare a capo in php
    echo "orm.php <options>".PHP_EOL;
    echo "".PHP_EOL;
    echo "Options list".PHP_EOL;
    echo "-t <table name> (required)".PHP_EOL;
    echo "-d <database name> (required)".PHP_EOL;
    echo "-a <author name> (optional)".PHP_EOL;
    echo "-h this help".PHP_EOL;
    echo "".PHP_EOL;
    echo "Credits......".PHP_EOL;
}

// aggiungiamo opzione tabella, database e help
$options = getopt("t:d:a:h");


if(isset($options['h']) || empty($options)){
    help();
    exit;
}

if(!isset($options['t']) || !isset($options['d'])){
    if(!isset($options['t'])){
        echo "table name options is missing".PHP_EOL;
    }
    if(!isset($options['d'])){
        echo "database name options is missing".PHP_EOL;
    }
    echo "Please see help for details".PHP_EOL;
    exit;
}

if(!isset($options['a'])){
    $options['a'] = "Irene Ucciero";
    echo "Starting".PHP_EOL;
}

/* -------- da qui in poi parte tutta la logica di costruzione della classe PHP ------ */
$tin = microtime(true);
$database = Database::instance();

$table = $options['t'];
$schema = $options['d'];
$query = "DESCRIBE $table";
$class = ucfirst($table);
$data = [
    'classname'=>$class,
    'date' => date("Y-m-d H:i:s"),
    'author'=>$options['a'],
    'table'=>$table,
    'database'=>$schema
];

$data['macro']=strtoupper($table);
// statement
$sth = $database->query($query);
$attributes = $sth->fetchAll(); // restituisce tutti i dati della query SQL in un array associativo
if(!is_array($attributes))
    exit;
$data['attributes']=[];

foreach($attributes as $k=>$attr){
    $data['attributes'][]=['name'=>$attr['Field']];
   
    if($attr['Key']=='PRI')
        $data['pk']=$attr['Field'];
}

$template = "classOrm.mst";
$engine = TemplateEngine::instance();
$classStr = $engine->render($template,$data);
// funzione php che rende nome del file e contenuto
file_put_contents("../models/$class.php",$classStr);
$tfin = microtime(true); // per capire quanto tempo impiega il codice a generare questa classe partendo da una tabella
echo "End building in".PHP_EOL;
echo round($tfin-$tin,2)." sec".PHP_EOL;

