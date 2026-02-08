<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request; 

class UserRegistrationController extends Controller {

    // mette nella pagina la visualizzazione del form per la registrazione

    // /**
    //  * Metodo per l'accesso alla pagina di registrazione utente
    //  * @link: user/registration 
    //  * @method: GET
    //  * @type: Page
    //  */
    function index (Request $request, Response $response, $args)
    {
        $page = PageConfigurator::instance()->getPage();
        $page->setTitle("Registrazione utente");
        $page->add("content", new UserRegistrationView());
        //Si recuperano i dati

        //Si crea la pagina view

        //Si registra la view alla pagina contenitore


        return $response;
    }


     // /**
    //  * Metodo per la registrazione utente alla pagina di registrazione utente
    //  * @link: user/registration 
    //  * @method: POST
    //  * @type: Page
    //  */
     function registration (Request $request, Response $response, $args)
    {
        $data = (array)$request->getParsedBody(); // prende i dati
        $handler = new UserRegistrationHandler(); // delega a UserRegistrationHandler la gestione
        if($handler->registration($data)){
            UIMessage::setSuccess("Registrazione avvenuta con successo. A breve riceverai una mail.");
        } else {
            $errorMsg = $handler->getLastError();
            UIMessage::setError("Qualcosa è andato storto. Riprova!");
        }

        // la logica di gestione della registrazione
        // $_SESSION['contatti']['code']=0;
            return $response
            ->withHeader('Location', './registration')
            ->withStatus(302);
    }

}