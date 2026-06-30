const btnAbrir = document.getElementById('modals');
    const btnCerrar = document.getElementById('btn-cerrar-modal');
    const modal = document.getElementById('modal-pedido');

    // Abre el pop-up al presionar "Hacer Pedido"
    btnAbrir.addEventListener('click', (e) => {
        e.preventDefault(); 
        modal.classList.add('active');
    });

    // Cierra el pop-up al dar clic en la (X)
    btnCerrar.addEventListener('click', () => {
        modal.classList.remove('active');
    });

    // Cierra el pop-up si dan clic en el fondo oscuro exterior
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });