// Declaración de variables globales
let id;

let process;
// Verificamos que todos los elementos del DOM han sido cargado corectamente

document.addEventListener('DOMContentLoaded', () => {
    cargaDatos('categorias');
    cargaDatos('medicamentos');
    cargaDatos('lotesinventario');

    // Establecemos el evento clic a las filas de la tabla
    document.getElementById('farmaceuticaTable').addEventListener("click", (e) => {
        const fila = e.target.closest('tr');
        // verificamos si la fila existe y si no es la fila del THEAD
        if(fila && fila.parentElement.tagName !== "THEAD") {
            id = fila.dataset.id;
            fila.style.background = 'lightgrey'
        }
    });

    document.addEventListener('submit', (e) => {
        e.preventDefault() // permitir que se realice la carga al tener el boton

        guardar();
    });

    // BOTONES DE AGREGAR
    document.getElementById('btnAgregar').addEventListener('click', () => {
        process = 'new';
        document.getElementById("modalMedicamentos").showModal();
    })

    document.getElementById('btnCancelar').addEventListener('click', () => {
        document.getElementById("modalMedicamentos").close();
    })

    document.getElementById('btn').addEventListener('click', () => {
        document.getElementById("modalMedicamentos").close();
    })


    document.getElementById('btnAgregar2').addEventListener('click', () => {
        process = 'new';
        document.getElementById("modalCategorias").showModal();
    })

    document.getElementById('btnCancelar').addEventListener('click', () => {
        document.getElementById("modalCategorias").close();
    })

    document.getElementById('btn').addEventListener('click', () => {
        document.getElementById("modalCategorias").close();
    })


    document.getElementById('btnAgregar3').addEventListener('click', () => {
        process = 'new';
        document.getElementById("modalLotes").showModal();
    })

    document.getElementById('btnCancelar').addEventListener('click', () => {
        document.getElementById("modalLotes").close();
    })

    document.getElementById('btn').addEventListener('click', () => {
        document.getElementById("modalLotes").close();
    })
});

function cargaDatos(v) {
    const fd = new FormData();
    fd.append('datos', v);
    fetch('carga_datos.php', {
        method: 'POST',
        body: fd
    }) 
    .then(response => response.json())
    .then(data => {
        
        let body = ''

        if (v == 'medicamentos') {
            for (let i = 0; i <data.length; i++) {
            body += `

            <tr data-id="${data[i].codigo}">
                <td>${data[i].codigo}</td>
                <td>${data[i].nombre_comercial}</td>
                <td>${data[i].nombre_generico}</td>
                <td>${data[i].forma_farmaceutica}</td>
                <td>${data[i].concentracion}</td>
                <td>${data[i].receta}</td>
            </tr>
            `;
        }
        document.getElementById('datamedicamentos').innerHTML = body;
    }
    else if (v == 'categorias') {
        for (let i = 0; i <data.length; i++) {
        body += `

            <tr data-id="${data[i].id_categoria}">
                <td>${data[i].id_categoria}</td>
                <td>${data[i].nombre_categoria}</td>
            </tr>
            `;
        }
        document.getElementById('datacategorias').innerHTML = body;
    }
    else if (v == 'lotesinventario') {
        for (let i = 0; i <data.length; i++) {
            body += `

            <tr data-id="${data[i].id_lote}">
                <td>${data[i].numero_de_lote}</td>
                <td>${data[i].fecha_de_ingreso}</td>
                <td>${data[i].fecha_de_caducidad}</td>
                <td>${data[i].cantidad_stock}</td>
                <td>${data[i].ubicacion_almacen}</td>
                <td>${data[i].precio_compra}</td>
                <td>${data[i].precio_venta}</td>
                <td>${data[i].estado}</td>
            </tr>
            `;
        }
        document.getElementById('datalotes').innerHTML = body;
    }      
    })
    .catch(error => console.error('Error:', error));
};
    
function guardar () {
    const fd = new FormData(document.getElementById('formFarmaceutica'));
    fd.append('process', process);
    fd.append('id', id);

    fetch('guardar.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        // la linea nos servira para quitar la seleccion de un registro de la tabla
        id = null;
        cargaDatos();
        console.log(data);
    });
}