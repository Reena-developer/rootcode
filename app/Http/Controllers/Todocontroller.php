<?php

namespace App\Http\Controllers;

use App\DataTables\TodoDataTable;
use App\Http\Requests\TodoRequest;
use App\Services\TodoService;
use Illuminate\Http\JsonResponse;

class TodoController extends Controller
{
    public function __construct(
        private readonly TodoService $todoService,
    ) {}

    public function index(TodoDataTable $dataTable)
    {
        return $dataTable->render('todos.index');
    }

    public function store(TodoRequest $request): JsonResponse
    {
        $todo = $this->todoService->create($request->validated());

        return response()->json($todo, 201);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(
            $this->todoService->findForCurrentUser($id)
        );
    }

    public function update(TodoRequest $request, int $id): JsonResponse
    {
        $todo = $this->todoService->update($id, $request->validated());

        return response()->json($todo);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->todoService->delete($id);

        return response()->json(['message' => 'Todo deleted.']);
    }
}