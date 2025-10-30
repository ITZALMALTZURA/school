<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Materias</title>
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
                        <a class="nav-link" href="vista_alumnos">Alumnos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="vista_materias">Materias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vista_profesores">Profesores</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container py-5">

        <h1 class="mb-4 text-center">Lista de Materias</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newmateria"
            style="margin-bottom: 10px;">
            Agregar Materia
        </button>
        <!-- Lista de Materias -->
        <div class="card">
            <div class="card-header">Materias </div>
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
                                Descripccion
                            </strong>
                        </td>

                        <td>
                            <strong>
                                Acciones
                            </strong>
                        </td>
                    </tr>
                </thead>
                @forelse($materias as $materia)
                <tr>
                    <td>
                        {{ $materia->nombre}}
                    </td>
                    <td>
                        {{ $materia->descripcion }}
                    </td>

                    <td>
                        <button type="button" onclick="updatemateria('{{ $materia->id }}')"
                            class="btn btn-success btn-sm">
                            Actualizar
                        </button>
                  
                        <button type="button" onclick="deletemateria('{{ $materia->id }}')"
                            class="btn btn-danger btn-sm">
                            Eliminar
                        </button>
                    </td>
                </tr>
                @empty
                <li class="list-group-item text-center text-muted">No hay Materias registradas.</li>
                @endforelse
            </table>

        </div>

        <!-- Modal -->
        <div class="modal fade" id="newmateria" tabindex="-1" aria-labelledby="nueva_materia" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Nueva Materia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formNewmateria" action="/nueva_materia">
                                @csrf
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" id="nombre" required>
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Descripccion</label>
                                    <textarea class="form-control" name="descripcion" id="descripcion"></textarea>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="Registrar()" id="btn-new-materia"
                            class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="updatemateria" tabindex="-1" aria-labelledby="actualizar_materia" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar Materia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <form method="POST" name="formUpdatemateria" action="/actualizar_materia">
                                @csrf
                                <input type="hidden" name="materia" id="update_materia">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" name="nombre" id="update_nombre" required>
                                </div>

                                <div class="mb-3">
                                    <label for="update_descripcion" class="form-label">Descripccion</label>
                                    <textarea class="form-control" name="descripcion" id="update_descripcion"></textarea>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" onclick="Actualizar()" id="btn-update-materia"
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
            $('#btn-new-materia').attr('disabled', true);

            if (
                $('#nombre').val() != '' &&
                $('#descripcion').val() != ''
            ) {
                let nombre = $('#nombre').val();
                let descripcion = $('#descripcion').val();

                $.ajax({
                    type: "POST",
                    url: '/nueva_materia',
                    data: {
                        'nombre': nombre,
                        'descripcion': descripcion,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        console.log(data.type)
                        console.log(data.message)
                        response_message(data.type, data.message);
                        if (data.type != 'success') {
                            $('#btn-new-materia').removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        console.log('Código de estado:', xhr.status);
                        console.log('Respuesta del servidor:', xhr.responseText);

                        // Puedes mostrar el error en pantalla
                        response_message('error', 'Error al guardar el materia: ' + xhr.responseText);
                        $('#btn-new-materia').removeAttr('disabled');
                    }
                });
            } else {
                response_message('error', 'Rellene todos los campos.');
                $('#btn-new-materia').removeAttr('disabled');
            }
        }



        function updatemateria(val) {
            $.ajax({
                type: "GET",
                url: '/vista_actualizar_materia/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)
                    // Cargar datos en el formulario
                    $('#update_materia').val(data.id);
                    $('#update_nombre').val(data.nombre);
                    $('#update_descripcion').val(data.descripcion);
                    // Mostrar el modal
                    $('#updatemateria').modal('show');
                },
                error: function() {
                    alert('Error al cargar los datos.');
                }
            });
        }

        function Actualizar() {
            //document.formUpdatemateria.submit()
            $('#btn-update-materia').attr('disabled', true);

            if (
                $('#update_materia').val() != '' &&
                $('#update_nombre').val() != '' &&
                $('#update_descripcion').val() != ''
            ) {
                let materia = $('#update_materia').val();
                let nombre = $('#update_nombre').val();
                let descripcion = $('#update_descripcion').val();

                $.ajax({
                    type: "POST",
                    url: '/actualizar_materia',
                    data: {
                        'materia': materia,
                        'nombre': nombre,
                        'descripcion': descripcion,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        console.log(data);
                        response_message(data.type, data.message);
                        if (data.type != 'success') {
                            $('#btn-update-materia').removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error AJAX:', error);
                        console.log('Código de estado:', xhr.status);
                        console.log('Respuesta del servidor:', xhr.responseText);

                        // Puedes mostrar el error en pantalla
                        response_message('error', 'Error al guardar el materia: ' + xhr.responseText);
                        $('#btn-update-materia').removeAttr('disabled');
                    }
                });
            } else {
                response_message('error', 'Rellene todos los campos.');
                $('#btn-update-materia').removeAttr('disabled');
            }
        }

        function deletemateria(val) {
            $.ajax({
                type: "post",
                url: '/eliminar_materia/' + val,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    console.log(data)

                    response_message(data.type, data.message);


                }
            });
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