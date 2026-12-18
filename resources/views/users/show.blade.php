@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-semibold text-gray-900 mb-4">Detalle de Usuario</h1>

    <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">
        <div>
            <span class="block text-sm font-medium text-gray-500">ID</span>
            <span class="block text-lg text-gray-900">{{ $user->id }}</span>
        </div>

        <div>
            <span class="block text-sm font-medium text-gray-500">Nombre</span>
            <span class="block text-lg text-gray-900">{{ $user->name }}</span>
        </div>

        <div>
            <span class="block text-sm font-medium text-gray-500">Email</span>
            <span class="block text-lg text-gray-900">{{ $user->email }}</span>
        </div>

        <div>
            <span class="block text-sm font-medium text-gray-500">Staff vinculado</span>
            <span class="block text-lg text-gray-900">
                @if($user->staff)
                    {{ $user->staff->username }} - {{ $user->staff->full_name }}
                @else
                    Sin vínculo
                @endif
            </span>
        </div>

        <div>
            <span class="block text-sm font-medium text-gray-500">Roles</span>
            <div class="mt-1 flex flex-wrap gap-1">
                @forelse($user->roles as $role)
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-gray-100 text-xs">{{ $role->name }}</span>
                @empty
                    <span class="text-sm text-gray-500">Sin roles</span>
                @endforelse
            </div>
        </div>

        <div class="pt-4">
            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md">Volver</a>
        </div>
    </div>
</div>
@endsection
