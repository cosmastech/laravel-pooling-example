<?php

namespace App\ChuckNorris\Exceptions;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use RuntimeException;

class NorrisJokeRequestException extends RuntimeException
{
    public static function fromException(ConnectionException|RequestException $exception): self
    {
        $message = $exception instanceof ConnectionException
            ? 'There was an error connecting to the API'
            : 'The API response was a failure';

        return new self($message, previous: $exception);
    }
}
