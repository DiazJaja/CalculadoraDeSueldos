window.calcular = function () {

    let sueldo = parseFloat(document.getElementById("sueldo").value);

    if (!sueldo || sueldo <= 0) {
        alert("Ingrese un sueldo válido");
        return;
    }

    // ---- ISSS ----
    let baseIsss = sueldo > 1000 ? 1000 : sueldo;
    let isss = baseIsss * 0.03;

    // ---- AFP ----
    let afp = sueldo * 0.0725;

    // ---- Renta Imponible ----
    let rentaImponible = sueldo - isss - afp;

    // ---- ISR ----
    let isr = calcularISR(rentaImponible);

    // ---- Sueldo líquido ----
    let liquido = rentaImponible - isr;

    // Mostrar resultados
    document.getElementById("isss").innerText = isss.toFixed(2);
    document.getElementById("afp").innerText = afp.toFixed(2);
    document.getElementById("rentaImponible").innerText = rentaImponible.toFixed(2);
    document.getElementById("isr").innerText = isr.toFixed(2);
    document.getElementById("liquido").innerText = liquido.toFixed(2);

    guardarHistorial(sueldo, liquido);
}

window.calcularISR = function (renta) {

    let isr = 0;

    if (renta <= 550) {
        isr = 0;
    }
    else if (renta <= 895.24) {
        isr = (renta - 550) * 0.10 + 17.67;
    }
    else if (renta <= 2038.10) {
        isr = (renta - 895.24) * 0.20 + 60.00;
    }
    else {
        isr = (renta - 2038.10) * 0.30 + 288.57;
    }

    return isr;
}

window.guardarHistorial = function (sueldo, liquido) {

    let historial = JSON.parse(localStorage.getItem("historial")) || [];

    historial.push({
        sueldo: sueldo,
        liquido: liquido
    });

    localStorage.setItem("historial", JSON.stringify(historial));

    mostrarHistorial();
}

window.mostrarHistorial = function () {

    let historial = JSON.parse(localStorage.getItem("historial")) || [];

    let html = "";

    historial.forEach((item, index) => {
    html += `
    <div class="historial-item">
        <span class="historial-num">#${index + 1}</span>
        <div class="historial-info">
            <p>Sueldo Base</p>
            <strong>$${item.sueldo}</strong>
        </div>
        <div class="historial-info">
            <p>Líquido</p>
            <strong>$${item.liquido.toFixed(2)}</strong>
        </div>
    </div>`;
});


    document.getElementById("historial").innerHTML = html;
}

window.borrarHistorial = function () {
    localStorage.removeItem("historial");
    mostrarHistorial();
}

// Cargar historial al abrir la página
mostrarHistorial();
