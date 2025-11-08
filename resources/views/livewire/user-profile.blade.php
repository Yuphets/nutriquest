@extends('layouts.app')

@section('content')
<div class="relative">
    <button class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
        <div class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center">
            <span class="text-white font-medium text-sm">
                @if($user)
                    {{ strtoupper(substr($user->username, 0, 1)) }}
                @else
                    U
                @endif
            </span>
        </div>
    </button>
</div>
@endsection
