<?php

namespace App\Repositories;

use App\Models\Application;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Support\Collection;

class ApplicationRepository implements ApplicationRepositoryInterface
{
    /**
     * Create a new application
     *
     * @param array $data
     * @return Application
     */
    public function create(array $data): Application
    {
        return Application::create($data);
    }

    /**
     * Get all applications for a specific user
     *
     * @param int $userId
     * @return Collection
     */
    public function getUserApplications(int $userId): Collection
    {
        return Application::where('user_id', $userId)
            ->with('user')
            ->latest()
            ->get();
    }

    /**
     * Find application by ID
     *
     * @param int $id
     * @return Application|null
     */
    public function find(int $id): ?Application
    {
        return Application::with('user')->find($id);
    }

    /**
     * Get all applications
     *
     * @return Collection
     */
    public function all(): Collection
    {
        return Application::with('user')->latest()->get();
    }
}
