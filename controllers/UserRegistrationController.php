<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UserRegistrationController extends Controller{
    /*
    * Metodo per l'accesso alla pagina di registazione utente
    * @link: user/registration
    * @method: GET
    * @type: Page
    */
     function index (Request $request, Response $response, $args)
     {
            $page = PageConfigurator::instance()->getPage();
            $page->setTitle("Registrazione Utente");
            $page->add("content", new UserRegistrationView());
            return $response;
     }

     /*
    * Metodo per la registazione utente
    * @link: user/registration
    * @method: POST
    * @type: Service
    */
     function registration (Request $request, Response $response, $args)
     {
            $data = (array)$request->getParsedBody();
            $handler = new UserRegistrationHandler();
            if($handler->registration($data)){
                UIMessage::setSuccess('Registrazione avvenuta con successo. A breve riceverai una mail!');
            }
            else{
                $errorMsg = $handler->getLastError();
               UIMessage::setError($errorMsg);
             
            }
            /* la logica di gestione della registrazione */
            return $response
            ->withHeader('Location', './registration')
            ->withStatus(302);
     }

}