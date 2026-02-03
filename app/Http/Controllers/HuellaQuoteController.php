<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class HuellaQuoteController extends Controller
{
    public function create()
    {
        return view('huella-quotes.create');
    }

    public function download(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'artist_name' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'currency' => 'required|string|in:USD',
            'director_name' => 'required|string|max:255',
            'phone_password' => 'required|string',
            'tax_note' => 'nullable|string|max:500',
            'locations' => 'required|array|min:1|max:3',
            'locations.*.location' => 'required|string|max:255',
            'locations.*.location_note' => 'nullable|string|max:255',
            'locations.*.start_date' => 'required|date',
            'locations.*.end_date' => 'required|date|after_or_equal:locations.*.start_date',
            'locations.*.amount' => 'required|numeric|min:0',
        ]);

        // Validación adicional para fechas (Laravel no soporta after_or_equal con wildcards dinámicos)
        $locations = $request->input('locations', []);
        foreach ($locations as $index => $location) {
            if (isset($location['start_date']) && isset($location['end_date'])) {
                if (strtotime($location['end_date']) < strtotime($location['start_date'])) {
                    $validator->errors()->add("locations.{$index}.end_date", 'La fecha de fin debe ser mayor o igual a la fecha de inicio.');
                }
            }
        }

        if ($validator->fails()) {
            return redirect()->route('presupuesto')
                ->withErrors($validator)
                ->withInput();
        }

        // Normalizar password: solo dígitos
        $userPassword = preg_replace('/\D+/', '', $request->phone_password);

        // Validar que tenga al menos 6 dígitos
        if (strlen($userPassword) < 6) {
            return redirect()->route('presupuesto')
                ->withErrors(['phone_password' => 'El teléfono debe contener al menos 6 dígitos.'])
                ->withInput();
        }

        // Owner password (puede ser config('app.key') o aleatorio)
        $ownerPassword = config('app.key', bin2hex(random_bytes(16)));

        // Calcular total sumando todos los amounts
        $totalAmount = 0;
        foreach ($locations as $location) {
            $totalAmount += floatval($location['amount']);
        }

        // Preparar datos para la vista
        $data = [
            'artist_name' => $request->artist_name,
            'issue_date' => $request->issue_date,
            'currency' => $request->currency,
            'director_name' => $request->director_name,
            'tax_note' => $request->tax_note ?? 'En pesos se toma el promedio de tipo de cambio oficial al momento de realizar la factura',
            'locations' => $locations,
            'total_amount' => $totalAmount,
        ];

        // Generar HTML desde la vista Blade
        $html = view('huella-quotes.pdf', $data)->render();

        // Configurar mPDF
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 20,
            'margin_right' => 20,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'margin_header' => 0,
            'margin_footer' => 0,
            'fontDir' => array_merge($fontDirs, [
                storage_path('fonts'),
            ]),
            'fontdata' => $fontData,
            'default_font' => 'dejavusans',
        ]);

        // Proteger PDF con contraseña al abrir
        $mpdf->SetProtection(['print'], $userPassword, $ownerPassword);

        // Escribir HTML
        $mpdf->WriteHTML($html);

        // Generar nombre de archivo
        $sanitizedArtist = preg_replace('/[^a-zA-Z0-9\s]/', '', $request->artist_name);
        $sanitizedArtist = preg_replace('/\s+/', ' ', $sanitizedArtist);
        $dateFormatted = date('Ymd', strtotime($request->issue_date));
        $filename = "Presupuesto - Huella Studios - {$sanitizedArtist} - {$dateFormatted}.pdf";

        // Generar PDF como string
        $pdfContent = $mpdf->Output('', 'S');
        
        // Descargar PDF
        return response($pdfContent, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
