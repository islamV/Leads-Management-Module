<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Action
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <p class="text-sm text-gray-500 mb-4">
                    Lead: <a href="{{ route('leads.show', $lead) }}" class="text-indigo-600 hover:underline">{{ $lead->name }}</a>
                    &rsaquo;
                    Deal: <a href="{{ route('leads.deals.show', [$lead, $deal]) }}" class="text-indigo-600 hover:underline">{{ $deal->product_service }}</a>
                </p>

                <form method="POST" action="{{ route('leads.deals.actions.update', [$lead, $deal, $action]) }}">
                    @csrf
                    @method('PUT')

                    {{-- Type --}}
                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700">Type <span class="text-red-500">*</span></label>
                        <select id="type" name="type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('type') border-red-500 @enderror">
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" @selected(old('type', $action->type->value) === $type->value)>
                                    {{ ucfirst($type->value) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Scheduled At --}}
                    <div class="mb-4">
                        <label for="scheduled_at" class="block text-sm font-medium text-gray-700">Scheduled At <span class="text-red-500">*</span></label>
                        <input type="datetime-local" id="scheduled_at" name="scheduled_at"
                               value="{{ old('scheduled_at', $action->scheduled_at->format('Y-m-d\TH:i')) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('scheduled_at') border-red-500 @enderror">
                        @error('scheduled_at') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('notes') border-red-500 @enderror">{{ old('notes', $action->notes) }}</textarea>
                        @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                            Update Action
                        </button>
                        <a href="{{ route('leads.deals.actions.show', [$lead, $deal, $action]) }}" class="text-gray-600 hover:underline text-sm">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
