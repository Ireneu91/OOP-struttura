<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface as Response;

class UIMessageMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Handle the incoming GET request
        if($request->getMethod()=="GET"){
            $page = PageConfigurator::instance()->getPage();
            $page->add('content', new UIMessageView());
        }
        // Invoke the next middleware and return response
        return $handler->handle($request);
    }
}