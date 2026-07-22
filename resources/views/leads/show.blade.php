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
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product / Service</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Budget</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($lead->deals as $deal)
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <a href="{{ route('leads.deals.show', [$lead, $deal]) }}" class="font-medium text-indigo-600 hover:underline">
                                            {{ $deal->product_service }}
                                        </a>
                                        <div class="text-xs text-gray-500">{{ $deal->actions->count() }} action(s)</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap font-semibold text-gray-700">${{ number_format($deal->budget, 2) }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm space-x-2">
                                        <a href="{{ route('leads.deals.edit', [$lead, $deal]) }}" class="text-yellow-600 hover:underline">Edit</a>
                                        <a href="{{ route('leads.deals.actions.create', [$lead, $deal]) }}" class="text-indigo-600 hover:underline">+ Action</a>
                                        <form method="POST" action="{{ route('leads.deals.destroy', [$lead, $deal]) }}" class="inline"
                                              onsubmit="return confirm('Delete this deal and all its actions?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                            @if($deal->status->value === 'won') bg-green-100 text-green-800
                                            @elseif($deal->status->value === 'lost') bg-red-100 text-red-800
                                            @else bg-yellow-100 text-yellow-800 @endif">
                                            {{ ucfirst($deal->status->value) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm">
                                        <form method="POST" action="{{ route('leads.deals.status', [$lead, $deal]) }}" class="flex items-center gap-1">
                                            @csrf @method('PATCH')
                                            <select name="status" class="text-xs border border-gray-300 rounded px-1 py-0.5">
                                                @foreach (App\Enums\DealStatus::cases() as $s)
                                                    <option value="{{ $s->value }}" @selected($deal->status === $s)>{{ ucfirst($s->value) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="text-indigo-600 hover:underline text-xs font-medium">Change</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="flex gap-2">
                <a href="{{ route('leads.index') }}" class="text-gray-600 hover:underline text-sm">← Back to Leads</a>
            </div>
        </div>
    </div>
</x-app-layout>
