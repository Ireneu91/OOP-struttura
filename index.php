<?php


require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/autoload.php';
require __DIR__ . '/config.php';

/**
 * Instantiate App
 *
 * In order for the factory to work you need to ensure you have installed
 * a supported PSR-7 implementation of your choice e.g.: Slim PSR-7 and a supported
 * ServerRequest creator (included with Slim PSR-7)
 */
//$app = AppFactory::create();
//Application class wraps the Slim app
$app = Application::instance();

/**
  * The routing middleware should be added earlier than the ErrorMiddleware
  * Otherwise exceptions thrown from it will not be handled by the middleware
  */
$app->addRoutingMiddleware();

/**
 * Add Error Middleware
 *
 * @param bool                  $displayErrorDetails -> Should be set to false in production
 * @param bool                  $logErrors -> Parameter is passed to the default ErrorHandler
 * @param bool                  $logErrorDetails -> Display error details in error log
 * @param LoggerInterface|null  $logger -> Optional PSR-3 Logger  
 *
 * Note: This middleware should be added last. It will not handle any exceptions/errors
 * for middleware added after it.
 */
$errorMiddleware = $app->addErrorMiddleware(true, true, true);


$routerConf = new RouterConfigurator($app);
$routerConf->bootstrap();

//Set Base Path
$app->setBasePath(BASE_PATH);

//Set middlewares
$app->add(FooterMiddleware::class);
$app->add(PageMiddleware::class);
$app->add(MenuMiddleware::class);
$app->add(UIMessageMiddleware::class);
$app->add(SessionMiddleware::class);
// li gestisce dal basso verso l'alto


$page = new Page();
PageConfigurator::instance()->setPage($page);
// Run app
$app->run();
