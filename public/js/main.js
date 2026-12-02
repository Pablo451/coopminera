document.addEventListener('DOMContentLoaded', function() {
    
    const btnSolicitud = document.getElementById('btnSolicitud');
    const modal = document.getElementById('modalFormulario');
    const cerrarModal = document.querySelector('.cerrar-modal');
    const form = document.getElementById('formEmpleo');
    
    btnSolicitud.addEventListener('click', function() {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; 
    });
    
    cerrarModal.addEventListener('click', function() {
        cerrarModalFunc();
    });
 
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            cerrarModalFunc();
        }
    });
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && modal.style.display === 'block') {
            cerrarModalFunc();
        }
    });
    
    function cerrarModalFunc() {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    const edadInput = document.getElementById('edad');
    edadInput.addEventListener('input', function() {
        const edad = parseInt(this.value);
        if (edad < 18 && edad > 0) {
            this.setCustomValidity('Debes ser mayor de 18 años');
        } else {
            this.setCustomValidity('');
        }
    });
});
