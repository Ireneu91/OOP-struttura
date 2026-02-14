<?php

class UserAccessHandler
{
    protected $last_errors;

    function __construct(){
        $this->last_errors=[];
    }

    function login($username,$password){

        if(empty($username)){
            $this->last_errors[]="Invalid or empty username";
        }
        if(empty($password)){
            $this->last_errors[]="Invalid or empty password";
        }
        if(count($this->last_errors))
            return false;
        $enc=UserRegistrationHandler::encryptPassword($password);
        $account = new Account();
        if($account->select(['username'=>$username,'password'=>$enc])){
                $_SESSION['account']=$account->toArray();
        }
        else{
            $this->last_errors[]="Invalid username or password";
            return false;
        }
        return true;
    }

    function logout(){
        unset($_SESSION['account']);
        session_destroy();
        session_start();
    }

    function getLastError(){
        return implode(" - ",$this->last_errors);
    }

    static function isLogged(){
        return isset($_SESSION['account']);
    }

    static function getCurrentUser(){
        return isset($_SESSION['account'])?$_SESSION['account']:null;
    }
}