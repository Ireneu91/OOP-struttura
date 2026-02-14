<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class MedagliereController extends Controller
{
    function medagliere (Request $request, Response $response, $args) {
       
        $page = PageConfigurator::instance()->getPage();
        $page->setTitle("Medagliere");
        $page->add("content", new MedagliereView());

        return $response;
    }

    function post_medagliere (Request $request, Response $response, $args) {
        
        // prendo i dati dal form
        $data = (array)$request->getParsedBody();
        
        $squadra = new Squadre();
        $medaglia = new Medaglie();
        $squadra_medaglia = new Squadremedaglie();
        $classifica = new Classifica();

        $squadra->setnomesquadra($data['squadra']);
        $squadra->select(['nomesquadra'=>$data['squadra']]);
        $id_squadra = $squadra->getidsquadra();

        $medaglia->settipo($data['medaglia']);
        $medaglia->select(['tipo'=>$data['medaglia']]);
        $id_medaglia = $medaglia->getidmedaglia();
        $valore_medaglia = $medaglia->getvalore();
        
        $squadra_medaglia->setidsquadra($id_squadra);
        $squadra_medaglia->setidmedaglia($id_medaglia);
        $squadra_medaglia->insert(); // se non passo nulla mette tutto

        $classifica->select(['idsquadra'=>$id_squadra]);
        $punteggio_vecchio = $classifica->getpunteggio();
        $punteggio_nuovo = $punteggio_vecchio + $valore_medaglia;
        $classifica->setpunteggio($punteggio_nuovo);
        $classifica->update();

        return $response->withHeader("Location", "./")->withStatus(302);

        // messaggio di successo
        
    }
}