<?php

namespace App\Services;

use App\Contracts\LeadRepositoryInterface;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class LeadService
{
    public function __construct(public LeadRepositoryInterface $leads) {}

    /**
     * Return all leads.
     *
     * @return Collection<int, Lead>
     */
    public function listAll(): Collection
    {
        return $this->leads->all();
    }

    /**
     * Find a lead by id.
     */
    public function findById(int $id): Lead
    {
        return $this->leads->find($id);
    }

    /**
     * Create a new lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Lead
    {
        return $this->leads->create($data);
    }

    /**
     * Update an existing lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Lead $lead, array $data): Lead
    {
        return $this->leads->update($lead, $data);
    }

    /**
     * Delete a lead and its cascaded deals/actions.
     */
    public function delete(Lead $lead): bool
    {
        return $this->leads->delete($lead);
    }
}
