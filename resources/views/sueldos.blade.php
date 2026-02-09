<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Sueldos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/js/app.js'])
    @vite(['resources/css/app.css'])
</head>
<body>
    <div class="contenedor">
        <div class="header">
            <h1><i class="fas fa-calculator"></i> Calculadora de Sueldos</h1>
            <p>Calcula tu salario líquido después de descuentos de ISSS, AFP e ISR. Resultados precisos al instante.</p>
        </div>

        <div class="input-section">
            <div class="input-group">
                <label for="sueldo"><i class="fas fa-money-bill-wave"></i> Sueldo Base</label>
                <div class="input-wrapper">
                    <i class="fas fa-dollar-sign icon"></i>
                    <input type="number" id="sueldo" placeholder="Ingresa el monto de tu sueldo" min="0" step="0.01">
                    <!-- Botón para limpiar el campo -->
                    <button class="clear-input-btn" onclick="limpiarCampoSueldo()" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                    <span class="currency">USD</span>
                </div>
            </div>
            
            <button class="calculate-btn" onclick="calcular()">
                <i class="fas fa-calculator"></i> Calcular Sueldo Líquido
            </button>
        </div>

        <h2 class="results-title">Desglose de Descuentos</h2>

        <div class="results-container">
            <div class="result-card">
                <p><i class="fas fa-hospital"></i> ISSS (Seguro Social)</p>
                <span id="isss">$0.00</span>
            </div>
            
            <div class="result-card">
                <p><i class="fas fa-piggy-bank"></i> AFP (Fondo de Pensiones)</p>
                <span id="afp">$0.00</span>
            </div>
            
            <div class="result-card">
                <p><i class="fas fa-scale-balanced"></i> Renta Imponible</p>
                <span id="rentaImponible">$0.00</span>
            </div>
            
            <div class="result-card">
                <p><i class="fas fa-landmark"></i> ISR (Impuesto Sobre Renta)</p>
                <span id="isr">$0.00</span>
            </div>
        </div>

        <div class="liquid-salary-container floating">
            <h3>Sueldo Líquido</h3>
            <span id="liquido">$0.00</span>
        </div>

        <div class="separator"></div>

        <div class="history-header">
            <h3><i class="fas fa-history"></i> Historial de Cálculos</h3>
            <button class="clear-history-btn" onclick="borrarHistorial()">
                <i class="fas fa-trash"></i> Borrar Historial
            </button>
        </div>
        
        <div id="historial">
            <div class="empty-history">No hay cálculos en el historial aún. Ingresa un sueldo para comenzar.</div>
        </div>
    </div>

    <script>
        // Función para limpiar el campo de sueldo
        function limpiarCampoSueldo() {
            document.getElementById('sueldo').value = '';
            // También puedes limpiar los resultados si lo deseas
            document.getElementById('isss').textContent = '$0.00';
            document.getElementById('afp').textContent = '$0.00';
            document.getElementById('rentaImponible').textContent = '$0.00';
            document.getElementById('isr').textContent = '$0.00';
            document.getElementById('liquido').textContent = '$0.00';
        }
        
        // Aquí irían las funciones calcular() y borrarHistorial() que ya tienes
        // Solo agregando la función limpiarCampoSueldo()
    </script>
</body>
</html>