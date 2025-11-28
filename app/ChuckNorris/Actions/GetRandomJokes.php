<?php

namespace App\ChuckNorris\Actions;

use App\ChuckNorris\Data\Joke;
use App\ChuckNorris\Exceptions\NorrisJokeRequestException;
use App\ChuckNorris\Queries\GetRandomJoke;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Psr\Http\Message\ResponseInterface;

final readonly class GetRandomJokes
{
    public function __construct(
        private GetRandomJoke $getRandomJoke,
    ) {}

    /**
     * @param  positive-int  $numberOfJokes
     * @return array<string, Joke|NorrisJokeRequestException>
     */
    public function handle(int $numberOfJokes)
    {
        $response = Http::pool(function (Pool $pool) {
            $pool->as('cosmatech', fn (PendingRequest $pr) =>
            $pr->get('https://cosmastech.com')
                ->then(fn ($response) =>  strlen($response->body()))
            );
            /*
            $pool->as('laravel', function(PendingRequest $pr) {
                return $pr->get('https://laravel.com')->then(fn ($response) =>  strlen($response->body()));
            });
            */
        });

            dd($response);


        /*
         * og
         */
        $response = Http::pool(function (Pool $pool) {
            $pool->as('cosmatech')->get('https://cosmastech.com')->then(fn ($response) => strlen($response->body()));
            $pool->as('laravel')->get('https://laravel.com')->then(fn ($response) => strlen($response->body()));
        });
        dd($response);
        $response = Http::pool(function (Pool $pool) {
            $pool->as('cosmatech', function(PendingRequest $pr) {
                return $pr->get('https://cosmastech.com')->then(fn ($response) =>  strlen($response->body()));
            });
            $pool->as('laravel', function(PendingRequest $pr) {
                return $pr->get('https://laravel.com')->then(fn ($response) =>  strlen($response->body()));
            });
        });

        dd($response);
        $r = Http::pool(function (Pool $pool) use ($numberOfJokes) {

            for ($i = 0; $i < $numberOfJokes; $i++) {
                $pool->get('https://cosmastech.com')->then(function (Response $response) {
                    return strlen($response->body());
                });
                /*
                $pool->as(
                    'joke_'.($i + 1),
                    $pool->get('https://cosmastech.com')->then(function ($response) {
                        return $response->json()
                    })
                );
                */
            }

            return;

/*
            $toReturn = [];
            for ($i = 0; $i < $numberOfJokes; $i++) {
                $this->getRandomJoke->fromPendingRequest(
                    $pool->as('joke_' . ($i + 1)),
                );
            }
*/
            //dd($toReturn);
            return $toReturn;
        }, 3);

        dd($r);
    }
}
