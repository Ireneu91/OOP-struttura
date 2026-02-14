<?php

class UserRoleHandler
{
    protected $last_errors;

    function __construct(){
        $this->last_errors=[];
    }

    static function isAdmin(){
        $user = UserAccessHandler::getCurrentUser();
        $aid = $user?$user['aid']:null;
        if(!$aid)
            return false;
        
        $sql = "SELECT r.rid FROM `ruoli` as r join utenti_ruolo ur on ur.rid = r.rid WHERE ur.aid = $aid and r.name = 'administrator';";
        //$bind=[$aid];
        $sth = Database::instance()->query($sql);
        $res = $sth->fetchAll();
       
        if(is_array($res) && isset($res[0])){
            return $res[0]['rid']>0;
        }
        return false;

    }
}