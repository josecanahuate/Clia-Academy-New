// Envío de formularios: confirmación, animación de espera y errores sin perder lo escrito.

const popup = (visible) => {
    document.querySelector("#procesando").hidden = !visible;
};

const animar = (form, boton) => {
    // La ventana "Procesando" solo con data-carga-popup; el resto, dentro del botón.
    if ("cargaPopup" in form.dataset) return popup(true);
    const giro = document.createElement("span");
    giro.className = "giro-boton mr-1.5 inline-block h-4 w-4 shrink-0 animate-spin rounded-full border-2 border-current border-t-transparent align-middle";
    giro.setAttribute("aria-hidden", "true");
    (boton || form.querySelector("button:not([type]), [type=submit]"))?.prepend(giro);
};

const liberar = (form) => {
    popup(false);
    form.querySelectorAll(".giro-boton").forEach((g) => g.remove());
    delete form.dataset.enviando;
    delete form.dataset.confirmado;
};

const quitarError = (campo) => {
    campo.classList.remove("campo-error");
    campo.removeAttribute("aria-invalid");
    campo.parentElement.querySelector(":scope > .error-campo")?.remove();
};

const limpiarErrores = (form) => {
    form.querySelectorAll(".error-campo").forEach((e) => e.remove());
    form.querySelectorAll(".campo-error").forEach(quitarError);
};

const aviso = (texto, clases) => {
    const p = document.createElement("p");
    p.className = `error-campo text-error-600 ${clases}`;
    p.setAttribute("role", "alert");
    p.textContent = texto;
    return p;
};

// "secciones.2.titulo" -> secciones[2][titulo]; "archivos.0" -> archivos[]
const buscarCampo = (form, clave) => {
    const [base, ...resto] = clave.split(".");
    const nombres = [base + resto.map((p) => `[${p}]`).join(""), `${base}[]`];
    for (const nombre of nombres) {
        const campo = form.querySelector(`[name="${CSS.escape(nombre)}"]:not([type=hidden])`);
        if (campo) return campo;
    }
    return null;
};

// Un mensaje corto debajo de cada campo; arriba solo lo que no pertenece a ningún campo.
const mostrarErrores = (form, errores) => {
    let primero = null;
    let general = null;
    for (const [clave, mensajes] of Object.entries(errores)) {
        const campo = buscarCampo(form, clave);
        if (!campo) {
            general ??= mensajes[0];
            continue;
        }
        if (campo.classList.contains("campo-error")) continue;
        campo.classList.add("campo-error");
        campo.setAttribute("aria-invalid", "true");
        campo.after(aviso(mensajes[0], "mt-1 text-xs"));
        campo.addEventListener("input", () => quitarError(campo), { once: true });
        primero ??= campo;
    }
    if (general) form.prepend(aviso(general, "col-span-full text-sm"));
    // Los formularios por pasos abren el paso del primer error.
    form.dispatchEvent(new CustomEvent("errores", { detail: primero }));
    setTimeout(() => {
        (primero || form.querySelector(".error-campo"))?.scrollIntoView({ block: "center" });
        primero?.focus({ preventScroll: true });
    }, 50);
};

const enviar = async (form, boton) => {
    limpiarErrores(form);
    let respuesta;
    try {
        respuesta = await fetch(form.action, {
            method: "POST",
            body: new FormData(form, boton),
            headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest", "X-Formulario": "1" },
        });
        if (respuesta.ok) {
            window.location.assign((await respuesta.json()).ir);
            return;
        }
    } catch {
        respuesta = null;
    }
    const datos = respuesta?.status === 422 ? await respuesta.json() : null;
    liberar(form);
    const otros = {
        401: "Su sesión venció. Recargue la página.",
        419: "Su sesión venció. Recargue la página.",
        403: "No tiene permiso para esta acción.",
        413: "El archivo es demasiado grande.",
        429: "Demasiados intentos. Espere un momento.",
    };
    mostrarErrores(form, datos?.errors ?? { general: [otros[respuesta?.status] ?? "No se pudo guardar. Intente de nuevo."] });
};

export function iniciarFormularios(Alpine) {
    // Modal de confirmación para los formularios con data-confirmar.
    Alpine.data("confirmacion", () => ({
        abierto: false,
        titulo: "",
        mensaje: "",
        boton: "",
        peligro: false,
        form: null,
        origen: null,
        abrir({ form, origen }) {
            this.form = form;
            this.origen = origen;
            this.mensaje = form.dataset.confirmar;
            this.titulo = form.dataset.titulo || "Confirmar acción";
            this.boton = form.dataset.boton || "Confirmar";
            this.peligro = "peligro" in form.dataset;
            this.abierto = true;
            this.$nextTick(() => this.$refs.cancelar.focus());
        },
        cerrar() {
            this.abierto = false;
        },
        aceptar() {
            const form = Alpine.raw(this.form);
            this.cerrar();
            form.dataset.confirmado = "1";
            // Se reenvía con el mismo botón para que la animación salga en él.
            form.requestSubmit(Alpine.raw(this.origen));
        },
    }));

    document.addEventListener("submit", (e) => {
        const form = e.target;
        if (e.defaultPrevented) return;
        if (form.dataset.confirmar && !form.dataset.confirmado) {
            e.preventDefault();
            window.dispatchEvent(new CustomEvent("confirmar", { detail: { form, origen: e.submitter } }));
            return;
        }
        if (form.method !== "post") return;
        if (form.dataset.enviando) {
            e.preventDefault();
            return;
        }
        form.dataset.enviando = "1";
        animar(form, e.submitter);
        // En los modales y con data-en-linea los errores se muestran en el mismo formulario.
        if (form.closest("[role=dialog]") || "enLinea" in form.dataset) {
            e.preventDefault();
            enviar(form, e.submitter);
        }
    });

    // Al volver con el botón "Atrás" el navegador restaura la página tal como quedó.
    window.addEventListener("pageshow", (e) => {
        if (e.persisted) document.querySelectorAll("form").forEach(liberar);
    });
}
