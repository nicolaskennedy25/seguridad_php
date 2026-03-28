 document.addEventListener("DOMContentLoaded", () => {

    const form = document.querySelector("form");

    form.addEventListener("submit", function(e) {

        let errores = [];

        const nombre = form.nombre.value.trim();
        const email = form.email.value.trim();
        const edad = form.edad.value.trim();
        const password = form.password.value.trim();

        // Validaciones
        if (nombre.length < 3) {
            errores.push("Nombre muy corto");
        }

        if (!email.includes("@")) {
            errores.push("Email inválido");
        }

        if (edad < 1 || edad > 120) {
            errores.push("Edad inválida");
        }

        if (password.length < 6) {
            errores.push("Contraseña muy corta");
        }

        // Mostrar errores
        if (errores.length > 0) {
            e.preventDefault();

            alert("Errores:\n" + errores.join("\n"));
        }
    });

});
