<?php

namespace App\Services;

use App\Contracts\DealRepositoryInterface;
use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class DealService
{
    public function __construct(public DealRepositoryInterface $deals) {}

    /**
     * Return all deals.
     *
     * @return Collection<int, Deal>
     */
    public function listAll(): Collection
    {
        return $this->deals->all();
    }

    /**
     * Return all deals for the given lead.
     *
     * @return Collection<int, Deal>
     */
    public function listForLead(Lead $lead): Collection
    {
        return $this->deals->allForLead($lead);
    }

    /**
     * Find a deal by id.
     */
    public function findById(int $id): Deal
    {
        return $this->deals->find($id);
    }

    /**
     * Create a new deal. Enforces: a Deal cannot exist without a Lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Lead $lead, array $data): Deal
    {
        return $this->deals->create($lead, $data);
    }

    /**
     * Update an existing deal.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Deal $deal, array $data): Deal
    {
        return $this->deals->update($deal, $data);
    }

    /**
     * Update the status of a deal.
     */
    public function updateStatus(Deal $deal, string $status): Deal
    {
        return $this->deals->updateStatus($deal, $status);
    }

    /**
     * Delete a deal and its cascaded actions.
     */
    public function delete(Deal $deal): bool
    {
        return $this->deals->delete($deal);
    }
}
