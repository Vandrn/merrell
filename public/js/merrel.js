//URL final
function obtenerURLMerrell(pais) {
    const dominios = {
        'El Salvador': 'sv',
        'Guatemala': 'gt',
        'Costa Rica': 'cr',
        'Panamá': 'pa'
    };
    const dominio = dominios[pais] || pais.toLowerCase().replace(/\s/g, '');
    return `https://merrell.${dominio}/`;
}

//actualiza url por vist
function actualizarLinkMerrell() {
    let pais = '';
    if (window.respuestas && window.respuestas.pais) {
        pais = window.respuestas.pais;
    } else {
        const paisSelect = document.getElementById('pais');
        if (paisSelect) pais = paisSelect.value;
    }

    const url = obtenerURLMerrell(pais);

    const link12 = document.getElementById('link-merrell-final-12');
    const link13 = document.getElementById('link-merrell-final-13');

    if (link12) {
        link12.href = url;
    }
    if (link13) {
        link13.href = url;
    }

    console.log(`✔ Link Merrell actualizado a: ${url}`);
}


// Recopila todos los datos del formulario y los envía al backend
function enviarRespuestas() {
    const data = {
        pais: document.getElementById('pais').value,
        ciudad: document.getElementById('ciudad').value, // Enviar como ciudad
        nombre: document.getElementById('nombre').value,
        correo: document.getElementById('correo').value,
        preg_01: window.respuestas?.preg_01 || '',
        no_preg_01_01: window.respuestas?.no_preg_01_01 || '',
        no_preg_01_02: window.respuestas?.no_preg_01_02 || '',
        si_preg_01_01: window.respuestas?.si_preg_01_01 || '',
        si_preg_01_02: window.respuestas?.si_preg_01_02 || '',
        preg_02: window.respuestas?.preg_02 || '',
        no_preg_02_01: window.respuestas?.no_preg_02_01 || '',
        no_preg_02_02: window.respuestas?.no_preg_02_02 || '',
        si_preg_02_01: window.respuestas?.si_preg_02_01 || '',
        preg_03: window.respuestas?.preg_03 || '',
    };

    fetch('/merrell/enviar', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
        .then(response => response.json())
        .then(res => {
            if (res.mensaje) {
                alert(res.mensaje);
                // Aquí puedes mostrar la pantalla final o redirigir
            } else {
                alert('Error: ' + (res.error || 'Ocurrió un error'));
            }
        })
        .catch(err => {
            alert('Error de conexión');
        });
}
// Variable global para respuestas y mostrarVista
let respuestas;
window.mostrarVista = function (numero) {
    document.querySelectorAll('.form-section').forEach(section => {
        section.classList.remove('active');
    });
    const target = document.getElementById(`form-vista-${numero}`);
    if (target) target.classList.add('active');

    // Actualizar link de Merrell al llegar a la vista 12
    if (numero === 12 || numero === 13) {
        actualizarLinkMerrell();
    }
};

// Selección múltiple para vista 9 (¿En dónde la vio?)
document.addEventListener('click', function (e) {
    if (e.target && e.target.closest('#donde-vio-options') && e.target.classList.contains('rating-btn')) {
        e.target.classList.toggle('selected');
        // Mostrar campo "Otro" si corresponde
        if (e.target.dataset.value === 'Otro') {
            const campoOtro = document.getElementById('campo-otro-donde-vio');
            campoOtro.classList.toggle('d-none', !e.target.classList.contains('selected'));
        }
    }
});

window.guardarDondeVioYContinuar = function () {
    const btns = document.querySelectorAll('#donde-vio-options .rating-btn.selected');
    let seleccionados = [];
    let otroValor = '';
    btns.forEach(btn => {
        if (btn.dataset.value === 'Otro') {
            otroValor = document.getElementById('otro_donde_vio').value;
            if (otroValor) seleccionados.push(otroValor);
        } else {
            seleccionados.push(btn.dataset.value);
        }
    });
    respuestas.si_preg_02_01 = seleccionados;
    mostrarVista(12);
};
document.addEventListener("DOMContentLoaded", function () {
    respuestas = {
        id: generarID(),
        pais: '',
        ciudad: '', // aquí se guardará el departamento como ciudad
        nombre: '',
        correo: '',
        preg_01: '',       // conoce marca (primera pregunta)
        no_preg_01_01: '', // vio producto
        no_preg_01_02: '', // le ofrecieron
        si_preg_01_01: '', // lo que le gustó
        si_preg_01_02: '', // lo que no le gustó
        preg_02: '',       // vio publicidad
        no_preg_02_01: '', // desea info
        no_preg_02_02: '', // correo para info
        si_preg_02_01: '', // medio que lo vio 
        preg_03: ''        // comentario final
    };

        // Validación de vista 2 (datos iniciales)
        window.validarDatosInicialesYContinuar = function () {
            const pais = document.getElementById('pais').value.trim();
            const ciudad = document.getElementById('ciudad').value.trim();
            const nombre = document.getElementById('nombre').value.trim();
            // correo es opcional
            let valido = true;
            let mensaje = '';
            if (!pais) {
                valido = false;
                mensaje += 'Por favor selecciona el país.\n';
            }
            if (!ciudad) {
                valido = false;
                mensaje += 'Por favor selecciona la ciudad/departamento.\n';
            }
            if (!nombre) {
                valido = false;
                mensaje += 'Por favor ingresa tu nombre.\n';
            }
            if (!valido) {
                alert(mensaje);
                return;
            }
            // Si todo está bien, guardar y avanzar
            respuestas.pais = pais;
            respuestas.ciudad = ciudad;
            respuestas.nombre = nombre;
            respuestas.correo = document.getElementById('correo').value.trim();
            mostrarVista(3);
        }
    // Se elimina la redefinición de mostrarVista aquí para evitar sobrescribir la versión que actualiza el link

    window.registrarRespuesta = function (campo, valor) {
        console.log('registrarRespuesta:', campo, valor);
        // Asignar correctamente los campos
        if (campo === 'conoce_marca') {
            respuestas.preg_01 = valor; // SIEMPRE guardar en preg_01
            if (valor === 'Sí') {
                mostrarVista(4);
            } else {
                mostrarVista(6);
            }
        } else if (campo === 'publicidad') {
            respuestas.preg_02 = valor;
            if (valor === 'Sí') {
                mostrarVista(9);
            } else {
                mostrarVista(10);
            }
        } else if (campo === 'quiere_info') {
            respuestas.no_preg_02_01 = valor;
            if (valor === 'Sí') {
                mostrarVista(11);
            } else {
                mostrarVista(12);
            }
        } else if (campo === 'visualizo_producto') {
            respuestas.no_preg_01_01 = valor;
        } else if (campo === 'ofrecimiento') {
            respuestas.no_preg_01_02 = valor;
        }
    };

    // Botones Sí/No tipo rating
    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('yesno-btn')) {
            const group = e.target.parentElement;
            group.querySelectorAll('.yesno-btn').forEach(btn => btn.classList.remove('selected'));
            e.target.classList.add('selected');
            // Identificar el grupo de pregunta
            if (group.id === 'yesno-options') {
                window.registrarRespuesta('conoce_marca', e.target.dataset.value);
            } else if (group.parentElement.id === 'form-vista-6') {
                window.registrarRespuesta('visualizo_producto', e.target.textContent.trim());
            } else if (group.parentElement.id === 'form-vista-7') {
                window.registrarRespuesta('ofrecimiento', e.target.textContent.trim());
            } else if (group.parentElement.id === 'form-vista-8') {
                window.registrarRespuesta('publicidad', e.target.textContent.trim());
            } else if (group.parentElement.id === 'form-vista-10') {
                window.registrarRespuesta('quiere_info', e.target.textContent.trim());
            }
        }
    });

    window.guardarGustoYContinuar = function () {
        const btns = document.querySelectorAll('#gusto-options .rating-btn.selected');
        let seleccionados = [];
        btns.forEach(btn => {
            if (btn.dataset.value === 'Otro') {
                const otro = document.getElementById('otro_gusto').value;
                if (otro) seleccionados.push(otro);
            } else {
                seleccionados.push(btn.dataset.value);
            }
        });
        respuestas.si_preg_01_01 = seleccionados;
        mostrarVista(5);
    };

    window.guardarNoGustoYContinuar = function () {
        const btns = document.querySelectorAll('#no-gusto-options .rating-btn.selected');
        let seleccionados = [];
        btns.forEach(btn => {
            if (btn.dataset.value === 'Otro') {
                const otro = document.getElementById('otro_no_gusto').value;
                if (otro) seleccionados.push(otro);
            } else {
                seleccionados.push(btn.dataset.value);
            }
        });
        respuestas.si_preg_01_02 = seleccionados;
        mostrarVista(8);
    };

    window.registrarCorreoInfoYContinuar = function () {
        const correoInfo = document.getElementById('correo_info').value;
        respuestas.no_preg_02_02 = correoInfo; // Guardar correo para info en el campo correcto
        mostrarVista(12);
    };

    window.enviarRespuestas = function () {
        const pais = document.getElementById('pais').value;
        const ciudad = document.getElementById('ciudad').value;
        const nombre = document.getElementById('nombre').value;
        const correo = document.getElementById('correo').value;
        const comentario = document.getElementById('comentarios').value;

        respuestas.pais = pais;
        respuestas.ciudad = ciudad; // Guardar departamento en ciudad
        respuestas.nombre = nombre;
        respuestas.correo = correo;
        respuestas.preg_03 = comentario; // Guardar comentario final en preg_03

        // Establecer link final según país
        const link = document.getElementById("link-merrell-final");
        if (link && pais) {
            const url = obtenerURLMerrell(pais);
            link.href = url;
            link.innerText = url;
        }

        // Enviar ciudad (departamento) correctamente
        fetch('/merrell/enviar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(respuestas)
        }).then(response => {
            if (response.ok) {
                alert("¡Gracias por tu respuesta!");
                mostrarVista(13); // Mostrar vista final
            } else {
                alert("Ocurrió un error al enviar.");
            }
        }).catch(err => {
            console.error(err);
            alert("Error de red.");
        });


    };

    // Selección múltiple tipo rating y mostrar campo "Otro"
    document.addEventListener('click', function (e) {
        // Gusto
        if (e.target && e.target.classList.contains('rating-btn') && e.target.parentElement.id === 'gusto-options') {
            e.target.classList.toggle('selected');
            if (e.target.dataset.value === 'Otro') {
                const campoOtro = document.getElementById('campo-otro-gusto');
                campoOtro.classList.toggle('d-none', !e.target.classList.contains('selected'));
            }
        }
        // No gusto
        if (e.target && e.target.classList.contains('rating-btn') && e.target.parentElement.id === 'no-gusto-options') {
            e.target.classList.toggle('selected');
            if (e.target.dataset.value === 'Otro') {
                const campoOtro = document.getElementById('campo-otro-no-gusto');
                campoOtro.classList.toggle('d-none', !e.target.classList.contains('selected'));
            }
        }
    });

    function generarID() {
        return 'id-' + Math.random().toString(36).substr(2, 9);
    }
});
