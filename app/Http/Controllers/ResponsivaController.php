<?php 

namespace App\Http\Controllers;

use App\Models\Activo;
use App\Models\Responsiva;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/*namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\Activo;
use App\Models\Responsiva; 
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;*/ 


class ResponsivaController extends Controller
{
    // 1) Formulario para generar responsiva desde un activo
    public function createFromActivo(Activo $activo)
    {
        $activo->load('categoria');

        // Regla: solo generar responsiva si está asignado
        if (empty($activo->asignado_a)) {
            return redirect()->route('activos.show', $activo)
                ->with('success', 'Primero asigna el activo antes de generar responsiva.');
        }

        return view('responsivas.create', compact('activo'));
    }

    // 2) Guardar responsiva + generar PDF
    public function storeFromActivo(Request $request, Activo $activo)
    {
        $activo->load('categoria');

        if (empty($activo->asignado_a)) {
            return redirect()->route('activos.show', $activo)
                ->with('success', 'Primero asigna el activo antes de generar responsiva.');
        } 

        $data = $request->validate([
            'recibo_descripcion' => ['required', 'string', 'max:255'],
        ]);

        // Crear registro responsiva
        $responsiva = Responsiva::create([
            'activo_id' => $activo->id,
            'recibo_descripcion' => $data['recibo_descripcion'],
            'estatus' => 'PENDIENTE',
        ]);

        // Armar datos para la plantilla PDF (mínimos)
        $payload = $this->buildPdfPayload($responsiva, $activo);

        // Generar PDF
        $pdf = Pdf::loadView('responsivas.pdf', $payload)->setPaper('letter');

        // Guardar archivo en storage/app/responsivas/YYYY/MM
        $path = $this->storePdf($pdf->output(), $responsiva);

        $responsiva->update([
            'pdf_path' => $path,
        ]);

        return redirect()->route('responsivas.show', $responsiva)
            ->with('success', 'Responsiva generada correctamente.');
    }

    // 3) Ver responsiva (detalle)
    public function show(Responsiva $responsiva)
    {
        $responsiva->load('activo.categoria');
        return view('responsivas.show', compact('responsiva'));
    }

    // 4) Descargar PDF
    public function download(Responsiva $responsiva)
    {
        if (!$responsiva->pdf_path || !Storage::exists($responsiva->pdf_path)) {
            abort(404, 'PDF no encontrado');
        }

        $filename = 'responsiva_' . $responsiva->id . '.pdf';
        return response()->download(storage_path('app/' . $responsiva->pdf_path), $filename);
    }

    // ---------------- Helpers ----------------

    private function storePdf(string $binary, Responsiva $responsiva): string
    {
        $folder = 'responsivas/' . now()->format('Y/m');
        $filename = 'RESP_' . $responsiva->id . '_' . Str::random(6) . '.pdf';
        $path = $folder . '/' . $filename;

        Storage::disk('local')->put($path, $binary);

        return $path;
    }

    private function buildPdfPayload(Responsiva $responsiva, Activo $activo): array
    {
        // Ajusta estos datos a como lo maneja la agencia
        $agencia = [
            'nombre' => 'Volkswagen (Agencia)',
            'numero' => '—',
            'departamento' => 'Sistemas',
        ];

        $asignacion = [
            'asignado_a' => $activo->asignado_a,
            'tipo_asignacion' => $activo->tipo_asignacion,
        ];

        // Para el PDF, usamos tu plantilla Blade:
        // resources/views/responsivas/pdf.blade.php
        return [
            'responsiva' => [
                'folio_responsiva' => 'VW-' . $activo->numero_producto, // folio visible
                'recibo_descripcion' => $responsiva->recibo_descripcion,
                'firma_base64' => $responsiva->firma_base64,
                'firma_path' => null,
            ],
            'activo' => [
                'categoria' => $activo->categoria?->nombre,
                'marca' => null,
                'modelo' => null,
                'caracteristicas' => $activo->caracteristicas,
                'numero_serie' => $activo->numero_serie,
                'proveedor' => null,
                'costo' => null,
            ],
            'equipo' => [
                'tipo' => $activo->categoria?->nombre,
                'marca' => null,
                'modelo' => null,
                'caracteristicas' => $activo->caracteristicas,
                'numero_serie' => $activo->numero_serie,
                'proveedor' => null,
                'precio_total' => null,
            ],
            'software' => [
                'nombre' => 'Interno',
                'version' => 'B/N',
                'licencias' => 'Propia',
            ],
            'agencia' => $agencia,
            'asignacion' => $asignacion,
            'usuario' => [
                'nombre' => $activo->asignado_a,
                'puesto' => '',
            ],
            'firmas' => [
                'responsable_sistemas' => 'Dante Alan Martinez',
            ],
        ];
    }
}
