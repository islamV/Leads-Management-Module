<?php

namespace App\Repositories;

use App\Contracts\LeadRepositoryInterface;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class LeadRepository implements LeadRepositoryInterface
{
    /**
     * Retrieve all leads ordered by latest.
     *
     * @return Collection<int, Lead>
     */
    public function all(): Collection
    {
        return Lead::latest()->get();
    }

    /**
     * Find a lead by its primary key or fail.
     */
    public function find(int $id): Lead
    {
        return Lead::findOrFail($id);
    }

    /**
     * Create a new lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Lead
    {
        return Lead::create($data);
    }

    /**
     * Update an existing lead.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Lead $lead, array $data): Lead
    {
        $lead->update($data);

        return $lead->fresh();
    }

    /**
     * Delete a lead.
     */
    public function delete(Lead $lead): bool
    {
        return (bool) $lead->delete();
    }
}
