@extends('layouts.app')

@section('content')
<div class="px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard</h1>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-4 text-center">
            <div class="text-2xl font-bold text-green-600">0</div>
            <div class="text-sm text-gray-600">Meals Today</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">0</div>
            <div class="text-sm text-gray-600">Workouts</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4 text-center">
            <div class="text-2xl font-bold text-purple-600">0g</div>
            <div class="text-sm text-gray-600">Protein</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
        <h3 class="text-lg font-semibold mb-3">Welcome to NutriQuest!</h3>
        <p class="text-gray-600">Start tracking your fitness journey by adding workouts and meals.</p>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <a href="{{ route('workouts') }}"
           class="bg-blue-100 text-blue-700 py-3 px-4 rounded-lg text-center font-medium">
            Log Workout
        </a>
        <a href="{{ route('meals') }}"
           class="bg-green-100 text-green-700 py-3 px-4 rounded-lg text-center font-medium">
            Log Meal
        </a>
    </div>
</div>
@endsection
