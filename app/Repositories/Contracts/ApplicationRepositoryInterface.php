<?php

namespace App\Repositories\Contracts;

use App\Models\Application;
use Illuminate\Support\Collection;

interface ApplicationRepositoryInterface
{
    /**
     * Create a new application
     *
     * @param array $data
     * @return Application
     */
    public function create(array $data): Application;

    /**
     * Get all applications for a specific user
     *
     * @param int $userId
     * @return Collection
     */
    public function getUserApplications(int $userId): Collection;

    /**
     * Find application by ID
     *
     * @param int $id
     * @return Application|null
     */
    public function find(int $id): ?Application;

    /**
     * Get all applications
     *
     * @return Collection
     */
    public function all(): Collection;
}
