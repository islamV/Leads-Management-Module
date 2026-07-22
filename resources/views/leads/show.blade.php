<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lead: {{ $lead->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('leads.edit', $lead) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition ease-in-out duration-150">
                    Edit Lead
                </a>
                <a href="{{ route('leads.deals.create', $lead) }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                    + Add Deal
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

            {{-- Lead Details --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Lead Details</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                        <dd class="mt-1 text-gray-900">{{ $lead->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Email</dt>
                        <dd class="mt-1 text-gray-900">{{ $lead->email ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Phone</dt>
                        <dd class="mt-1 text-gray-900">{{ $lead->phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Address</dt>
                        <dd class="mt-1 text-gray-900">{{ $lead->address ?? '—' }}</dd>
                    </div>
                    @if ($lead->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-gray-500 uppercase">Notes</dt>
                            <dd class="mt-1 text-gray-900 whitespace-pre-line">{{ $lead->notes }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Created</dt>
                        <dd class="mt-1 text-gray-600 text-sm">{{ $lead->created_at }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Deals --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Deals <span class="text-sm font-normal text-gray-500">({{ $lead->deals->count() }})</span>
                </h3>

                @if ($lead->deals->isEmpty())
                    <p class="text-gray-500">No deals yet.
                        <a href="{{ route('leads.deals.create', $lead) }}" class="text-indigo-600 underline">Add one.</a>
                    </p>
                @else
                    <div class="space-y-4">
                        @foreach ($lead->deals as $deal)
                            <div class="border rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <a href="{{ route('leads.deals.show', [$lead, $deal]) }}" class="font-semibold text-indigo-600 hover:underline">
                                            {{ $deal->product_service }}
                                        </a>
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full font-medium
                                            @if($deal->status->value === 'won') bg-green-100 text-green-800
                                            @elseif($deal->status->value === 'lost') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($deal->status->value) }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-semibold text-gray-700">${{ number_format($deal->budget, 2) }}</div>
                                </div>
                                <div class="text-xs text-gray-500 mb-3">
                                    {{ $deal->actions->count() }} action(s)
                                </div>
                                <div class="flex gap-2 text-sm">
                                    <a href="{{ route('leads.deals.edit', [$lead, $deal]) }}" class="text-yellow-600 hover:underline">Edit</a>
                                    <a href="{{ route('leads.deals.actions.create', [$lead, $deal]) }}" class="text-indigo-600 hover:underline">+ Action</a>
                                    <form method="POST" action="{{ route('leads.deals.destroy', [$lead, $deal]) }}" class="inline"
                                          onsubmit="return confirm('Delete this deal and all its actions?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex gap-2">
                <a href="{{ route('leads.index') }}" class="text-gray-600 hover:underline text-sm">← Back to Leads</a>
            </div>
        </div>
    </div>
</x-app-layout>
