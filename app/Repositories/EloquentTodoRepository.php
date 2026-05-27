<?php

namespace App\Repositories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;

class EloquentTodoRepository implements TodoRepositoryInterface
{
    public function getByUser(int $userId): Collection
    {
        return Todo::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findOrFail(int $id): Todo
    {
        return Todo::findOrFail($id);
    }

    public function create(array $data): Todo
    {
        return Todo::create($data);
    }

    public function update(Todo $todo, array $data): Todo
    {
        $todo->update($data);
        return $todo->fresh();
    }

    public function delete(Todo $todo): bool
    {
        return $todo->delete();
    }
}