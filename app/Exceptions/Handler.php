<?php

namespace App\Exceptions;

use App\Helper\ApiResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use App\Http\Controllers\ErrorController;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Handler extends ExceptionHandler
{
    /**
     * register
     */
    public function register(): void
    {
        //
    }

    /**
     * render
     */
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
        
        // This is an API route
        $middlewares = $request->route()?->middleware();
        $middlewares = is_array($middlewares) ? $middlewares : [];
        if (in_array('api', $middlewares) && in_array('auth:sanctum', $middlewares)) 
        {
            if (!$exception instanceof AuthenticationException) 
            {
                return ApiResponse::error('An internal server error occurred', null, 500);
            }
        }

        return parent::render($request, $exception);
    }

    /**
     * unauthenticated
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        // This is an API route
        $middlewares = $request->route()?->middleware();
        $middlewares = is_array($middlewares) ? $middlewares : [];
        if (in_array('api', $middlewares) && in_array('auth:sanctum', $middlewares)) 
        {
            if (!$request->bearerToken()) 
            {
                return ApiResponse::error('Bearer token is missing', null, 422);
            }
            
            return ApiResponse::error('Bearer token is invalid or expired', null, 422);
        }

        return parent::unauthenticated($request, $exception);
    }

    /**
     * invalidJson
     */
    protected function invalidJson($request, ValidationException $exception)
    {
        return ApiResponse::error('Validation failed', $exception->errors(), 422);
    }
}
