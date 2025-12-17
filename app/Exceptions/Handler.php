<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        // Handle PostTooLargeException with user-friendly message
        if ($e instanceof PostTooLargeException) {
            $maxSize = ini_get('post_max_size');
            $message = "The uploaded file is too large. Maximum allowed size is {$maxSize}. Please reduce the file size and try again.";
            
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => $message,
                    'max_size' => $maxSize
                ], 413);
            }
            
            return back()->with('error', $message)->withInput();
        }

        return parent::render($request, $e);
    }
}
