<?php

namespace App\ChuckNorris\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Dto;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class Joke extends Dto
{
    public function __construct(
        public array $categories,
        public CarbonImmutable $created_at,
        public string $url,
        public string $id,
        public CarbonImmutable $updated_at,
        public string $value,
    ) {}
}
