<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Actions') }}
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
                    @if ($actions->isEmpty())
                        <p class="text-gray-500">No actions found.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lead</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Scheduled At</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($actions as $action)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                            <a href="{{ route('leads.show', $action->deal->lead) }}" class="text-indigo-600 hover:underline">{{ $action->deal->lead->name }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                            <a href="{{ route('leads.deals.show', [$action->deal->lead, $action->deal]) }}" class="text-indigo-600 hover:underline">{{ $action->deal->product_service }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-0.5 text-xs rounded-full font-medium bg-blue-100 text-blue-800">
                                                {{ ucfirst($action->type->value) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 text-sm">{{ $action->scheduled_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                            <a href="{{ route('leads.deals.actions.show', [$action->deal->lead, $action->deal, $action]) }}" class="text-indigo-600 hover:underline">View</a>
                                            <a href="{{ route('leads.deals.actions.edit', [$action->deal->lead, $action->deal, $action]) }}" class="text-yellow-600 hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('leads.deals.actions.destroy', [$action->deal->lead, $action->deal, $action]) }}" class="inline"
                                                  onsubmit="return confirm('Delete this action?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                            </form>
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
