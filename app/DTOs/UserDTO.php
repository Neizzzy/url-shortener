<?php

namespace App\DTOs;

class UserDTO
{
    public function __construct(
        public string $email,
        public string $password,
        public ?string $name,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            $array['email'],
            $array['password'],
            $array['name'] ?? null
        );
    }
}
