<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class InfoController extends Controller
{
    function info (Request $request, Response $response, $args) {
  
        $page = PageConfigurator::instance()->getPage();
        $page->setTitle("Info");
        $page->add("content",new InfoView("ui/home"));
        
        
         
        return $response;
    }
}