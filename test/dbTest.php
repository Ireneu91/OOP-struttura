<?php
require __DIR__ . '/../autoload.php';
require __DIR__ . '/../config.php';

/*$utente = new Utenti();
$utente->select(5);
echo json_encode($utente, JSON_PRETTY_PRINT);
$utente->setdata_nascita("1991-11-16");
if($utente->update())
    echo "error";
$utente->select(5);
echo json_encode($utente, JSON_PRETTY_PRINT);
$utente->delete();*/
$utente = new Utenti();
if(!$utente->select(5))
     echo "error";
echo json_encode($utente, JSON_PRETTY_PRINT);
/*
$utente->setnome("Irene");
$utente->setcognome("Ucciero");
$utente->setdata_nascita("1999-05-08");
var_dump($utente->toArray());
$res = $utente->insert();
var_dump($res);
var_dump($utente->toArray());
*/