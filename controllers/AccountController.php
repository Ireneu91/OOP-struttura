<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AccountController extends Controller{

    /**
     * Richiesta pannello di login
     * @method GET
     * @link /login
     * @type Page
     */
    public function login(Request $request, Response $response, $args){
            $page = PageConfigurator::instance()->getPage();
            $page->setTitle("Accesso Utente");
            $page->add("content", new AccountLoginView());
            return $response;
    }

    /**
     * Esecuzione login
     * @method POST
     * @link /login
     * @type Service
     */
    public function doLogin(Request $request, Response $response, $args){
        $data = (array)$request->getParsedBody();
        $username = isset($data['username'])?$data['username']:null;
        $password = isset($data['password'])?$data['password']:null;      
        $handler = new UserAccessHandler();
        if(!$handler->login($username,$password)){
            $errorMsg = $handler->getLastError();
            UIMessage::setError($errorMsg);
            return $response
            ->withHeader('Location', './login')
            ->withStatus(301);
        }
        $ur = new UserRoleHandler();
        if($ur->isAdmin())
            UIMessage::setSuccess("Welcome Admin!");
        else
            UIMessage::setSuccess("Welcome!");
        return $response
            ->withHeader('Location', './')
            ->withStatus(301);
    }

    /**
     * Richiesta di logout
     * @method GET
     * @link /logout
     * @type Service
     */
    public function logout(Request $request, Response $response, $args){
        $handler = new UserAccessHandler();
        $handler->logout();
        UIMessage::setSuccess("Bye bye!");
        return $response
    ->withHeader('Location', './')
    ->withStatus(301);
    }
}