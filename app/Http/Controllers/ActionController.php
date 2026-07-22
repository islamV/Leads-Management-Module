<?php

namespace App\Http\Controllers;

use App\Enums\ActionType;
use App\Http\Requests\StoreActionRequest;
use App\Http\Requests\UpdateActionRequest;
use App\Models\Action;
use App\Models\Deal;
use App\Models\Lead;
use App\Services\ActionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActionController extends Controller
{
    public function __construct(public ActionService $actionService) {}

    public function index(): View
    {
        $actions = $this->actionService->listAll();

        return view('actions.index', compact('actions'));
    }

    public function create(Lead $lead, Deal $deal): View
    {
        $types = ActionType::cases();

        return view('actions.create', compact('lead', 'deal', 'types'));
    }

    public function store(StoreActionRequest $request, Lead $lead, Deal $deal): RedirectResponse
    {
        $this->actionService->create($deal, $request->validated());

        return redirect()->route('leads.deals.show', [$lead, $deal])
            ->with('success', 'Action created successfully.');
    }

    public function show(Lead $lead, Deal $deal, Action $action): View
    {
        return view('actions.show', compact('lead', 'deal', 'action'));
    }

    public function edit(Lead $lead, Deal $deal, Action $action): View
    {
        $types = ActionType::cases();

        return view('actions.edit', compact('lead', 'deal', 'action', 'types'));
    }

    public function update(UpdateActionRequest $request, Lead $lead, Deal $deal, Action $action): RedirectResponse
    {
        $this->actionService->update($action, $request->validated());

        return redirect()->route('leads.deals.actions.show', [$lead, $deal, $action])
            ->with('success', 'Action updated successfully.');
    }

    public function destroy(Lead $lead, Deal $deal, Action $action): RedirectResponse
    {
        $this->actionService->delete($action);

        return redirect()->route('leads.deals.show', [$lead, $deal])
            ->with('success', 'Action deleted successfully.');
    }
}
