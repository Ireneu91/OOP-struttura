<?php

class Footer extends PageElement {

    function __construct($autore = "Irene Ucciero", $template = "ui/footer")
    {
        // Prepariamo l'array $data con la nostra scritta
        $data = ['autore_footer' => $autore];
        
        // Passiamo tutto al costruttore genitore
        parent::__construct($template, $data);
    }
}