<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use App\Http\Controllers\ErrorController;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Handler extends ExceptionHandler
{
    public function register(): void
    {
        //
    }

    public function render($request, Throwable $exception)
    {
        
        $errorController = app(ErrorController::class);
/*
        if ($exception instanceof AccessDeniedHttpException || ($exception instanceof HttpException && $exception->getStatusCode() === 403)) {
            return $errorController->forbidden();
        }
        
        if ($exception instanceof NotFoundHttpException) {
            return $errorController->notFound();
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            return $errorController->methodNotAllowed();
        }

        if ($exception instanceof \ErrorException || $this->isHttpException($exception) && $exception->getStatusCode() === 500) {
            return $errorController->serverError();
        }
        
*/
        return parent::render($request, $exception);
    }
}
