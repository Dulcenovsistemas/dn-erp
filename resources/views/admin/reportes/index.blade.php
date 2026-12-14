
@extends('layouts.admin.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6 space-y-8">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Reportes y estadísticas
            </h1>
            <p class="text-gray-400 text-sm mt-1">
                Análisis de pedidos, productos y sabores por zona.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-gray-400">
            <span class="w-2 h-2 rounded-full bg-green-500"></span>
            Pedidos enviados
        </div>
    </div>

    {{-- FILTROS --}}
    <section class="bg-gray-900 border border-gray-800 rounded-2xl p-5">

        <form method="GET" action="{{ route('admin.reportes.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-gray-400 text-sm mb-2">
                    Mes
                </label>

                <select name="mes"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5">
                    @foreach(range(1, 12) as $numero)
                        <option value="{{ $numero }}"
                            {{ $mes == $numero ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($numero)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-400 text-sm mb-2">
                    Año
                </label>

                <select name="anio"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5">

                    @foreach(range(now()->year - 3, now()->year) as $numero)
                        <option value="{{ $numero }}"
                            {{ $anio == $numero ? 'selected' : '' }}>
                            {{ $numero }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-400 text-sm mb-2">
                    Zona
                </label>

                <select name="zona"
                    class="w-full bg-gray-800 border border-gray-700 text-white rounded-lg px-4 py-2.5">

                    <option value="">Todas las zonas</option>

                    @foreach($listaZonas as $zona)
                        <option value="{{ $zona->id }}"
                            {{ $zonaId == $zona->id ? 'selected' : '' }}>
                            {{ $zona->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3 flex justify-end gap-2">
                <a href="{{ route('admin.reportes.index') }}"
                   class="px-5 py-2.5 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700">
                    Limpiar
                </a>

                <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">
                    <i class="fas fa-filter mr-2"></i>
                    Aplicar filtros
                </button>
            </div>

        </form>

    </section>

    {{-- INDICADORES --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <p class="text-gray-400 text-sm">Pedidos enviados</p>
                <i class="fas fa-clipboard-list text-indigo-400 text-xl"></i>
            </div>

            <p class="text-white text-3xl font-bold mt-3">
                {{ number_format($totalPedidos) }}
            </p>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <p class="text-gray-400 text-sm">Total de pasteles</p>
                <i class="fas fa-birthday-cake text-pink-400 text-xl"></i>
            </div>

            <p class="text-white text-3xl font-bold mt-3">
                {{ number_format($totalPasteles) }}
            </p>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <p class="text-gray-400 text-sm">Producto más solicitado</p>
                <i class="fas fa-trophy text-yellow-400 text-xl"></i>
            </div>

            <p class="text-white text-xl font-bold mt-3">
                {{ $productos->first()?->producto?->nombre ?? 'Sin datos' }}
            </p>

            <p class="text-gray-500 text-xs mt-1">
                {{ number_format($productos->first()?->total ?? 0) }} unidades
            </p>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
            <div class="flex justify-between items-center">
                <p class="text-gray-400 text-sm">Sabor más solicitado</p>
                <i class="fas fa-star text-orange-400 text-xl"></i>
            </div>

            <p class="text-white text-xl font-bold mt-3">
                {{ $sabores->first()?->variante?->nombre ?? 'Sin datos' }}
            </p>

            <p class="text-gray-500 text-xs mt-1">
                {{ number_format($sabores->first()?->total ?? 0) }} unidades
            </p>
        </div>

    </section>

    {{-- PRODUCTOS --}}
    <section class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-gray-800">
            <h2 class="text-white font-semibold text-lg">
                Productos más solicitados
            </h2>
            <p class="text-gray-400 text-sm mt-1">
                Ranking de pasteles por unidades solicitadas.
            </p>
        </div>

        <div class="divide-y divide-gray-800">

            @forelse($productos as $index => $producto)

                <div class="flex items-center justify-between gap-4 px-5 py-4">

                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-300 text-sm font-bold">
                            {{ $index + 1 }}
                        </span>

                        <span class="text-white font-medium">
                            {{ $producto->producto?->nombre ?? 'Producto eliminado' }}
                        </span>
                    </div>

                    <span class="text-white font-bold">
                        {{ number_format($producto->total) }} unidades
                    </span>

                </div>

            @empty

                <div class="p-6 text-center text-gray-400">
                    No hay productos registrados en este periodo.
                </div>

            @endforelse

        </div>

    </section>

    {{-- SABORES --}}
    <section class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-gray-800">
            <h2 class="text-white font-semibold text-lg">
                Sabores más solicitados
            </h2>
            <p class="text-gray-400 text-sm mt-1">
                Ranking de variantes por unidades solicitadas.
            </p>
        </div>

        <div class="divide-y divide-gray-800">

            @forelse($sabores as $index => $sabor)

                <div class="flex items-center justify-between gap-4 px-5 py-4">

                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-300 text-sm font-bold">
                            {{ $index + 1 }}
                        </span>

                        <div>
                            <p class="text-white font-medium">
                                {{ $sabor->variante?->nombre ?? 'Variante eliminada' }}
                            </p>

                            <p class="text-gray-500 text-xs">
                                {{ $sabor->variante?->producto?->nombre ?? '' }}
                            </p>
                        </div>
                    </div>

                    <span class="text-white font-bold">
                        {{ number_format($sabor->total) }} unidades
                    </span>

                </div>

            @empty

                <div class="p-6 text-center text-gray-400">
                    No hay sabores registrados en este periodo.
                </div>

            @endforelse

        </div>

    </section>

    {{-- PEDIDOS POR ZONA --}}
    <section class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-gray-800">
            <h2 class="text-white font-semibold text-lg">
                Pedidos por zona
            </h2>

            <p class="text-gray-400 text-sm mt-1">
                Distribución de pedidos enviados.
            </p>
        </div>

        <div class="divide-y divide-gray-800">

            @forelse($zonas as $zona)

                <div class="flex items-center justify-between px-5 py-4">

                    <span class="text-white font-medium">
                        {{ $zona->nombre }}
                    </span>

                    <span class="text-white font-bold">
                        {{ number_format($zona->total_pedidos) }} pedidos
                    </span>

                </div>

            @empty

                <div class="p-6 text-center text-gray-400">
                    No hay zonas disponibles.
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
