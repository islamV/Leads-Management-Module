<?php

namespace App\Repositories;

use App\Contracts\ActionRepositoryInterface;
use App\Models\Action;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Collection;

class ActionRepository implements ActionRepositoryInterface
{
    /**
     * Retrieve all actions ordered by latest.
     *
     * @return Collection<int, Action>
     */
    public function all(): Collection
    {
        return Action::with('deal.lead')->latest()->get();
    }

    /**
     * Retrieve all actions for a given deal.
     *
     * @return Collection<int, Action>
     */
    public function allForDeal(Deal $deal): Collection
    {
        return $deal->actions()->latest()->get();
    }

    /**
     * Find an action by its primary key or fail.
     */
    public function find(int $id): Action
    {
        return Action::with('deal.lead')->findOrFail($id);
    }

    /**
     * Create a new action belonging to the given deal.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Deal $deal, array $data): Action
    {
        return $deal->actions()->create($data);
    }

    /**
     * Update an existing action.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Action $action, array $data): Action
    {
        $action->update($data);

        return $action->fresh();
    }

    /**
     * Delete an action.
     */
    public function delete(Action $action): bool
    {
        return (bool) $action->delete();
    }
}
