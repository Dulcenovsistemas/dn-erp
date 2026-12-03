
@extends('layouts.admin.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 space-y-8">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Metas de producción
            </h1>
            <p class="text-gray-400 text-sm mt-1">
                Consulta el cumplimiento de tus metas semanales y mensuales.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-gray-400">
            <span class="w-2 h-2 rounded-full bg-green-500"></span>
            Información de pedidos procesados
        </div>
    </div>


    {{-- ========================= --}}
    {{-- METAS SEMANALES --}}
    {{-- ========================= --}}

    <section class="space-y-5">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-white">
                    Metas semanales
                </h2>
                <p class="text-sm text-gray-400">
                    Producción por zona comparada con el mínimo y máximo.
                </p>
            </div>

            {{-- SELECTOR DE SEMANA --}}
            <form method="GET" action="{{ route('admin.metas.index') }}">
                <input type="hidden" name="mes" value="{{ $mes }}">

                <select
                    name="pedido_global_id"
                    onchange="this.form.submit()"
                    class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500"
                >
                    @forelse($semanas as $semana)
                        <option
                            value="{{ $semana->id }}"
                            {{ $pedidoGlobal && $pedidoGlobal->id == $semana->id ? 'selected' : '' }}
                        >
                            {{ $semana->fecha_inicio->format('d/m/Y') }}
                            -
                            {{ $semana->fecha_fin->format('d/m/Y') }}
                        </option>
                    @empty
                        <option value="">No hay semanas procesadas</option>
                    @endforelse
                </select>
            </form>
        </div>


        @if($pedidoGlobal)

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                @foreach($zonas as $zona)

                    @php
                        $total = (int) ($totalesSemanales[$zona->id] ?? 0);

                        $minimo = (int) ($zona->pedidoMaximo->minimo ?? 0);
                        $maximo = (int) ($zona->pedidoMaximo->maximo ?? 0);

                        $porcentaje = $maximo > 0
                            ? min(($total / $maximo) * 100, 100)
                            : 0;

                        if ($total < $minimo) {
                            $color = 'bg-red-500';
                            $textoColor = 'text-red-400';
                            $estado = 'Por debajo del mínimo';
                        } elseif ($maximo > 0 && $total > $maximo) {
                            $color = 'bg-blue-500';
                            $textoColor = 'text-blue-400';
                            $estado = 'Por encima del máximo';
                        } else {
                            $color = 'bg-green-500';
                            $textoColor = 'text-green-400';
                            $estado = 'Dentro de la meta';
                        }
                    @endphp

                    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5 space-y-4">

                        <div class="flex items-center justify-between">
                            <h3 class="text-white font-semibold">
                                {{ $zona->nombre }}
                            </h3>

                            <span class="w-2.5 h-2.5 rounded-full {{ $color }}"></span>
                        </div>

                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">
                                Total de piezas
                            </p>

                            <p class="text-white text-3xl font-bold mt-1">
                                {{ number_format($total) }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-gray-800/70 rounded-xl p-3">
                                <p class="text-gray-400 text-xs">Mínimo</p>
                                <p class="text-white font-semibold mt-1">
                                    {{ number_format($minimo) }}
                                </p>
                            </div>

                            <div class="bg-gray-800/70 rounded-xl p-3">
                                <p class="text-gray-400 text-xs">Máximo</p>
                                <p class="text-white font-semibold mt-1">
                                    {{ number_format($maximo) }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex justify-between text-xs">
                                <span class="text-gray-400">Avance respecto al máximo</span>
                                <span class="{{ $textoColor }} font-semibold">
                                    {{ number_format($maximo > 0 ? ($total / $maximo) * 100 : 0, 1) }}%
                                </span>
                            </div>

                            <div class="w-full bg-gray-700 rounded-full h-2.5 overflow-hidden">
                                <div
                                    class="{{ $color }} h-2.5 rounded-full transition-all duration-500"
                                    style="width: {{ $porcentaje }}%"
                                ></div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-gray-800">
                            <p class="{{ $textoColor }} text-sm font-medium">
                                {{ $estado }}
                            </p>
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center">
                <div class="text-gray-500 text-4xl mb-3">
                    <i class="fas fa-chart-bar"></i>
                </div>

                <h3 class="text-white font-semibold">
                    No hay semanas procesadas
                </h3>

                <p class="text-gray-400 text-sm mt-1">
                    Cuando se procese una semana, sus metas aparecerán aquí.
                </p>
            </div>

        @endif

    </section>


    {{-- ========================= --}}
    {{-- RESUMEN MENSUAL --}}
    {{-- ========================= --}}

    <section class="space-y-5">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-white">
                    Resumen mensual
                </h2>

                <p class="text-sm text-gray-400">
                    Acumulado de piezas por zona.
                </p>
            </div>

            {{-- SELECTOR DE MES --}}
            <form method="GET" action="{{ route('admin.metas.index') }}">
                @if($pedidoGlobal)
                    <input
                        type="hidden"
                        name="pedido_global_id"
                        value="{{ $pedidoGlobal->id }}"
                    >
                @endif

                <input
                    type="month"
                    name="mes"
                    value="{{ $mes }}"
                    onchange="this.form.submit()"
                    class="bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500"
                >
            </form>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">

            <div class="p-5 border-b border-gray-800">
                <p class="text-gray-400 text-xs uppercase tracking-wider">
                    Periodo seleccionado
                </p>

                <h3 class="text-white font-semibold mt-1">
                    {{ ucfirst($inicioMes->translatedFormat('F Y')) }}
                </h3>
            </div>

            <div class="divide-y divide-gray-800">

                @forelse($zonas as $zona)

                    @php
                        $totalMensual = (int) ($totalesMensuales[$zona->id] ?? 0);
                    @endphp

                    <div class="flex items-center justify-between gap-4 px-5 py-4">

                        <div>
                            <p class="text-white font-medium">
                                {{ $zona->nombre }}
                            </p>

                            <p class="text-gray-500 text-xs mt-1">
                                Producción acumulada
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-white text-xl font-bold">
                                {{ number_format($totalMensual) }}
                            </p>

                            <p class="text-gray-500 text-xs">
                                piezas
                            </p>
                        </div>

                    </div>

                @empty

                    <div class="p-6 text-center text-gray-400">
                        No hay zonas disponibles.
                    </div>

                @endforelse

            </div>
        </div>

    </section>

</div>
@endsection
