@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('budgets.show', $budget) }}" class="text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Set Category Limits</h1>
            <p class="text-gray-600">Define limits and alert thresholds for each category in {{ \Carbon\Carbon::createFromFormat('Y-m', $budget->month)->format('F Y') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('budgets.save-limits', $budget) }}" method="POST">
            @csrf

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Limit Amount ($)</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alert Threshold (%)</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($categories as $category)
                            @php
                                $limitValue = old("limits.{$category->id}.limit_amount", $existingLimits[$category->id] ?? null);
                                $thresholdValue = old("limits.{$category->id}.alert_threshold_percentage", $existingThresholds[$category->id] ?? 80);
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-800 flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $category->color ?? '#6B7280' }}"></span>
                                    {{ $category->name }}
                                    <input type="hidden" name="limits[{{ $category->id }}][category_id]" value="{{ $category->id }}">
                                </td>
                                <td class="px-4 py-3">
                                    <input
                                        type="number"
                                        name="limits[{{ $category->id }}][limit_amount]"
                                        value="{{ $limitValue }}"
                                        step="0.01"
                                        min="0.01"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error("limits.{$category->id}.limit_amount") border-red-500 @enderror"
                                        placeholder="0.00"
                                    >
                                    @error("limits.{$category->id}.limit_amount")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="px-4 py-3">
                                    <input
                                        type="number"
                                        name="limits[{{ $category->id }}][alert_threshold_percentage]"
                                        value="{{ $thresholdValue }}"
                                        step="1"
                                        min="1"
                                        max="100"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error("limits.{$category->id}.alert_threshold_percentage") border-red-500 @enderror"
                                        placeholder="80"
                                    >
                                    @error("limits.{$category->id}.alert_threshold_percentage")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                    No categories found. Create categories first to set limits.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex justify-between items-center mt-6">
                <div class="text-sm text-gray-600">
                    <p><i class="fas fa-info-circle mr-1"></i>Alert threshold will trigger a warning when spending reaches this percentage of the limit.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('budgets.show', $budget) }}" class="px-5 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Cancel</a>
                    <button type="submit" class="px-5 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-save mr-2"></i>Save Limits
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
