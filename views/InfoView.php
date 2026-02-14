<?php

class InfoView extends PageContainer {
    
    function __construct($template="ui/home", $data = [])
    {
        // Aggiungiamo il testo ai dati esistenti
        $data['titolo_pagina'] = "Autrice del sito";
        $data['sottotitolo'] = "Irene Ucciero";
        $data['descrizione'] = "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Suscipit hic eos officia quia, nulla quas dolor a quod, dicta provident odit.
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium vitae impedit culpa similique dolores illo earum ipsa magnam aspernatur veniam harum sit sed quibusdam consectetur commodi dolorem unde enim qui, quas, deserunt, aliquid aut omnis minima!";

        parent::__construct($template,$data);
    }

}