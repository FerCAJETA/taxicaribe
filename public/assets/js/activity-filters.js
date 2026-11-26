document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const checkboxes = document.querySelectorAll('.filter-checkbox');
    const resultsContainer = document.getElementById('activitiesList');

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // Efecto visual de carga
            if (resultsContainer) {
                resultsContainer.style.opacity = '0.4';
                resultsContainer.style.filter = 'blur(2px)';
                resultsContainer.style.transition = 'all 0.3s ease';
            }
            
            // Envío automático tras un mini delay para mejor sensación
            setTimeout(() => {
                filterForm.submit();
            }, 100);
        });
    });
});