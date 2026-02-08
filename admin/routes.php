<?php
$routes=[];
//Elenco delle rotte chiamate con GET
$routes['GET']=[   
    [
        'pattern'=>'/',
        'callable'=>'HomeController:home'    
    ],
    [
        'pattern'=>'/contatti',
        'callable'=>'ContattiController:index'    
    ]

];

//Elenco delle rotte chiamate con POST
$routes['POST']=[   
    [
        'pattern'=>'/contatti',
        'callable'=>'ContattiController:post'    
    ],
];

//Elenco delle rotte chiamate con PUT


//Elenco delle rotte chiamate con DELETE