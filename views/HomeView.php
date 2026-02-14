<?php

class HomeView extends PageContainer {
    
    function __construct($template="ui/home", $data = [])
    {
        // Aggiungiamo il testo ai dati esistenti
        $data['titolo_pagina'] = "Giochi Olimpici Invernali di Milano Cortina";
        $data['sottotitolo'] = "6-22 Febbraio 2026";
        $data['descrizione'] = "I Giochi Olimpici e Paralimpici Invernali di Milano Cortina 2026 rappresentano la XXV edizione dei Giochi invernali, in programma dal 6 al 22 febbraio 2026. Questo evento segna il ritorno delle Olimpiadi in Italia a vent'anni da Torino 2006 e per la prima volta vede due città unite nel nome, con una formula diffusa che coinvolge Lombardia, Veneto e Trentino-Alto Adige.";
        $data['titolo_paragrafo'] = "Gare del giorno:";
        $data['gare'] = "Sci acrobatico - Pattinaggio di figura - Snowboard";

        parent::__construct($template,$data);
    }

}