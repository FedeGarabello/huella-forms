<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Presupuesto - Huella Studios</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }
        .required {
            color: #e74c3c;
        }
        input[type="text"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        .help-text {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }
        .error {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 4px;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        .btn:active {
            transform: translateY(0);
        }
        .btn-secondary {
            background: #6c757d;
            padding: 10px 20px;
            font-size: 14px;
            width: auto;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-danger {
            background: #dc3545;
            padding: 8px 16px;
            font-size: 12px;
            width: auto;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .location-block {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f8f9fa;
        }
        .location-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .location-title {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }
        .divider {
            border-top: 2px solid #e0e0e0;
            margin: 30px 0;
        }
        @media (max-width: 768px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Generar Presupuesto - Huella Studios</h1>
        
        @if ($errors->any())
            <div style="background: #fee; border: 1px solid #e74c3c; border-radius: 6px; padding: 12px; margin-bottom: 20px;">
                <strong style="color: #e74c3c;">Por favor corrige los siguientes errores:</strong>
                <ul style="margin-top: 8px; margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('presupuesto.descargar') }}" method="POST" id="quoteForm">
            @csrf

            <div class="form-group">
                <label for="artist_name">Nombre del Artista <span class="required">*</span></label>
                <input type="text" id="artist_name" name="artist_name" value="{{ old('artist_name') }}" required>
                @error('artist_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="issue_date">Fecha de Emisión <span class="required">*</span></label>
                    <input type="date" id="issue_date" name="issue_date" value="{{ old('issue_date', date('Y-m-d')) }}" required>
                    @error('issue_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="currency">Moneda <span class="required">*</span></label>
                    <select id="currency" name="currency" required>
                        <option value="USD" {{ old('currency', 'USD') === 'USD' ? 'selected' : '' }}>USD</option>
                    </select>
                    @error('currency')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="divider"></div>

            <!-- Contenedor de locaciones -->
            <div id="locations-container">
                <!-- Locación 1 (siempre visible) -->
                <div class="location-block" data-location-index="0">
                    <div class="location-header">
                        <span class="location-title">Locación 1</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Locación <span class="required">*</span></label>
                        <input type="text" name="locations[0][location]" value="{{ old('locations.0.location', 'Estudio Dos') }}" required>
                        @error('locations.0.location')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nota de Locación (opcional)</label>
                        <input type="text" name="locations[0][location_note]" value="{{ old('locations.0.location_note') }}" placeholder="Ej: (Ensayo general)">
                        <div class="help-text">Se mostrará en negrita y entre paréntesis en el PDF</div>
                        @error('locations.0.location_note')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label>Fecha de Inicio <span class="required">*</span></label>
                            <input type="date" name="locations[0][start_date]" value="{{ old('locations.0.start_date') }}" required>
                            @error('locations.0.start_date')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Fecha de Fin <span class="required">*</span></label>
                            <input type="date" name="locations[0][end_date]" value="{{ old('locations.0.end_date') }}" required>
                            @error('locations.0.end_date')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Monto <span class="required">*</span></label>
                        <input type="number" name="locations[0][amount]" step="0.01" min="0" value="{{ old('locations.0.amount') }}" required>
                        @error('locations.0.amount')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin: 20px 0;">
                <button type="button" class="btn btn-secondary" id="add-location-btn">+ Agregar Locación</button>
            </div>

            <div class="divider"></div>

            <div class="form-group">
                <label for="director_name">Director <span class="required">*</span></label>
                <input type="text" id="director_name" name="director_name" value="{{ old('director_name', 'Marcos Spinzi - Director') }}" required>
                @error('director_name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone_password">Teléfono del Artista (Contraseña del PDF) <span class="required">*</span></label>
                <input type="text" id="phone_password" name="phone_password" value="{{ old('phone_password') }}" required>
                <div class="help-text">Se usará como contraseña para abrir el PDF. Debe contener al menos 6 dígitos.</div>
                @error('phone_password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tax_note">Nota de Impuestos (opcional)</label>
                <textarea id="tax_note" name="tax_note">{{ old('tax_note', 'En pesos se toma el promedio de tipo de cambio oficial al momento de realizar la factura') }}</textarea>
                @error('tax_note')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">Generar y Descargar PDF</button>
        </form>
    </div>

    <script>
        let locationCount = 1;
        const maxLocations = 3;

        document.getElementById('add-location-btn').addEventListener('click', function() {
            if (locationCount >= maxLocations) {
                alert('Solo puedes agregar hasta ' + maxLocations + ' locaciones.');
                return;
            }

            const container = document.getElementById('locations-container');
            const newIndex = locationCount;
            locationCount++;

            const locationBlock = document.createElement('div');
            locationBlock.className = 'location-block';
            locationBlock.setAttribute('data-location-index', newIndex);
            locationBlock.innerHTML = `
                <div class="location-header">
                    <span class="location-title">Locación ${locationCount}</span>
                    <button type="button" class="btn btn-danger remove-location-btn">Eliminar</button>
                </div>
                
                <div class="form-group">
                    <label>Locación <span class="required">*</span></label>
                    <input type="text" name="locations[${newIndex}][location]" required>
                </div>

                <div class="form-group">
                    <label>Nota de Locación (opcional)</label>
                    <input type="text" name="locations[${newIndex}][location_note]" placeholder="Ej: (Ensayo general)">
                    <div class="help-text">Se mostrará en negrita y entre paréntesis en el PDF</div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Fecha de Inicio <span class="required">*</span></label>
                        <input type="date" name="locations[${newIndex}][start_date]" required>
                    </div>

                    <div class="form-group">
                        <label>Fecha de Fin <span class="required">*</span></label>
                        <input type="date" name="locations[${newIndex}][end_date]" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Monto <span class="required">*</span></label>
                    <input type="number" name="locations[${newIndex}][amount]" step="0.01" min="0" required>
                </div>
            `;

            container.appendChild(locationBlock);

            // Actualizar botón de agregar
            if (locationCount >= maxLocations) {
                document.getElementById('add-location-btn').style.display = 'none';
            }

            // Agregar evento al botón eliminar
            locationBlock.querySelector('.remove-location-btn').addEventListener('click', function() {
                locationBlock.remove();
                locationCount--;
                document.getElementById('add-location-btn').style.display = 'block';
                updateLocationNumbers();
            });
        });

        function updateLocationNumbers() {
            const blocks = document.querySelectorAll('.location-block');
            blocks.forEach((block, index) => {
                block.querySelector('.location-title').textContent = `Locación ${index + 1}`;
            });
        }

        // Agregar eventos a botones eliminar existentes (si hay errores y se recarga la página)
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-location-btn')) {
                const block = e.target.closest('.location-block');
                const index = parseInt(block.getAttribute('data-location-index'));
                if (index > 0) { // No permitir eliminar la primera
                    block.remove();
                    locationCount--;
                    document.getElementById('add-location-btn').style.display = 'block';
                    updateLocationNumbers();
                }
            }
        });
    </script>
</body>
</html>
