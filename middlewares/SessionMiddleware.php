<?php
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface as Response;

// per capire se la sessione è valida
class SessionMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        session_start();
        // Invoke the next middleware and return response
        return $handler->handle($request);
    }
}