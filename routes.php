<?php
$routes=[];
//Elenco delle rotte chiamate con GET
$routes['GET']=[   
    [
        'pattern'=>'/',
        'callable'=>'HomeController:home'
        //'role'=>'anonymous|authenticated'
    ],
    // [   
    //     'pattern'=>'/admin/',
    //     'callable'=>'AdminHomeController:home',
    //     'role'=>'administrator'
    // ],
    [
        'pattern'=>'/medagliere',
        'callable'=>'MedagliereController:medagliere'    
    ],
    [
        'pattern'=>'/riepilogo',
        'callable'=>'RiepilogoController:riepilogo'    
    ],
    [
        'pattern'=>'/info',
        'callable'=>'InfoController:info'    
    ],
    [
        'pattern'=>'/contatti',
        'callable'=>'ContattiController:index'    
    ],
    [
        'pattern'=>'/user/registration',
        'callable'=>'UserRegistrationController:index'    
    ],
    [
        'pattern'=>'/login',
        'callable'=>'AccountController:login'    
    ],
    [
        'pattern'=>'/logout',
        'callable'=>'AccountController:logout'    
    ]

];

//Elenco delle rotte chiamate con POST
$routes['POST']=[   
    [
        'pattern'=>'/medagliere',
        'callable'=>'MedagliereController:post_medagliere'   
    ],
    [
        'pattern'=>'/user/registration',
        'callable'=>'UserRegistrationController:registration'    
    ],
    [
        'pattern'=>'/login',
        'callable'=>'AccountController:doLogin'    
    ],
];

//Elenco delle rotte chiamate con PUT


//Elenco delle rotte chiamate con DELETE