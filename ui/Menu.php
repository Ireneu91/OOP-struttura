<?php

class Menu extends PageElement{

    function __construct($template="ui/menu", $data = [])
    {
        if(count($data)==0)
        {
            //Aggiungere la logica di gestione
            //del tipo di menu collegato al ruolo utente
            //menu.php => è l'utente anonimo
            if(UserAccessHandler::isLogged()){
                include __DIR__."/../menu/user.php";            
            }    
            else
                include __DIR__."/../menu/menu.php";
            $data = $menu;
        }    
        parent::__construct($template,$data);
    }

}