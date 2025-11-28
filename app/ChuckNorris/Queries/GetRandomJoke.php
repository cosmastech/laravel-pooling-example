<?php

namespace App\ChuckNorris\Queries;

use App\ChuckNorris\Data\Joke;
use App\ChuckNorris\Exceptions\NorrisJokeRequestException;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

final readonly class GetRandomJoke
{
    public const string URL = 'https://api.chucknorris.io/jokes/random';

    /**
     * @throws NorrisJokeRequestException
     */
    public function get(): Joke
    {
        $joke = $this->fromPendingRequest()->wait();

        if ($joke instanceof NorrisJokeRequestException) {
            throw $joke;
        }

        return $joke;
    }

    public function fromPendingRequest(
        ?PendingRequest $pendingRequest = null
    ): PromiseInterface {
        $pendingRequest ??= Http::createPendingRequest();

        return $pendingRequest->withUserAgent('cosmastech-norris-joke-grabber')
            ->async()
            ->get(self::URL)
            ->then($this->mapIntoDto(...));
    }

    public function mapIntoDto(
        Response|ConnectionException|RequestException $response
    ): Joke|NorrisJokeRequestException {
        if (! $response instanceof Response) {
            return NorrisJokeRequestException::fromException($response);
        }

        if ($exception = $response->toException()) {
            return NorrisJokeRequestException::fromException($exception);
        }

        $json = $response->json();

        return Joke::from($json);
    }
}
