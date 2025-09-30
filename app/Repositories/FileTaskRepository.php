<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;

class FileTaskRepository implements TaskRepositoryInterface
{
    private string $filePath;

    public function __construct()
    {
        $this->filePath = 'private/tasks.json';
        $this->initializeFile();
    }

    private function initializeFile(): void
    {
        if (!Storage::exists($this->filePath)) {
            Storage::put($this->filePath, json_encode([]));
        }
    }

    public function all(): array
    {
        return json_decode(Storage::get($this->filePath), true) ?? [];
    }

    public function find(int $id): ?array
    {
        $tasks = $this->all();
        foreach ($tasks as $task) {
            if ((int)$task['id'] === $id) {
            return $task;
            }
        }
        return null;
    }

    public function create(array $data): array
    {
        $tasks = $this->all();
        $newId = count($tasks) > 0 ? max(array_column($tasks, 'id')) + 1 : 1;
        $newTask = [
            'id' => $newId,
            'title' => $data['title'],
            'completed' => $data['completed'] ?? false,
        ];
        $tasks[] = $newTask;
        Storage::put($this->filePath, json_encode($tasks));
        return $newTask;
    }

    public function update(int $id, array $data): ?array
    {
        $tasks = $this->all();
        foreach ($tasks as &$task) {
             if ((int)$task['id'] === $id) {
            $task['title'] = $data['title'] ?? $task['title'];
            $task['completed'] = $data['completed'] ?? $task['completed'];
            Storage::put($this->filePath, json_encode($tasks));
            return $task;
        }
    }
    return null;
}

    public function delete(int $id): bool
{
    $tasks = $this->all();
    $newTasks = array_filter($tasks, fn($task) => (int)$task['id'] !== $id);
    if (count($tasks) !== count($newTasks)) {
        Storage::put($this->filePath, json_encode(array_values($newTasks)));
        return true;
    }
    return false;
}
}