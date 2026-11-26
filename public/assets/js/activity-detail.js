window.addEventListener('load', function() {

    const selectA = document.getElementById('adultos');
    const selectN = document.getElementById('ninos');
    const display = document.getElementById('totalDisplay');

    if (!selectA || !selectN || !display) {
        console.log("Elementos no encontrados");
        return;
    }

    const pAdulto = parseFloat(display.dataset.precioAdulto);
    const pNino = parseFloat(display.dataset.precioNino);

    const calcularTotal = () => {
        const cantA = parseInt(selectA.value) || 0;
        const cantN = parseInt(selectN.value) || 0;
        const total = (cantA * pAdulto) + (cantN * pNino);
        display.innerText = `$${total.toFixed(2)} USD`;
    };

    selectA.addEventListener('change', calcularTotal);
    selectN.addEventListener('change', calcularTotal);

    // Ejecutar después de todo cargado
    calcularTotal();
});
