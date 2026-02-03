<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 20mm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header {
            display: table;
            width: 100%;
            margin-bottom: 40px;
        }
        .header-left {
            display: table-cell;
            vertical-align: top;
            width: 50%;
        }
        .header-right {
            display: table-cell;
            vertical-align: top;
            text-align: right;
            width: 50%;
        }
        .logo {
            font-size: 24pt;
            font-weight: bold;
            letter-spacing: 2px;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .logo-subtitle {
            font-size: 14pt;
            letter-spacing: 1px;
            margin-top: 2px;
        }
        .issue-date {
            font-size: 10pt;
            color: #333;
        }
        .title {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            margin: 30px 0 40px 0;
            color: #000;
        }
        .location-section {
            margin-bottom: 30px;
        }
        .data-section {
            margin-bottom: 20px;
        }
        .data-row {
            margin-bottom: 15px;
            font-size: 11pt;
        }
        .data-label {
            font-weight: bold;
            display: inline;
        }
        .data-value {
            display: inline;
        }
        .location-note {
            font-weight: bold;
        }
        .value-line {
            margin: 30px 0 10px 0;
            display: table;
            width: 100%;
        }
        .value-left {
            display: table-cell;
            vertical-align: bottom;
            width: 15%;
            font-size: 11pt;
        }
        .value-dots {
            display: table-cell;
            vertical-align: bottom;
            width: 65%;
            font-size: 11pt;
            text-align: center;
            padding: 0 10px;
            overflow: hidden;
            white-space: nowrap;
        }
        .value-right {
            display: table-cell;
            vertical-align: bottom;
            text-align: right;
            width: 20%;
            font-size: 11pt;
        }
        .tax-note {
            font-size: 10pt;
            color: #555;
            margin-top: 5px;
            margin-bottom: 20px;
        }
        .location-divider {
            border-top: 1px solid #ccc;
            margin: 25px 0;
            padding-top: 20px;
        }
        .total {
            text-align: right;
            font-size: 12pt;
            font-weight: bold;
            margin-top: 30px;
            margin-bottom: 50px;
        }
        .signature {
            margin-top: 60px;
            font-size: 11pt;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo">HUELLA</div>
            <div class="logo-subtitle">STUDIOS</div>
        </div>
        <div class="header-right">
            <div class="issue-date">Fecha de Emisión {{ date('d/m/Y', strtotime($issue_date)) }}</div>
        </div>
    </div>

    <div class="title">
        Presupuesto - {{ $artist_name }}
    </div>

    @foreach($locations as $index => $location)
        <div class="location-section">
            <div class="data-section">
                <div class="data-row">
                    <span class="data-label">Locación:</span>
                    <span class="data-value"> {{ $location['location'] }}</span>
                    @if(!empty($location['location_note']))
                        <span class="data-value"> - </span><span class="location-note">({{ $location['location_note'] }})</span>
                    @endif
                </div>

                <div class="data-row">
                    <span class="data-label">Jornadas:</span>
                    <span class="data-value"> Del {{ date('d/m/Y', strtotime($location['start_date'])) }} al {{ date('d/m/Y', strtotime($location['end_date'])) }}</span>
                </div>
            </div>

            <div class="value-line">
                <div class="value-left">Valor</div>
                <div class="value-dots">
                    @php
                        // Generar puntos para la línea punteada
                        $dots = str_repeat('. ', 80);
                    @endphp
                    {{ $dots }}
                </div>
                <div class="value-right">{{ $currency }} {{ number_format($location['amount'], 0, '.', ',') }} (Precio sin IVA)</div>
            </div>

            @if(!empty($tax_note) && $index === 0)
            <div class="tax-note">
                {{ $tax_note }}
            </div>
            @endif
        </div>

        @if($index < count($locations) - 1)
            <div class="location-divider"></div>
        @endif
    @endforeach

    <div class="total">
        Total: {{ $currency }} {{ number_format($total_amount, 0, '.', ',') }}
    </div>

    <div class="signature">
        {{ $director_name }}
    </div>
</body>
</html>
