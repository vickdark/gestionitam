/**
 * DataTables Helper para InfraestructuraTech
 * Centraliza la configuración y el estilo de las tablas en todo el sistema.
 */

window.initDataTable = function(selector, options) {
    const defaults = {
        ajax: {
            url: "",
            dataSrc: "data"
        },
        columns: [],
        language: {
            url: (window.BASE_URL || "") + "/public/i18n/es-ES.json"
        },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row mt-3"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        responsive: true,
        autoWidth: false,
        pageLength: 10,
        order: [[0, 'desc']],
        serverSide: false,
        processing: true,
        columnDefs: [
            { responsivePriority: 1, targets: 0 },
            { responsivePriority: 2, targets: -1 }
        ],
        drawCallback: function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    };

    // Combinar defaults con las opciones proporcionadas
    const config = $.extend(true, {}, defaults, options);

    // Inicializar la tabla
    const table = $(selector).DataTable(config);

    return table;
};

/**
 * Generador de botones de acción común
 */
window.dtActionButtons = function(id, actions = ['show', 'edit', 'delete']) {
    let html = '<div class="text-end text-nowrap">';
    
    if (actions.includes('show')) {
        html += `
            <button class="btn btn-sm btn-light border ver" data-id="${id}" title="Ver Detalle">
                <i class="fa fa-eye text-info"></i>
            </button>
        `;
    }

    if (actions.includes('edit')) {
        html += `
            <button class="btn btn-sm btn-light border editar" data-id="${id}" title="Editar">
                <i class="fa fa-edit text-warning"></i>
            </button>
        `;
    }
    
    if (actions.includes('delete')) {
        html += `
            <button class="btn btn-sm btn-light border eliminar" data-id="${id}" title="Eliminar">
                <i class="fa fa-trash text-danger"></i>
            </button>
        `;
    }
    
    html += '</div>';
    return html;
};

/**
 * Función global para eliminar registros con confirmación
 * @param {string} apiUrl - URL de la API para el DELETE
 * @param {DataTable} tableInstance - Instancia de la tabla para recargar
 * @param {number|string} id - ID del registro a eliminar
 */
window.deleteRecord = function(apiUrl, tableInstance, id) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Esta acción no se puede deshacer",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#4f46e5", // Color primario del sistema
        cancelButtonColor: "#64748b",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        reverseButtons: true,
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return axios.delete(`${apiUrl}/${id}`)
                .then(response => {
                    return response.data;
                })
                .catch(error => {
                    Swal.showValidationMessage(
                        `Error: ${error.response?.data?.message || 'No se pudo eliminar el registro'}`
                    );
                });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: "Eliminado",
                text: result.value.message || "Registro eliminado correctamente",
                icon: "success",
                timer: 2000,
                showConfirmButton: false
            });
            if (tableInstance) tableInstance.ajax.reload();
        }
    });
};
