<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->input('mes', now()->month);
        $anio = $request->input('anio', now()->year);
        $zonaId = $request->input('zona');

        // Consulta base: únicamente pedidos enviados
        $base = PedidoDetalle::query()
            ->whereHas('pedido', function ($query) use ($mes, $anio, $zonaId) {

                $query->where('estatus', 'ENVIADO')
                    ->whereMonth('fecha_pedido', $mes)
                    ->whereYear('fecha_pedido', $anio);

                if ($zonaId) {
                    $query->where('zona_id', $zonaId);
                }
            });

        // Total de pedidos
        $totalPedidos = Pedido::query()
            ->where('estatus', 'ENVIADO')
            ->whereMonth('fecha_pedido', $mes)
            ->whereYear('fecha_pedido', $anio)
            ->when($zonaId, function ($query) use ($zonaId) {
                $query->where('zona_id', $zonaId);
            })
            ->count();

        // Total de pasteles solicitados
        $totalPasteles = (clone $base)->sum('cantidad');

        // Productos más solicitados
        $productos = (clone $base)
            ->select(
                'producto_id',
                DB::raw('SUM(cantidad) as total')
            )
            ->with('producto:id,nombre')
            ->groupBy('producto_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Sabores más solicitados
        $sabores = (clone $base)
            ->select(
                'producto_variante_id',
                DB::raw('SUM(cantidad) as total')
            )
            ->with('variante:id,nombre')
            ->whereNotNull('producto_variante_id')
            ->groupBy('producto_variante_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Pedidos por zona
        $zonas = Zona::query()
            ->withCount([
                'pedidos as total_pedidos' => function ($query) use ($mes, $anio) {
                    $query->where('estatus', 'ENVIADO')
                        ->whereMonth('fecha_pedido', $mes)
                        ->whereYear('fecha_pedido', $anio);
                }
            ])
            ->when($zonaId, function ($query) use ($zonaId) {
                $query->where('id', $zonaId);
            })
            ->orderByDesc('total_pedidos')
            ->get();

        $listaZonas = Zona::orderBy('nombre')->get();

        return view('admin.reportes.index', compact(
            'mes',
            'anio',
            'zonaId',
            'totalPedidos',
            'totalPasteles',
            'productos',
            'sabores',
            'zonas',
            'listaZonas'
        ));
    }
}
