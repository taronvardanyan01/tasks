<?php

namespace App\Repositories\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserRepository implements UserRepositoryInterface
{
    private function query(): Builder
    {
        return User::query();
    }

    public function getById($id): Model
    {
        return $this->query()
            ->where('id', $id)
            ->firstOrFail();
    }

    public function getByPosition(string $position): Model
    {
        return $this->query()
            ->where('position', $position)
            ->firstOrFail();
    }
}
