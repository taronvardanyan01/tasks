<?php

namespace App\Repositories\User;

interface UserRepositoryInterface
{
    public function getById($id);
    public function getByPosition(string $position);
}
