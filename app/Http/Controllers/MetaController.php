<?php

namespace App\Http\Controllers;

use App\Models\PedidoGlobal;
use App\Models\PedidoGlobalDetalle;
use App\Models\Zona;
use Illuminate\Http\Request;

class MetaController extends Controller
{
    public function index(Request $request)
    {
        // =====================================================
        // SEMANAS PROCESADAS
        // =====================================================

        $semanas = PedidoGlobal::where('estatus', 'procesado')
            ->orderByDesc('fecha_inicio')
            ->get();

        $pedidoGlobal = null;

        if ($semanas->isNotEmpty()) {
            $pedidoGlobal = $semanas->firstWhere(
                'id',
                $request->query('pedido_global_id')
            );

            $pedidoGlobal = $pedidoGlobal ?? $semanas->first();
        }

        // =====================================================
        // ZONAS Y METAS CONFIGURADAS
        // =====================================================

        $usuario = auth()->user();

        $zonasQuery = Zona::with('pedidoMaximo')
            ->orderBy('nombre');

        if (!$usuario->hasRole('admin')) {
            $zonasIds = $usuario->zonas()->pluck('zonas.id');

            $zonasQuery->whereIn('id', $zonasIds);
        }

        $zonas = $zonasQuery->get();
        // =====================================================
        // TOTAL SEMANAL POR ZONA
        // =====================================================

        $totalesSemanales = collect();

        if ($pedidoGlobal) {
            $totalesSemanales = PedidoGlobalDetalle::query()
                ->where('pedido_global_id', $pedidoGlobal->id)
                ->whereNotNull('zona_id')
                ->selectRaw('zona_id, SUM(cantidad) as total')
                ->groupBy('zona_id')
                ->pluck('total', 'zona_id');
        }

        // =====================================================
        // CONSULTA MENSUAL
        // =====================================================

        $mes = $request->query('mes', now()->format('Y-m'));

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) {
            $mes = now()->format('Y-m');
        }

        $inicioMes = \Carbon\Carbon::createFromFormat('Y-m', $mes)
            ->startOfMonth();

        $finMes = $inicioMes->copy()->endOfMonth();

        $totalesMensuales = PedidoGlobalDetalle::query()
            ->join(
                'pedidos_globales',
                'pedido_global_detalles.pedido_global_id',
                '=',
                'pedidos_globales.id'
            )
            ->where('pedidos_globales.estatus', 'procesado')
            ->whereBetween('pedidos_globales.fecha_inicio', [
                $inicioMes->toDateString(),
                $finMes->toDateString(),
            ])
            ->whereNotNull('pedido_global_detalles.zona_id')
            ->selectRaw('pedido_global_detalles.zona_id, SUM(pedido_global_detalles.cantidad) as total')
            ->groupBy('pedido_global_detalles.zona_id')
            ->pluck('total', 'zona_id');

        return view('metas.index', compact(
            'zonas',
            'semanas',
            'pedidoGlobal',
            'totalesSemanales',
            'totalesMensuales',
            'mes',
            'inicioMes',
            'finMes'
        ));
    }
}
