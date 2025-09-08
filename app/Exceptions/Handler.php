<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function ( \Exception|\Throwable $e, $request ){
            if ( $request->is('api/*') || $request->ajax() ){
                $defaultResponse = [
                    'status' => 'error',
                    'message' => 'Something is wrong',
                    'data' => []
                ];

                $status = 500;
                $defaultResponse['message']= $e->getMessage();

                if( $e instanceof ValidationException ){
                    $status=400;
                    $defaultResponse['message']= "Bad Request , Error Validation";
                    $defaultResponse['errors']= $e->errors();
                }elseif( $e instanceof AuthenticationException ){
                    $status=401;
                    $defaultResponse['message']= $e->getMessage();
                }elseif( $e instanceof NotFoundHttpException ){
                    $status= $e->getStatusCode();
                    $defaultResponse['message']= $e->getMessage();
                }

                return response()->json( status:$status , data:$defaultResponse);
            }
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
