@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-bold mb-6">Organizaciones</h1>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dominio</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Finanzas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($organizations as $org)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $org->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <a href="{{ route('organizations.show', $org) }}" class="text-blue-600 hover:underline">
                                        {{ $org->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($org->managerStaff)
                                        {{ $org->managerStaff->first_name }} {{ $org->managerStaff->last_name }}
                                    @else
                                        {{ $org->manager ?: '—' }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $org->status == 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $org->status_text }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $org->domain }}</td>

                                <!-- === COLUMNA FINANZAS === -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @php
                                        $fin = $org->financial_status;
                                    @endphp
                                    @if($org->financial_has_link)
                                        <a href="{{ $org->financial_url }}" class="px-2 py-1 text-xs rounded-full {{ $fin['badge'] }} hover:opacity-75 transition">
                                            {{ $fin['label'] }}
                                        </a>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full {{ $fin['badge'] }}">
                                            {{ $fin['label'] }}
                                        </span>
                                    @endif
                                </td>
                                <!-- === FIN COLUMNA FINANZAS === -->

                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('organizations.show', $org) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No hay organizaciones registradas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $organizations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
