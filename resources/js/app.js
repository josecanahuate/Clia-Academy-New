import Alpine from "alpinejs";
import { iniciarFormularios } from "./formularios";

window.Alpine = Alpine;

// El menú lateral solo se abre o cierra con el botón (no reacciona al pasar el ratón).
// En escritorio el estado va en <html>, puesto antes de pintar la página para que no se deslice al cargar.
Alpine.store("menu", {
    movil: false,
    alternar() {
        if (window.innerWidth >= 1280) {
            const cerrado = document.documentElement.classList.toggle("menu-cerrado");
            localStorage.setItem("menu", cerrado ? "cerrado" : "abierto");
        } else {
            this.movil = !this.movil;
        }
    },
});

iniciarFormularios(Alpine);

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    if (document.querySelector("#graficas-datos")) {
        import("./components/graficas").then((m) => m.iniciar());
    }
});
