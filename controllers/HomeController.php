<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController extends Controller
{
    function home (Request $request, Response $response, $args) {

        $page = PageConfigurator::instance()->getPage();
        $page->setTitle("Giochi olimpici invernali");

        $database = Database::instance();

        $sql = "SELECT 
            nomesquadra AS squadra, 
            punteggio AS classifica,
            IFNULL(SUM(tipo = 'oro'), 0) AS ori,
            IFNULL(SUM(tipo = 'argento'), 0) AS argenti,
            IFNULL(SUM(tipo = 'bronzo'), 0) AS bronzi
        FROM classifica c
        JOIN squadre s ON c.idsquadra = s.idsquadra
        LEFT JOIN squadremedaglie ms ON s.idsquadra = ms.idsquadra
        LEFT JOIN medaglie m ON ms.idmedaglia = m.idmedaglia
        GROUP BY s.idsquadra, s.nomesquadra, c.punteggio
        ORDER BY c.punteggio DESC";

        $stmt = $database->query($sql);
        $classifica = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($classifica as $k => $singolo){
                $classifica[$k]['squadra'] = ucfirst(str_replace('_', ' ', $classifica[$k]['squadra']));
                $classifica[$k]['posizione'] = $k + 1;
        }

        $page->add("content",new HomeView("ui/home", ["rank" => $classifica]));
        return $response;
    }
}