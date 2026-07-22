<?php

namespace App\Repositories;

use App\Contracts\DealRepositoryInterface;
use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class DealRepository implements DealRepositoryInterface
{
    /**
     * Retrieve all deals ordered by latest.
     *
     * @return Collection<int, Deal>
     */
    public function all(): Collection
    {
        return Deal::with('lead')->latest()->get();
    }

    /**
     * Retrieve all deals for a given lead.
     *
     * @return Collection<int, Deal>
     */
    public function allForLead(Lead $lead): Collection
    {
        return $lead->deals()->latest()->get();
    }

    /**
     * Find a deal by its primary key or fail.
     */
    public function find(int $id): Deal
    {
        return Deal::with('lead')->findOrFail($id);
    }

    /**
     * Create a new deal belonging to the given lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Lead $lead, array $data): Deal
    {
        return $lead->deals()->create($data);
    }

    /**
     * Update an existing deal.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Deal $deal, array $data): Deal
    {
        $deal->update($data);

        return $deal->fresh();
    }

    /**
     * Update the status of a deal.
     */
    public function updateStatus(Deal $deal, string $status): Deal
    {
        $deal->update(['status' => $status]);

        return $deal->fresh();
    }

    /**
     * Delete a deal.
     */
    public function delete(Deal $deal): bool
    {
        return (bool) $deal->delete();
    }
}
