<style>
    .modulo-correos {
        width: 100%;
        padding: 25px;
        color: #123b65;
    }

    .encabezado-correos {
        margin-bottom: 25px;
    }

    .encabezado-correos h2 {
        font-size: 26px;
        color: #fff;
        margin-bottom: 8px;
    }

    .encabezado-correos p {
        color: #666;
        font-size: 15px;
    }

    .tarjeta-correos {
        max-width: 700px;
        margin: 20px auto;
        padding: 30px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,.08);
    }

    .tarjeta-correos label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #123b65;
    }

    .tarjeta-correos input,
    .tarjeta-correos textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ccd5df;
        border-radius: 8px;
        font-size: 15px;
        font-family: inherit;
        box-sizing: border-box;
    }

    .tarjeta-correos textarea {
        min-height: 180px;
        resize: vertical;
    }

    .btn-enviar-correo {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: #147d46;
        color: white;
        font-size: 16px;
        cursor: pointer;
    }

    .btn-enviar-correo:hover {
        background: #0d6135;
    }

    @media (max-width: 600px) {
        .modulo-correos {
            padding: 15px;
        }

        .tarjeta-correos {
            padding: 20px;
        }
    }

    /* MODAL DE RESPUESTA DEL CORREO */
.modal-respuesta-correo {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 99999;
    padding: 20px;
}

.modal-respuesta-correo.modal-visible {
    display: flex;
}

.contenido-modal-correo {
    width: 100%;
    max-width: 420px;
    padding: 30px;
    background: #fff;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}

.icono-respuesta-correo {
    font-size: 65px;
    margin-bottom: 15px;
}

.icono-respuesta-correo.exito {
    color: #16834a;
}

.icono-respuesta-correo.error {
    color: #c62828;
}

.contenido-modal-correo h3 {
    color: #123b65;
    font-size: 22px;
    margin-bottom: 12px;
}

.contenido-modal-correo p {
    color: #666;
    font-size: 15px;
    margin-bottom: 22px;
}

.btn-cerrar-modal-correo {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #147d46;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
}
</style>

<main class="modulo-correos">

    <div class="encabezado-correos">
        <h2>Enviar mensaje</h2>
        <p>Redacta y envía un correo electrónico institucional.</p>
    </div>

    <section class="tarjeta-correos">

       <form id="formEnviarCorreo">

    @csrf

    <label for="correoRemitente">De:</label>
    <input
        type="email"
        id="correoRemitente"
        value="sistemasinteligentesmx26@gmail.com"
        readonly
    >

    <label for="correoDestinatario">Para:</label>
    <input
        type="email"
        id="correoDestinatario"
        name="destinatario"
        placeholder="Correo del destinatario"
        required
    >

    <label for="mensajeCorreo">Mensaje:</label>
    <textarea
        id="mensajeCorreo"
        name="mensaje"
        placeholder="Escribe tu mensaje aquí..."
        required
    ></textarea>

    <button type="submit" class="btn-enviar-correo">
        <ion-icon name="mail-outline"></ion-icon>
        Enviar correo
    </button>

    <div id="respuestaCorreo" role="status"></div>

</form>

    </section>

</main>

<!-- MODAL DE RESPUESTA DEL CORREO -->
<div id="modalRespuestaCorreo" class="modal-respuesta-correo">

    <div class="contenido-modal-correo">

        <div id="iconoRespuestaCorreo" class="icono-respuesta-correo">
            <ion-icon name="checkmark-circle-outline"></ion-icon>
        </div>

        <h3 id="tituloRespuestaCorreo">Correo enviado</h3>

        <p id="mensajeRespuestaCorreo">
            El correo se envió correctamente.
        </p>

        <button
            type="button"
            id="cerrarModalCorreo"
            class="btn-cerrar-modal-correo">
            Aceptar
        </button>

    </div>

</div>