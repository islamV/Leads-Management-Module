<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Deals') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($deals->isEmpty())
                        <p class="text-gray-500">No deals found.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lead</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product / Service</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Budget</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($deals as $deal)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                            <a href="{{ route('leads.show', $deal->lead) }}" class="text-indigo-600 hover:underline">{{ $deal->lead->name }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                            <a href="{{ route('leads.deals.show', [$deal->lead, $deal]) }}" class="text-indigo-600 hover:underline">{{ $deal->product_service }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600">${{ number_format($deal->budget, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-0.5 text-xs rounded-full font-medium
                                                @if($deal->status->value === 'won') bg-green-100 text-green-800
                                                @elseif($deal->status->value === 'lost') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ ucfirst($deal->status->value) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-2">
                                                <form method="POST" action="{{ route('leads.deals.status', [$deal->lead, $deal]) }}" class="flex items-center gap-1">
                                                    @csrf @method('PATCH')
                                                    <select name="status" class="text-xs border border-gray-300 rounded px-1 py-0.5">
                                                        @foreach (App\Enums\DealStatus::cases() as $s)
                                                            <option value="{{ $s->value }}" @selected($deal->status === $s)>{{ ucfirst($s->value) }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="text-indigo-600 hover:underline text-xs font-medium">Change</button>
                                                </form>
                                                <a href="{{ route('leads.deals.edit', [$deal->lead, $deal]) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                                                <form method="POST" action="{{ route('leads.deals.destroy', [$deal->lead, $deal]) }}" class="inline"
                                                      onsubmit="return confirm('Delete this deal?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
