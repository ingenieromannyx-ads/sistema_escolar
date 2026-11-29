document.addEventListener("DOMContentLoaded", function () {

    const formulario = document.getElementById("formularioCorreo");
    const modal = document.getElementById("modalConfirmacion");
    const btnAceptar = document.getElementById("btnAceptar");

    const correoPara = document.getElementById("correoPara");
    const mensaje = document.getElementById("mensaje");

    // Enviar el formulario a Laravel
    formulario.addEventListener("submit", function () {

        if (!formulario.checkValidity()) {
            return;
        }

        const botonEnviar = formulario.querySelector(".btn-enviar");

        botonEnviar.disabled = true;
        botonEnviar.textContent = "Enviando correo...";

        // IMPORTANTE:
        // No utilizar preventDefault().
        // Laravel debe recibir el formulario.
    });

    // Cerrar modal después del envío exitoso
    btnAceptar.addEventListener("click", function () {

        modal.style.display = "none";

        // Limpiar destinatario y mensaje
        correoPara.value = "";
        mensaje.value = "";

        // Mantener el formulario disponible
        correoPara.focus();

    });

});