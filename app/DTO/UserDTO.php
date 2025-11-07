<?php

namespace  App\DTO;

use Illuminate\Support\Facades\Hash;
class UserDTO
{
    public function __construct(
        private readonly string  $name,
        private readonly string  $email,
        private readonly string  $password,
    ){}

    //возвращает массив с полями пользователя
    public function getArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ];
    }

    //атрибуты для каждого геттера
    public function getName(): string
    {
        return $this->name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return Hash::make($this->password);
    }
}

