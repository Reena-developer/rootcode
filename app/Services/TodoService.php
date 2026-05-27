<?php

namespace App\Services;

use App\Models\Todo;
use App\Repositories\TodoRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class TodoService
{
    public function __construct(
        private readonly TodoRepositoryInterface $todoRepository,
    ) {}

    public function getForCurrentUser(): Collection
    {
        return $this->todoRepository->getByUser(Auth::id());
    }

    public function create(array $validated): Todo
    {
        return $this->todoRepository->create(
            array_merge($validated, ['user_id' => Auth::id()])
        );
    }

    public function update(int $id, array $validated): Todo
    {
        $todo = $this->todoRepository->findOrFail($id);
        $this->authorizeOwner($todo);

        return $this->todoRepository->update($todo, $validated);
    }

    public function delete(int $id): bool
    {
        $todo = $this->todoRepository->findOrFail($id);
        $this->authorizeOwner($todo);

        return $this->todoRepository->delete($todo);
    }

    public function findForCurrentUser(int $id): Todo
    {
        $todo = $this->todoRepository->findOrFail($id);
        $this->authorizeOwner($todo);

        return $todo;
    }

    private function authorizeOwner(Todo $todo): void
    {
        if ($todo->user_id !== Auth::id()) {
            throw new AuthorizationException('You do not own this todo.');
        }
    }
}