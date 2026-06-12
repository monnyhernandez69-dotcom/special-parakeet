<?php
include ('conexion.php');
$nombre=$_POST['nombre'];

?>
< <div class="col-md-6">

            <h3 class="text-center mb-4">
                Registro de Usuario
            </h3>

            <form id="frmUsuario">

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="txtNombre" class="form-label">
                        Nombre
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtNombre"
                           name="txtNombre" <?php echo $nombre;?>
                           placeholder="Ingrese su nombre"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="txtEmail" class="form-label">
                        Correo Electrónico
                    </label>

                    <input type="email"
                           class="form-control"
                           id="txtEmail"
                           name="txtEmail"<?php echo $email;?>
                           placeholder="ejemplo@correo.com"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="button"onclick="Ejercicio16R(2,<?php echo $id;?>)"
                            class="btn btn-primary"
                            id="btnGuardar">
                        Guardar
                    </button>
                </div>

            </form>

        </div>
<div id="Contenedor2" class="mt-3"></div>