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
        $squadra = $data['squadra'];
        $medaglia = $data['medaglia'];

        // ----- li salvo mandandoli al database: -----
        // 1. trovare id-squadra e id-medaglia
        $database = Database::instance();
        $array_id_squadra = $database->query("SELECT `idsquadra` FROM `squadre` WHERE `nomesquadra` = '$squadra'")->fetch(PDO::FETCH_ASSOC); // seleziona poi prendi il risultato (che sarà un array associativo)
        $id_squadra = $array_id_squadra['idsquadra'];

        $array_id_medaglia = $database->query("SELECT `idmedaglia` FROM `medaglie` WHERE `tipo` = '$medaglia'")->fetch(PDO::FETCH_ASSOC);
        $id_medaglia = $array_id_medaglia['idmedaglia'];

        // 2. inserire i dati nella tabella squadre-medaglie
        $database->query("INSERT INTO `squadremedaglie`(`idsquadra`, `idmedaglia`) VALUES ($id_squadra, $id_medaglia)");

        // 3. chiedo da quanti punti partiamo e quanto vale la medaglia appena inserita (trovando il valore medaglia)
        $array_punteggio_vecchio = $database->query("SELECT `punteggio` FROM `classifica` WHERE `idsquadra` = $id_squadra")->fetch(PDO::FETCH_ASSOC);
        $punteggio_vecchio = $array_punteggio_vecchio['punteggio'];

        $array_valore_medaglia = $database->query("SELECT `valore` FROM `medaglie` WHERE `idmedaglia` = $id_medaglia")->fetch(PDO::FETCH_ASSOC);
        $valore_medaglia = $array_valore_medaglia['valore'];

        // 4. sommo il punteggio di prima con il valore e poi lo inserisco
        $punteggio_nuovo = $punteggio_vecchio + $valore_medaglia;
        $database->query("UPDATE `classifica` SET `punteggio`= $punteggio_nuovo WHERE `idsquadra` = $id_squadra");

        
        // per poi stamparli nella tabella riepilogo avrò un'altra classe ecc... e dovrò creare un'altra pagina in cui prendo tutti i dati (nomi squadre, punteggio, quanti ori, quanti argenti e quanti bronzi). Quindi un array di array associativi gigante dove ogni elemento è fatto con squadra, punteggio, ori, argenti, bronzi da prendere dalla tabella squadra-medaglie. Prendo ad es. tutti gli italia oro, li salvo in delle variabili che poi salvo nell'array gigante di prima.
        // classi uguali alle tabelle (guarda cartella test orm ecc...)

        return $response->withHeader("Location", "./")->withStatus(302);

        // messaggio di successo
        
    }
}