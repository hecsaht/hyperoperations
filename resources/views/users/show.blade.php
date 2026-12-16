@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Detalle de Usuario</h1>

                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="font-medium text-gray-500">ID</dt>
                        <dd class="mt-1">{{ $user->id }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Nombre</dt>
                        <dd class="mt-1">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Email</dt>
                        <dd class="mt-1">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Roles</dt>
                        <dd class="mt-1">
                            @forelse($user->roles as $role)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $role->name }}</span>
                            @empty
                                <span class="text-gray-500">Sin roles</span>
                            @endforelse
                        </dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
