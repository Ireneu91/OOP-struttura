<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ContattiController extends Controller
{
    /*
    * @method GET
    * @url /contatti
    * @type Page
    */
    function index (Request $request, Response $response, $args) {
       
        $page = PageConfigurator::instance()->getPage();
        $page->setTitle("Contatti");
        $page->add("content", new ContattiView());
        //Si recuperano i dati

        //Si crea la pagina view

        //Si registra la view alla pagina contenitore


        return $response;
    }

    /*
    * @method POST
    * @url /contatti
    * @type Service
    */
    function post (Request $request, Response $response, $args) {
        $data = (array)$request->getParsedBody();
        $email = $data['email'];
        $message = $data['message'];

        //Controllo che la mail o il messaggio non siano vuoti
        if(empty($email) || empty($message))
        {
           // $_SESSION['contatti']['code']=0;
            UIMessage::setError("il tuo messaggio non è stato preso in consegna!");
            return $response
            ->withHeader('Location', './contatti')
            ->withStatus(302);
        }   

        // controllo che la mail sia valida
        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            //$_SESSION['contatti']['code']=0; // cookies
            UIMessage::setError("La mail non è un e-mail valida!");
            return $response
            ->withHeader('Location', './contatti')
            ->withStatus(302);
        }  

        $file = getcwd()."/messages/contatti.json";  // chiede se esiste il file contatti.json
        $data = [];   // il mio $data è un array inizialmente vuoto


        // questo blocco viene quindi sempre eseguito, tranne la prima volta
        if(file_exists($file)){                          // se il file esiste
            $messages = file_get_contents($file);        // aggiungo i dati di contatti.json e li metto dentro la variabile $messages
            $data = json_decode($messages,true);         // decodifica da json, converto il file in .php
                                                        // creando un array di tipo associativo: 'nome' => $nome
                                                        // e li metto dentro la variabile $data, che era un array vuoto inizialmente
        }    


        //  se non esiste lo crea con i dati sottostanti
        $curDate = date("Y-m-d H:i:s");
        $newData = ['email'=>$email,'message'=>$message, 'date'=>$curDate, 'active'=>'yes'];

        array_push ($data, $newData); // aggiunge il nuovo messaggio alla lista dei precedenti, l'array $data adesso contiene $newData
        $contact = json_encode($data); // si codifica json, si riconvertono i dati da php a json e si mettono nella variabile $contact

        file_put_contents($file,$contact); // json contact lo mette dentro file; quindi, se il file non esiste, lo crea; se esiste, lo sovrascrive

        // per evitare che continuando a ricaricare la pagina vengano continuamente inviati dati
       // $_SESSION['contatti']['code']=1;   // cookies
        UIMessage::setSuccess('Il tuo messaggio è stato preso in consegna!');
        return $response
            ->withHeader('Location', './contatti')
            ->withStatus(302);
    }
}