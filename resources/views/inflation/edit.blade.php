@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">Editar Índice de Inflación</h2>

                <form method="POST" action="{{ route('inflation.update', $inflation) }}">
                    @csrf @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Año</label>
                            <input type="number" name="year" value="{{ old('year', $inflation->year) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" disabled>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mes</label>
                            <input type="text" value="{{ \Carbon\Carbon::createFromDate($inflation->year, $inflation->month, 1)->translatedFormat('F') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" disabled>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Índice (%)</label>
                            <input type="number" step="0.01" name="rate" value="{{ old('rate', $inflation->rate) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500" required>
                            @error('rate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fuente</label>
                            <input type="text" name="source" value="{{ old('source', $inflation->source) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500">
                            @error('source') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Actualizar</button>
                        <a href="{{ route('inflation.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
