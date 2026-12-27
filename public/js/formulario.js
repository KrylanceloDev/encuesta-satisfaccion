const comentarios = document.getElementById('comentarios');
const contador = document.getElementById('contador');

if (comentarios && contador) {
    comentarios.addEventListener('input', () => {
        contador.textContent = comentarios.value.length;
    });
}

const modalExito = document.getElementById('modalExito');
const cerrarModal = document.getElementById('cerrarModal');

if (modalExito && cerrarModal) {
    const cerrar = () => {
        modalExito.remove();

        const nuevaURL = window.location.pathname;
        window.history.replaceState({}, document.title, nuevaURL);
    };

    cerrarModal.addEventListener('click', cerrar);
}
