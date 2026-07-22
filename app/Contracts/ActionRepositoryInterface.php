<?php

namespace App\Contracts;

use App\Models\Action;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Collection;

interface ActionRepositoryInterface
{
    /**
     * Retrieve all actions.
     *
     * @return Collection<int, Action>
     */
    public function all(): Collection;

    /**
     * Retrieve all actions for a given deal.
     *
     * @return Collection<int, Action>
     */
    public function allForDeal(Deal $deal): Collection;

    /**
     * Find an action by its primary key.
     */
    public function find(int $id): Action;

    /**
     * Create a new action belonging to the given deal.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Deal $deal, array $data): Action;

    /**
     * Update an existing action.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Action $action, array $data): Action;

    /**
     * Delete an action.
     */
    public function delete(Action $action): bool;
}
