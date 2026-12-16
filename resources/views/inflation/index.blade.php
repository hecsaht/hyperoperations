@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                <!-- Encabezado -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4">
                    <h2 class="text-2xl font-bold text-gray-800">Inflación</h2>
                    @can('create inflation')
                        <a href="{{ route('inflation.create') }}" class="mt-2 sm:mt-0 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Nuevo Índice
                        </a>
                    @endcan
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">{{ session('error') }}</div>
                @endif

                <!-- ======= TABLA DE ÍNDICES POR AÑO ======= -->
                <div class="mb-8">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-700">Índices del año {{ $year }}</h3>
                        
                        <!-- Navegador de años -->
                        <div class="flex items-center space-x-2 mt-2 sm:mt-0">
                            <a href="{{ route('inflation.index', ['year' => $year - 1] + request()->except('year')) }}" 
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-1 px-3 rounded text-sm">
                                &larr; {{ $year - 1 }}
                            </a>
                            <span class="text-sm font-medium text-gray-700 px-2">{{ $year }}</span>
                            <a href="{{ route('inflation.index', ['year' => $year + 1] + request()->except('year')) }}" 
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-1 px-3 rounded text-sm">
                                {{ $year + 1 }} &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mes</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Año</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Índice (%)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fuente</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($months as $key => $data)
                                <tr>
                                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::createFromDate($data['year'], $data['month'], 1)->translatedFormat('F') }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $data['year'] }}</td>
                                    <td class="px-6 py-4 text-sm font-medium">
                                        @if($data['exists'])
                                            <span class="text-green-700">{{ number_format($data['rate'], 2) }}%</span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">{{ $data['source'] ?? '—' }}</td>
                                    <td class="px-6 py-4 text-sm space-x-2">
                                        @if($data['exists'])
                                            @can('edit inflation')
                                                <a href="{{ route('inflation.edit', $data['id']) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                            @endcan
                                            @can('delete inflation')
                                                <form action="{{ route('inflation.destroy', $data['id']) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" onclick="return confirm('¿Eliminar este índice?')" class="text-red-600 hover:text-red-900">Eliminar</button>
                                                </form>
                                            @endcan
                                        @else
                                            @can('create inflation')
                                                <a href="{{ route('inflation.create', ['year' => $data['year'], 'month' => $data['month']]) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                                    Agregar
                                                </a>
                                            @else
                                                <span class="text-gray-400">Sin dato</span>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No hay índices cargados.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ======= CALCULADORA DE INFLACIÓN ACUMULADA ======= -->
                <div class="mt-8 border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-3">Calcular inflación acumulada</h3>
                    <form method="GET" action="{{ route('inflation.index') }}" class="mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fecha inicio</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fecha fin</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                            </div>
                            <div class="flex items-end space-x-2">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Calcular</button>
                                <a href="{{ route('inflation.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Limpiar</a>
                            </div>
                        </div>
                        <!-- Mantener el año seleccionado en el filtro -->
                        <input type="hidden" name="year" value="{{ $year }}">
                    </form>

                    @if($accumulated)
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <div class="text-sm text-gray-600 font-medium">Período</div>
                                    <div class="text-lg font-semibold">{{ $accumulated['start']->format('d/m/Y') }} - {{ $accumulated['end']->format('d/m/Y') }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-600 font-medium">Meses incluidos</div>
                                    <div class="text-lg font-semibold">{{ $accumulated['count'] }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-600 font-medium">Inflación acumulada</div>
                                    <div class="text-2xl font-bold text-blue-800">{{ number_format($accumulated['percentage'], 2) }}%</div>
                                    <div class="text-xs text-gray-500">Factor: {{ number_format($accumulated['factor'], 4) }}</div>
                                </div>
                            </div>
                        </div>
                    @elseif(request()->has('start_date') && request()->has('end_date'))
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 text-yellow-800">
                            No hay índices en el rango seleccionado.
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
