<?php

class MedagliereView extends PageElement{

    function __construct($template = "ui/medagliere", $risultatiDb = [])
    {
        $righeHtml = "";

        // Trasformiamo ogni riga del DB in una riga HTML <tr>
        foreach ($risultatiDb as $riga) {
            $righeHtml .= "<tr>
                <td>{$riga['nome-squadra']}</td>
                <td><strong>{$riga['totale']}</strong></td>
                <td>{$riga['ori']}</td>
                <td>{$riga['argenti']}</td>
                <td>{$riga['bronzi']}</td>
            </tr>";
        }

        // Prepariamo l'array $data da passare al padre (UIElement)
        // La chiave "tabella_body" deve corrispondere a {{tabella_body}} nel tuo HTML
        $data = [
            "tabella_body" => $righeHtml,
            "titolo_pagina" => "Medagliere Olimpico",
            "sottotitolo" => "Classifica Ufficiale",
            "descrizione" => "Riepilogo delle medaglie vinte dalle squadre."
        ];

        parent::__construct($template,$data);
    }
}
