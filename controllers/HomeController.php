<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController extends Controller
{
    function home (Request $request, Response $response, $args) {
        $bottiglia = new NonAlimentari("NNN290", "Bellissima bottiglia blu", 100, "plastica");
        $lavatrice = new NonAlimentari("NNN987", "Lavatrice con 10 programmi", 100, "ferro");
        $lasagna = new Alimentari("AAA936", "Pasta fresca farcita", 100, "12/11/2024");

        $prodotti=['Prodotti'=>[$bottiglia, $lavatrice, $lasagna]];


        $page = PageConfigurator::instance()->getPage();
        $page->setTitle("Lista prodotti");
        $page->add("content",new HomeView("ui/home",$prodotti));
        
        
         
        return $response;
    }
}