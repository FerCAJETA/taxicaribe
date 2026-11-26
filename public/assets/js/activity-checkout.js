document.addEventListener('DOMContentLoaded', function() {
    const dataContainer = document.getElementById('data-config');
    if (!dataContainer) return;

    // DATOS DE PHP
    const allColonias = JSON.parse(dataContainer.dataset.colonias || '[]');
    const allZonas = JSON.parse(dataContainer.dataset.zonas || '[]');
    const allHoteles = JSON.parse(dataContainer.dataset.hoteles || '[]');
    const allAeropuertos = JSON.parse(dataContainer.dataset.aeropuertos || '[]');
    
    const costoBaseActividad = parseFloat(dataContainer.dataset.costoActividad) || 0;
    const paxTotal = parseInt(dataContainer.dataset.adultos) + parseInt(dataContainer.dataset.ninos);

    // DOM Elements
    const optionHotel = document.getElementById('optionHotel');
    const optionAirbnb = document.getElementById('optionAirbnb');
    const optionAeropuerto = document.getElementById('optionAeropuerto'); 

    const hotelSection = document.getElementById('hotelSection');
    const airbnbSection = document.getElementById('airbnbSection');
    const aeropuertoSection = document.getElementById('aeropuertoSection');

    const selectHotel = document.querySelector('[name="lugar_hotel_id"]');
    const selectZona = document.getElementById('selectZonaGeneral');
    const selectColonia = document.getElementById('selectColonia'); 
    const selectAeropuerto = document.getElementById('selectAeropuerto');

    const totalDisplay = document.getElementById('totalFinalDisplay');
    const summaryPickup = document.getElementById('summaryPickup');
    const pickupPriceDisplay = document.getElementById('pickupPriceDisplay');
    const vehiculoRadios = document.querySelectorAll('.vehiculo-radio');
    const extrasCheckboxes = document.querySelectorAll('.extra-checkbox'); // Cambiado a .extra-checkbox por consistencia
    const summaryVehicle = document.getElementById('summaryVehicle');
    const summaryExtras = document.getElementById('summaryExtras');

    let currentPickupCost = 0;

    function updatePickupCost() {
        currentPickupCost = 0;

        if (optionAirbnb && optionAirbnb.checked) {
            if (selectColonia && selectColonia.value) {
                const colonia = allColonias.find(c => c.id == selectColonia.value);
                if (colonia) currentPickupCost = parseFloat(colonia.precio_pickup_usd);
            } 
            else if (selectZona && selectZona.value) {
                const zona = allZonas.find(z => z.id == selectZona.value);
                if (zona) currentPickupCost = parseFloat(zona.precio_pickup_usd);
            }
        } 
        else if (optionHotel && optionHotel.checked && selectHotel && selectHotel.value) {
            const hotel = allHoteles.find(h => h.id == selectHotel.value);
            if (hotel) {
                const zona = [...allZonas, ...allAeropuertos].find(z => z.id == hotel.zona_id);
                if (zona) currentPickupCost = parseFloat(zona.precio_pickup_usd);
            }
        }
        else if (optionAeropuerto && optionAeropuerto.checked && selectAeropuerto && selectAeropuerto.value) {
            const aero = allAeropuertos.find(a => a.id == selectAeropuerto.value);
            if (aero) currentPickupCost = parseFloat(aero.precio_pickup_usd);
        }

        if (summaryPickup && pickupPriceDisplay) {
            if (currentPickupCost > 0) {
                summaryPickup.style.display = 'flex';
                pickupPriceDisplay.innerText = `+$${currentPickupCost.toFixed(2)}`;
            } else if (currentPickupCost === 0 && ( (optionHotel && optionHotel.checked) || (optionAirbnb && optionAirbnb.checked) )) {
                summaryPickup.style.display = 'flex';
                pickupPriceDisplay.innerText = `Incluido`;
            } else {
                summaryPickup.style.display = 'none';
            }
        }
        calcularTotal();
    }

    function toggleLocation() {
        if(hotelSection) hotelSection.style.display = 'none';
        if(airbnbSection) airbnbSection.style.display = 'none';
        if(aeropuertoSection) aeropuertoSection.style.display = 'none';

        if(selectHotel) selectHotel.removeAttribute('required');
        if(selectZona) selectZona.removeAttribute('required');
        if(selectAeropuerto) selectAeropuerto.removeAttribute('required');

        if (optionHotel && optionHotel.checked) {
            if(hotelSection) hotelSection.style.display = 'block';
            if(selectHotel) selectHotel.setAttribute('required', 'required');
        } 
        else if (optionAirbnb && optionAirbnb.checked) {
            if(airbnbSection) airbnbSection.style.display = 'block';
            if(selectZona) selectZona.setAttribute('required', 'required');
        }
        else if (optionAeropuerto && optionAeropuerto.checked) {
            if(aeropuertoSection) aeropuertoSection.style.display = 'block';
            if(selectAeropuerto) selectAeropuerto.setAttribute('required', 'required');
        }
        updatePickupCost();
    }

    // Listeners para cambio de ubicación
    [optionHotel, optionAirbnb, optionAeropuerto].forEach(opt => {
        if(opt) opt.addEventListener('change', toggleLocation);
    });

    if(selectHotel) selectHotel.addEventListener('change', updatePickupCost);
    if(selectAeropuerto) selectAeropuerto.addEventListener('change', updatePickupCost);
    if(selectColonia) selectColonia.addEventListener('change', updatePickupCost);

    if(selectZona) {
        selectZona.addEventListener('change', function() {
            if(!selectColonia) return;
            const zonaId = this.value;
            selectColonia.innerHTML = '<option value="">Selecciona Colonia...</option>';
            selectColonia.disabled = true;

            if (zonaId) {
                const filtradas = allColonias.filter(c => c.zona_id == zonaId);
                filtradas.forEach(col => {
                    const opt = document.createElement('option');
                    opt.value = col.id;
                    opt.textContent = col.nombre;
                    selectColonia.appendChild(opt);
                });
                if(filtradas.length > 0) selectColonia.disabled = false;
            }
            updatePickupCost();
        });
    }

    function calcularTotal() {
        let granTotal = 0;
        
        // Vehículo
        let vehiculoPrecio = 0;
        const vSel = document.querySelector('.vehiculo-radio:checked');
        if(vSel && summaryVehicle) {
            vehiculoPrecio = parseFloat(vSel.dataset.precio) || 0;
            const vehiculoNombre = vSel.dataset.nombre || 'Transporte';
            const txt = vehiculoPrecio > 0 ? `+$${vehiculoPrecio.toFixed(2)}` : 'Incluido';
            summaryVehicle.innerHTML = `<span>${vehiculoNombre}</span><span>${txt}</span>`;
            summaryVehicle.style.display = 'flex';
        }

        // Extras
        let extrasTotal = 0;
        let htmlExtras = '';
        // Usamos una clase genérica para los extras
        const allExtras = document.querySelectorAll('.extra-checkbox, .extra-chk');
        allExtras.forEach(chk => {
            if(chk.checked) {
                const precio = parseFloat(chk.dataset.precio) || 0;
                const tipo = chk.dataset.tipo;
                const costo = (tipo === 'por_persona') ? precio * paxTotal : precio;
                extrasTotal += costo;
                
                // Intentar obtener el nombre del texto del label cercano
                const label = document.querySelector(`label[for="${chk.id}"]`);
                const nombre = label ? label.innerText.split('$')[0].trim() : 'Extra';
                
                htmlExtras += `<div class="d-flex justify-content-between small text-success"><span>+ ${nombre}</span><span>$${costo.toFixed(2)}</span></div>`;
            }
        });

        if(summaryExtras) {
            if(htmlExtras) {
                summaryExtras.innerHTML = '<small class="d-block text-muted mb-1 mt-2 border-top pt-2">Extras seleccionados:</small>' + htmlExtras;
                summaryExtras.style.display = 'block';
            } else {
                summaryExtras.style.display = 'none';
            }
        }

        granTotal = costoBaseActividad + vehiculoPrecio + extrasTotal + currentPickupCost;
        if(totalDisplay) totalDisplay.innerText = `$${granTotal.toFixed(2)} USD`;
    }

    vehiculoRadios.forEach(r => r.addEventListener('change', calcularTotal));
    // Escuchar tanto la clase vieja como la nueva para extras
    document.querySelectorAll('.extra-checkbox, .extra-chk').forEach(c => c.addEventListener('change', calcularTotal));

    toggleLocation();
    calcularTotal();
});