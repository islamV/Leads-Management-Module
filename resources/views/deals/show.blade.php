<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Deal: {{ $deal->product_service }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('leads.deals.edit', [$lead, $deal]) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition ease-in-out duration-150">
                    Edit Deal
                </a>
                <a href="{{ route('leads.deals.actions.create', [$lead, $deal]) }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                    + Add Action
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="px-4 py-3 bg-green-100 border border-green-400 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Deal Details --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Deal Details</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Lead</dt>
                        <dd class="mt-1">
                            <a href="{{ route('leads.show', $lead) }}" class="text-indigo-600 hover:underline">{{ $lead->name }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Product / Service</dt>
                        <dd class="mt-1 text-gray-900">{{ $deal->product_service }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Budget</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">${{ number_format($deal->budget, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Status</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                @if($deal->status->value === 'won') bg-green-100 text-green-800
                                @elseif($deal->status->value === 'lost') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($deal->status->value) }}
                            </span>
                        </dd>
                    </div>
                    @if ($deal->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-gray-500 uppercase">Notes</dt>
                            <dd class="mt-1 text-gray-900 whitespace-pre-line">{{ $deal->notes }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Created</dt>
                        <dd class="mt-1 text-gray-600 text-sm">{{ $deal->created_at }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Actions --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Actions <span class="text-sm font-normal text-gray-500">({{ $deal->actions->count() }})</span>
                </h3>

                @if ($deal->actions->isEmpty())
                    <p class="text-gray-500">No actions yet.
                        <a href="{{ route('leads.deals.actions.create', [$lead, $deal]) }}" class="text-indigo-600 underline">Schedule one.</a>
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($deal->actions as $action)
                            <div class="border rounded-lg p-4 flex items-center justify-between">
                                <div>
                                    <span class="font-medium text-gray-800">{{ ucfirst($action->type->value) }}</span>
                                    <span class="mx-2 text-gray-400">·</span>
                                    <span class="text-sm text-gray-600">{{ $action->scheduled_at->format('d M Y, H:i') }}</span>
                                    @if ($action->notes)
                                        <p class="mt-1 text-sm text-gray-500">{{ Str::limit($action->notes, 80) }}</p>
                                    @endif
                                </div>
                                <div class="flex gap-2 text-sm">
                                    <a href="{{ route('leads.deals.actions.show', [$lead, $deal, $action]) }}" class="text-indigo-600 hover:underline">View</a>
                                    <a href="{{ route('leads.deals.actions.edit', [$lead, $deal, $action]) }}" class="text-yellow-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('leads.deals.actions.destroy', [$lead, $deal, $action]) }}" class="inline"
                                          onsubmit="return confirm('Delete this action?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <a href="{{ route('leads.show', $lead) }}" class="text-gray-600 hover:underline text-sm">← Back to Lead</a>
        </div>
    </div>
</x-app-layout>
