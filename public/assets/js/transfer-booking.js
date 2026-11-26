document.addEventListener('DOMContentLoaded', function() {
    // 1. Agarramos los elementos que nos interesan
    const inputPax = document.getElementById('inputPasajeros');
    const vehiculosRadios = document.querySelectorAll('.vehiculo-radio');
    
    const resumenVehiculo = document.getElementById('resumen-vehiculo');
    const resumenSencillo = document.getElementById('resumen-precio-sencillo');
    const resumenRedondo = document.getElementById('resumen-precio-redondo');

    // 2. Leemos los precios base que Laravel dejó escondidos en el formulario
    const formReserva = document.getElementById('formReserva');
    const precioBaseOriginal = parseFloat(formReserva.getAttribute('data-precio-sencillo'));
    const precioRedondoOriginal = parseFloat(formReserva.getAttribute('data-precio-redondo'));

    // 3. Función para actualizar la cajita derecha (Resumen)
    function actualizarResumen() {
        const autoSeleccionado = document.querySelector('.vehiculo-radio:checked');
        if (!autoSeleccionado) return;

        const nombre = autoSeleccionado.getAttribute('data-name');
        const maxPax = autoSeleccionado.getAttribute('data-pax');
        const precioExtra = parseFloat(autoSeleccionado.getAttribute('data-extra'));

        const icono = maxPax > 4 ? 'fa-shuttle-van' : 'fa-car';
        resumenVehiculo.innerHTML = `<i class="fas ${icono}"></i> ${nombre} (${maxPax} Pax)`;

        const totalSencillo = precioBaseOriginal + precioExtra;
        const totalRedondo = precioRedondoOriginal + (precioExtra * 2);

        resumenSencillo.innerText = `$${totalSencillo.toFixed(2)} USD`;
        resumenRedondo.innerText = `$${totalRedondo.toFixed(2)} USD`;
    }

    // 4. Función para bloquear vehículos si hay mucha gente
    function validarCapacidad() {
        const numPersonas = parseInt(inputPax.value) || 1;
        let encontramosAutoValido = false;

        vehiculosRadios.forEach(radio => {
            const maxPax = parseInt(radio.getAttribute('data-pax'));
            const etiqueta = document.querySelector(`label[for="${radio.id}"]`);

            if (numPersonas > maxPax) {
                radio.disabled = true;
                etiqueta.classList.add('opacity-50', 'bg-light');
                if (radio.checked) radio.checked = false; 
            } else {
                radio.disabled = false;
                etiqueta.classList.remove('opacity-50', 'bg-light');
                
                if (!encontramosAutoValido && !document.querySelector('.vehiculo-radio:checked')) {
                    radio.checked = true;
                }
                encontramosAutoValido = true;
            }
        });

        actualizarResumen(); 
    }

    // 5. Encendemos los "escuchadores" de eventos
    if(inputPax) {
        inputPax.addEventListener('input', validarCapacidad);
        vehiculosRadios.forEach(radio => radio.addEventListener('change', actualizarResumen));
        
        // Ejecutamos al iniciar
        validarCapacidad();
    }
});