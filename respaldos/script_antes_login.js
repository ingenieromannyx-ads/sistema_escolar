const wrapper = document.querySelector('.wrapper');
const btnEntrar = document.querySelector('.btnEntrar');
const btnRegistrar = document.querySelector('.btnRegistrar');
const iconClose = document.querySelector('.icon_close');

// Abrir modal en pestaña de Entrar
btnEntrar?.addEventListener('click', () => {
    wrapper?.classList.add('active-popup');
    wrapper?.classList.remove('active');
});

// Abrir modal en pestaña de Registro
btnRegistrar?.addEventListener('click', () => {
    wrapper?.classList.add('active-popup', 'active');
});

// Cerrar modal
iconClose?.addEventListener('click', () => {
    wrapper?.classList.remove('active-popup', 'active');
});

// Cerrar modal de respuesta del registro
const modalRespuesta = document.querySelector('#modalRespuesta');
const cerrarModalRespuesta = document.querySelector('#cerrarModalRespuesta');

cerrarModalRespuesta?.addEventListener('click', () => {
    modalRespuesta?.classList.add('contenido_oculto');
});