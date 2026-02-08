<?php

class UserRegistrationHandler {

    protected array $last_errors;

    function __construct() {
        $this->last_errors = [];
    }

    function profile($uid){
        $utente = new Utenti();
        if($utente->select(['uid'=>$uid]))
            {
            $account = new Account();
            if($account->select(['uid'=>$utente->getuid()]))
                return ['account'=>$account, "utente"=>$utente];
        }
        return null;

    }

    function registration(array $data){
        $email = isset($data['email'])?$data['email']:null;
        // controllo che la mail sia valida
        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
            {
                $this->last_errors[]="Email non valida";

            }

        // // la catena dei controlli sui dati ricevuti
        // if(!$email || !$nome){
        //     return false;
        // }

        $data['password']=self::encryptPassword($data['password']); // crittografia

        $account = new Account();
        $account->copy($data);
        $utente = new Utenti();
        $utente->copy($data);
        $uid = $utente->insert();

        // insert rende l'ultimo ID
        if($uid){
            $utente->setuid($uid);
            $utente->update();
            $account->setuid($uid);
            
            if($account->insert()) // se va si popola
                return true;
            else {
                $utente->delete(); // se va male si cancella dal database (sennò non si può più iscrivere)
            }
        }
        return false;
    }

    function getLastError(){
        return implode(" - ", $this->last_errors);
    }

    static function encryptPassword($password){
        $salt = "dSmf3p2"; // SALT
        $pepper = "D2d1Py"; // PEPPER
        return md5($salt.$password.$pepper); // crittografia
    }

}