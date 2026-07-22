<?php

namespace App\Contracts;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

interface LeadRepositoryInterface
{
    /**
     * Retrieve all leads.
     *
     * @return Collection<int, Lead>
     */
    public function all(): Collection;

    /**
     * Find a lead by its primary key.
     */
    public function find(int $id): Lead;

    /**
     * Create a new lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Lead;

    /**
     * Update an existing lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Lead $lead, array $data): Lead;

    /**
     * Delete a lead.
     */
    public function delete(Lead $lead): bool;
}
