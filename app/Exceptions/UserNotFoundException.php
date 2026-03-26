<?php

namespace App\Exceptions;

use Exception;


class UserNotFoundException extends Exception
{
    protected $message = 'User not found.';
    protected $code    = 404;

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'status'  => false,
                'message' => $this->getMessage(),
            ], 404);
        }

        return redirect()->route('users.index')
                         ->with('error', $this->getMessage());
    }
}              
