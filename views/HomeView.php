<?php

class HomeView extends PageContainer {
    
    function __construct($template="ui/home", $data = [])
    {
        // Aggiungiamo il testo ai dati esistenti
        $data['titolo_pagina'] = "Parigi 2024";
        $data['sottotitolo'] = "Medagliere";
        $data['descrizione'] = "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Suscipit hic eos officia quia, nulla quas dolor a quod, dicta provident odit.
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium vitae impedit culpa similique dolores illo earum ipsa magnam aspernatur veniam harum sit sed quibusdam consectetur commodi dolorem unde enim qui, quas, deserunt, aliquid aut omnis minima! Quia quidem corrupti culpa voluptatum minus repudiandae? Consequuntur ratione animi culpa sint perferendis hic labore placeat quaerat repudiandae molestias voluptatem quae aspernatur doloremque veniam rerum cupiditate necessitatibus quam veritatis quo consequatur possimus, assumenda tempora.";

        parent::__construct($template,$data);
    }

}