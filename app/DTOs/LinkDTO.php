<?php

namespace App\DTOs;

class LinkDTO
{
    public function __construct(
        public string $url,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            $array['url'],
        );
    }
}
