<?php

namespace App\Http\Controllers;

use App\Enums\DealStatus;
use App\Http\Requests\StoreDealRequest;
use App\Http\Requests\UpdateDealRequest;
use App\Models\Deal;
use App\Models\Lead;
use App\Services\DealService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DealController extends Controller
{
    public function __construct(public DealService $dealService) {}

    public function index(): View
    {
        $deals = $this->dealService->listAll();

        return view('deals.index', compact('deals'));
    }

    public function create(Lead $lead): View
    {
        $statuses = DealStatus::cases();

        return view('deals.create', compact('lead', 'statuses'));
    }

    public function store(StoreDealRequest $request, Lead $lead): RedirectResponse
    {
        $this->dealService->create($lead, $request->validated());

        return redirect()->route('leads.show', $lead)
            ->with('success', 'Deal created successfully.');
    }

    public function show(Lead $lead, Deal $deal): View
    {
        $deal->load('actions');

        return view('deals.show', compact('lead', 'deal'));
    }

    public function edit(Lead $lead, Deal $deal): View
    {
        $statuses = DealStatus::cases();

        return view('deals.edit', compact('lead', 'deal', 'statuses'));
    }

    public function update(UpdateDealRequest $request, Lead $lead, Deal $deal): RedirectResponse
    {
        $this->dealService->update($deal, $request->validated());

        return redirect()->route('leads.deals.show', [$lead, $deal])
            ->with('success', 'Deal updated successfully.');
    }

    public function updateStatus(Request $request, Lead $lead, Deal $deal): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(DealStatus::class)],
        ]);

        $this->dealService->updateStatus($deal, $validated['status']);

        return redirect()->back()
            ->with('success', 'Deal status updated successfully.');
    }

    public function destroy(Lead $lead, Deal $deal): RedirectResponse
    {
        $this->dealService->delete($deal);

        return redirect()->route('leads.show', $lead)
            ->with('success', 'Deal deleted successfully.');
    }
}
