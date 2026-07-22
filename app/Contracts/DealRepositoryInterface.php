<?php

namespace App\Contracts;

use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

interface DealRepositoryInterface
{
    /**
     * Retrieve all deals.
     *
     * @return Collection<int, Deal>
     */
    public function all(): Collection;

    /**
     * Retrieve all deals for a given lead.
     *
     * @return Collection<int, Deal>
     */
    public function allForLead(Lead $lead): Collection;

    /**
     * Find a deal by its primary key.
     */
    public function find(int $id): Deal;

    /**
     * Create a new deal belonging to the given lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(Lead $lead, array $data): Deal;

    /**
     * Update an existing deal.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Deal $deal, array $data): Deal;

    /**
     * Update the status of a deal.
     */
    public function updateStatus(Deal $deal, string $status): Deal;

    /**
     * Delete a deal.
     */
    public function delete(Deal $deal): bool;
}
