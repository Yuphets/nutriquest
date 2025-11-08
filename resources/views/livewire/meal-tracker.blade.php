@extends('layouts.app')

@section('content')
<div class="px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Meals</h1>
        <button class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium">
            + Add Meal
        </button>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4">
        <p class="text-gray-600 text-center py-8">No meals logged yet. Start by adding your first meal!</p>
    </div>
</div>
@endsection
