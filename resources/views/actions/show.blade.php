<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Action: {{ ucfirst($action->type->value) }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('leads.deals.actions.edit', [$lead, $deal, $action]) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition ease-in-out duration-150">
                    Edit
                </a>
                <form method="POST" action="{{ route('leads.deals.actions.destroy', [$lead, $deal, $action]) }}"
                      onsubmit="return confirm('Delete this action?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition ease-in-out duration-150">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="px-4 py-3 bg-green-100 border border-green-400 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Breadcrumb --}}
            <p class="text-sm text-gray-500">
                <a href="{{ route('leads.show', $lead) }}" class="text-indigo-600 hover:underline">{{ $lead->name }}</a>
                &rsaquo;
                <a href="{{ route('leads.deals.show', [$lead, $deal]) }}" class="text-indigo-600 hover:underline">{{ $deal->product_service }}</a>
                &rsaquo; Action
            </p>

            {{-- Action Details --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Action Details</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Type</dt>
                        <dd class="mt-1">
                            <span class="px-2 py-0.5 text-sm rounded-full font-medium bg-blue-100 text-blue-800">
                                {{ ucfirst($action->type->value) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Scheduled At</dt>
                        <dd class="mt-1 text-gray-900 font-semibold">{{ $action->scheduled_at->format('d M Y, H:i') }}</dd>
                    </div>
                    @if ($action->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-gray-500 uppercase">Notes</dt>
                            <dd class="mt-1 text-gray-900 whitespace-pre-line">{{ $action->notes }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase">Created</dt>
                        <dd class="mt-1 text-gray-600 text-sm">{{ $action->created_at }}</dd>
                    </div>
                </dl>
            </div>

            <a href="{{ route('leads.deals.show', [$lead, $deal]) }}" class="text-gray-600 hover:underline text-sm">← Back to Deal</a>
        </div>
    </div>
</x-app-layout>
