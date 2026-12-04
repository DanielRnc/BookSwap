/**
 * Validación en cliente de BookSwap.
 *
 * Todos los formularios con la clase .needs-validation se comprueban antes de enviarse:
 * - Reglas HTML5: required, type="email", minlength, maxlength, min, max, pattern.
 * - data-igual-a="id": el campo tiene que coincidir con otro, por ejemplo repetir contraseña.
 * - data-despues-de="id": una fecha tiene que ser posterior a otra.
 *
 * Además, los formularios con data-confirmar="texto" piden confirmación antes de borrar.
 * La validación de verdad se repite en el servidor, esto solo sirve para avisar rápido al usuario.
 */
document.addEventListener('DOMContentLoaded', () => {
    const comprobarReglasExtra = (form) => {
        form.querySelectorAll('[data-igual-a]').forEach((campo) => {
            const otro = document.getElementById(campo.dataset.igualA);
            campo.setCustomValidity(otro && campo.value !== otro.value ? 'No coincide' : '');
        });

        form.querySelectorAll('[data-despues-de]').forEach((campo) => {
            const otro = document.getElementById(campo.dataset.despuesDe);
            const malo = otro && otro.value && campo.value && campo.value <= otro.value;
            campo.setCustomValidity(malo ? 'Fecha no válida' : '');
        });
    };

    document.querySelectorAll('form.needs-validation').forEach((form) => {
        // Revalidar mientras el usuario escribe, una vez que ya ha intentado enviar
        form.addEventListener('input', () => {
            if (form.classList.contains('was-validated')) {
                comprobarReglasExtra(form);
            }
        });

        form.addEventListener('submit', (evento) => {
            comprobarReglasExtra(form);

            if (!form.checkValidity()) {
                evento.preventDefault();
                evento.stopPropagation();
                // Llevar el foco al primer campo con error, útil con lector de pantalla
                const primero = form.querySelector(':invalid');
                if (primero) primero.focus();
            }

            form.classList.add('was-validated');
        });
    });

    document.querySelectorAll('form[data-confirmar]').forEach((form) => {
        form.addEventListener('submit', (evento) => {
            if (!window.confirm(form.dataset.confirmar)) {
                evento.preventDefault();
            }
        });
    });
});
