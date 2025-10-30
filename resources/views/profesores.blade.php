<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Profesores</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body class="bg-light">

    <!-- Menú de navegación con Bootstrap 5 -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Sistema Escolar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="vista_alumnos">Alumnos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vista_materias">Materias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="vista_profesores">Profesores</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container py-5">

        <h1 class="mb-4 text-center">Lista de Profesores</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newprofesor"
            style="margin-bottom: 10px;">
            Agregar Profesor
        </button>
        <!-- Lista de Profesores -->
        <div class="card">
            <div class="card-header">Profesores </div>
            <table id="myTableC" border="1" class="display table table-hover text-center">
                <thead class="tbencabezado">
                    <tr>
                        <td>
                            <strong>
                                Nombre
                            </strong>
                        </td>
                        <td>
                            <strong>
                                Correo
                            </strong>
                        </td>
                        <td>
                            <strong>
                                Acciones
                            </strong>
                        </td>
                        <td>
                            <strong>
                                Materias
                            </strong>
                        </td>
                    </tr>
                </thead>
                @forelse($profesores as $profesor)
                <tr>
                    <td>
                        {{ $profesor->nombre}} {{$profesor->apellido}}
                    </td>
                    <td>
                        {{ $profesor->email }}
                    </td>

                    <td>
                        <button type="button" onclick="updateprofesor('{{ $profesor->id }}')"
                            class="btn btn-success btn-sm">
                            Actualizar
                        </button>

                        <button type="button" onclick="deleteprofesor('{{ $profesor->id }}')"
                            class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </td>
                    <td>
                        <button type="button" onclick="materias('{{ $profesor->id }}')"
                            class="btn btn-success btn-sm">
                            Materias
                        </button>
                    </td>
                </tr>
                @empty
                <li class="list-group-item text-center text-muted">No hay Profesores registrados.</li>
                @endforelse
            </table>

        </div>

        <!-- Modal -->
        <div class="modal fade" id="newprofesor" tabindex="-1" aria-labelledby="nuevo_profesor" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nuevo Profesor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formNewprofesor" action="/nuevo_profesor">
                                @csrf
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" id="nombre" required>
                                </div>

                                <div class="mb-3">
                                    <label for="apellido" class="form-label">Apellidos</label>
                                    <input type="text" class="form-control" name="apellido" id="apellido" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Correo</label>
                                    <input type="email" class="form-control" name="email" id="email">
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="Registrar()" id="btn-new-profesor"
                            class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="updateprofesor" tabindex="-1" aria-labelledby="actualizar_profesor" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar Profesor</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formUpdateprofesor" action="/actualizar_profesor">
                                @csrf
                                <input type="hidden" name="profesor" id="update_profesor">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" id="update_nombre" required>
                                </div>

                                <div class="mb-3">
                                    <label for="apellido" class="form-label">Apellidos</label>
                                    <input type="text" class="form-control" name="apellido" id="update_apellido" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Correo</label>
                                    <input type="email" class="form-control" name="email" id="update_email">
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="Actualizar()" id="btn-update-profesor"
                            class="btn btn-primary">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="updateprofesormateria" tabindex="-1" aria-labelledby="actualizar_profesor" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar Materias del Alumno</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formUpdateprofesor" action="/actualizar_profesor_materia">
                                @csrf
                                <input type="hidden" name="profesor" id="update_profesor_materia">
                                <div class="mb-3">
                                    <label for="update_profesor_nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" id="update_profesor_nombre" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Materias asignadas</label>
                                    <div id="contenedor_materias">
                                        <!-- Aquí se insertarán los checkboxes vía AJAX -->
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="actualizar_materias()" id="btn-update-profesor"
                            class="btn btn-primary">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- ajax-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- sweetalert-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <script language="JavaScript">
        function Registrar() {
            $('#btn-new-profesor').attr('disabled', true);

            if (
                $('#nombre').val() != '' &&
                $('#apellido').val() != '' &&
                $('#email').val() != ''
            ) {
                let nombre = $('#nombre').val();
                let apellido = $('#apellido').val();
                let email = $('#email').val();
                let fecha_nacimiento = $('#fecha_nacimiento').val();

                $.ajax({
                    type: "POST",
                    url: '/nuevo_profesor',
                    data: {
                        'nombre': nombre,
                        'apellido': apellido,
                        'email': email,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        console.log(data.type)
                        console.log(data.message)
                        response_message(data.type, data.message);
                        if (data.type != 'success') {
                            $('#btn-new-profesor').removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        console.log('Código de estado:', xhr.status);
                        console.log('Respuesta del servidor:', xhr.responseText);

                        // Puedes mostrar el error en pantalla
                        response_message('error', 'Error al guardar el profesor: ' + xhr.responseText);
                    }
                });
            } else {
                response_message('error', 'Rellene todos los campos.');
            }
        }

        function updateprofesor(val) {
            $.ajax({
                type: "GET",
                url: '/vista_actualizar_profesor/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)
                    // Cargar datos en el formulario
                    $('#update_profesor').val(data.id);
                    $('#update_nombre').val(data.nombre);
                    $('#update_apellido').val(data.apellido);
                    $('#update_email').val(data.email);
                    // Mostrar el modal
                    $('#updateprofesor').modal('show');
                },
                error: function() {
                    response_message('Error al cargar los datos.');
                }
            });
        }

        function Actualizar() {
            //document.formUpdateprofesor.submit()
            $('#btn-update-profesor').attr('disabled', true);

            if (
                $('#update_profesor').val() != '' &&
                $('#update_nombre').val() != '' &&
                $('#update_apellido').val() != '' &&
                $('#update_email').val() != ''
            ) {
                let profesor = $('#update_profesor').val();
                let nombre = $('#update_nombre').val();
                let apellido = $('#update_apellido').val();
                let email = $('#update_email').val();

                $.ajax({
                    type: "POST",
                    url: '/actualizar_profesor',
                    data: {
                        'profesor': profesor,
                        'nombre': nombre,
                        'apellido': apellido,
                        'email': email,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        response_message(data.type, data.message);
                        if (data.type != 'success') {
                            $('#btn-update-profesor').removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        console.log('Código de estado:', xhr.status);
                        console.log('Respuesta del servidor:', xhr.responseText);

                        // Puedes mostrar el error en pantalla
                        response_message('error', 'Error al guardar el profesor: ' + xhr.responseText);
                    }
                });
            } else {
                response_message('error', 'Rellene todos los campos.');
            }
        }

        function deleteprofesor(val) {
            $.ajax({
                type: "post",
                url: '/eliminar_profesor/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)

                    response_message(data.type, data.message);


                }
            });
        }


        function materias(val) {
            $.ajax({
                type: "GET",
                url: '/vista_materias_profesor/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)

                    $('#update_profesor_materia').val(data.profesor.id);
                    $('#update_profesor_nombre').val(data.profesor.nombre);

                    $('#updateprofesormateria').modal('show');

                    $('#contenedor_materias').empty();

                    data.materias.data.forEach(function(materia) {
                        const checkbox = `
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="materias[]" value="${materia.id}" id="materia_${materia.id}" ${materia.checked ? 'checked' : ''}>
                                            <label class="form-check-label" for="materia_${materia.id}">
                                            ${materia.nombre}
                                            </label>
                                        </div>
                        `;

                        $('#contenedor_materias').append(checkbox);

                    });

                },
                error: function() {
                    response_message('Error al cargar los datos.');
                }
            });
        }

        function actualizar_materias() {
            $('#btn-update-profesor').attr('disabled', true);

            let profesor = $('#update_profesor_materia').val(); // ID oculto

            // Obtener materias seleccionadas
            let materias = [];
            $("input[name='materias[]']:checked").each(function() {
                materias.push($(this).val());
            });

            if (profesor !== '') {
                $.ajax({
                    type: "POST",
                    url: "/actualizar_profesor_materia",
                    data: {
                        'profesor': profesor,
                        'materias': materias,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        response_message(data.type, data.message);
                        if (data.type !== 'success') {
                            $('#btn-update-profesor').removeAttr('disabled');
                        } else {
                            $('#updateprofesormateria').modal('hide');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        response_message('error', 'Error al guardar: ' + xhr.responseText);
                        $('#btn-update-profesor').removeAttr('disabled');
                    }
                });
            } else {
                response_message('error', 'Faltan datos del profesor.');
                $('#btn-update-profesor').removeAttr('disabled');
            }
        }

        function response_message(type, message) {
            if (type == 'success') {
                Swal.fire({
                    title: message,
                    icon: type,
                    //html: 'Redireccionando...',
                    timer: 5000, // Tiempo en milisegundos antes de la redirección
                    timerProgressBar: true,
                    onBeforeOpen: () => {
                        Swal.showLoading()
                        timerInterval = setInterval(() => {
                            const content = Swal.getContent()
                            if (content) {
                                const b = content.querySelector('b')
                                if (b) {
                                    b.textContent = Swal.getTimerLeft()
                                }
                            }
                        }, 100)
                    },
                    onClose: () => {
                        clearInterval(timerInterval)
                    }
                }).then((result) => {
                    if (result.dismiss === Swal.DismissReason.timer) {
                        // Redireccionar después de que se complete el temporizador
                        window.location.reload();
                    }
                    // Redireccionar con boton o fuera del alert
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    title: message,
                    icon: type,
                    //html: 'Redireccionando...',
                    timer: 5000, // Tiempo en milisegundos antes de la redirección
                    timerProgressBar: true,
                    onBeforeOpen: () => {
                        Swal.showLoading()
                        timerInterval = setInterval(() => {
                            const content = Swal.getContent()
                            if (content) {
                                const b = content.querySelector('b')
                                if (b) {
                                    b.textContent = Swal.getTimerLeft()
                                }
                            }
                        }, 100)
                    },
                    onClose: () => {
                        clearInterval(timerInterval)
                    }
                });

            }

        }
    </script>
</body>

</html>