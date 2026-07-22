<?php

namespace App\Services;

use App\Contracts\ActionRepositoryInterface;
use App\Models\Action;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Collection;

class ActionService
{
    public function __construct(public ActionRepositoryInterface $actions) {}

    /**
     * Return all actions.
     *
     * @return Collection<int, Action>
     */
    public function listAll(): Collection
    {
        return $this->actions->all();
    }

    /**
     * Return all actions for the given deal.
     *
     * @return Collection<int, Action>
     */
    public function listForDeal(Deal $deal): Collection
    {
        return $this->actions->allForDeal($deal);
    }

    /**
     * Find an action by id.
     */
    public function findById(int $id): Action
    {
        return $this->actions->find($id);
    }

    /**
     * Create a new action. Enforces: an Action cannot exist without a Deal.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Deal $deal, array $data): Action
    {
        return $this->actions->create($deal, $data);
    }

    /**
     * Update an existing action.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Action $action, array $data): Action
    {
        return $this->actions->update($action, $data);
    }

    /**
     * Delete an action.
     */
    public function delete(Action $action): bool
    {
        return $this->actions->delete($action);
    }
}
