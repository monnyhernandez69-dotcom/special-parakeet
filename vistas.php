<?php
 
include("conexion.php");

$frm = $_POST['frm']?? '';
switch ($frm) {
    case'Ejercicio1':
           ejercicio1();
      break;
        case 'Ejercicio2':
               ejercicio2();
        break;
         case'Ejercicio3':
               ejercicio3();
      break;
        case 'Ejercicio4':
               ejercicio4();
        break;
         case'Ejercicio5':
               ejercicio5();
      break;
        case 'Ejercicio6':
               ejercicio6();
        break;
         case'Ejercicio7':
               ejercicio7();
      break;
        case 'Ejercicio8':
               ejercicio8();
        break;
         case'Ejercicio9':
               ejercicio9();
      break;
        case 'Ejercicio10':
               ejercicio10();
        break;
         case'Ejercicio11':
               ejercicio11();
      break;
        case 'Ejercicio12':
               ejercicio12();
        break;
         case'Ejercicio13':
               ejercicio13();
      break;
        case 'Ejercicio14':
               ejercicio14();
        break;
         case'Ejercicio15':
               ejercicio15();
      break;
        case 'Ejercicio16':
               ejercicio16();
        break;
         case'Ejercicio17':
               ejercicio17();
      break;
        case 'Ejercicio18':
               ejercicio18();
        break;
         case'Ejercicio19':
               ejercicio19();
      break;
        case 'Ejercicio20':
               ejercicio20();
        break;
   
}


function ejercicio1(){
 ?>   
   
<div class="text-center mt-4">

    <a href="javascript:Ejercicio1R(2,'boton1')" id="lnkNuevo" class="btn btn-link text-success">
        Opcion 1
    </a>

    <a href="javascript:Ejercicio1R(3,'boton2')" id="lnkGuardar" class="btn btn-link text-primary">
         Opcion 2
    </a>

    <a href="javascript:Ejercicio1R(4,'boton3')" id="lnkCancelar" class="btn btn-link text-danger">
         Opcion 3
    </a>

</div>

<!--- agregar div----->
<div id="Contenedor1" class="text-center mt-4"></div>
<div id="Contenedor2" class="text-center mt-4"></div>
<div id="Contenedor3" class="text-center mt-4"></div>
 <?php
}


function ejercicio2(){
    ?>
<h3 class="text-center mb-4">
               Ejercicio 2
            </h3>

            <form>

                <div class="mb-3">
                    <label  class="form-label">
                        Ingrese el valor:
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtBusqueda" name=txtBusqueda >
                </div>

                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary"
                            id="btnBuscar"
                             onclick="Ejercicio2()"
                            >
                        Buscar
                    </button>
                </div>
<div id="Contenedor2" class="text-center mt-4"></div>

            </form>

<?php 
}


function ejercicio3(){
    ?>
    
    <div class="col-md-6">

            <h3 class="text-center mb-4">
                Registro de Persona
            </h3>

            <form id="frmPersona">

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="txtNombre" class="form-label">
                        Nombre
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtNombre" name=txtNombre
                           placeholder="Ingrese su nombre"
                           required>
                </div>

                <!-- Edad -->
                <div class="mb-3">
                    <label for="txtEdad" class="form-label">
                        Edad
                    </label>

                    <input type="number"
                           class="form-control"
                           id="txtEdad" name=txtEdad
                           min="1"
                           max="120"
                           placeholder="Ingrese su edad"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary"
                            id="btnGuardar"
                            onclick="Ejercicio3R(4)">
                        Guardar
                    </button>
                </div>

            </form>
<div id="Contenedor3" class="mt-3"></div>
<?php
}

function ejercicio4(){
    ?>
    <div class="col-md-6">

            <h3 class="text-center mb-4">
                Registro de Persona
            </h3>

             <form id="frmPersona" method="POST" action="Ejercicio4.php">

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="txtNombre" class="form-label">
                        Nombre
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtNombre" name=txtNombre
                           placeholder="Ingrese su nombre"
                           required>
                </div>

                <!-- Edad -->
                <div class="mb-3">
                    <label for="txtEdad" class="form-label">
                        Edad
                    </label>

                    <input type="number"
                           class="form-control"
                           id="txtEdad" name=txtEdad
                           min="1"
                           max="120"
                           placeholder="Ingrese su edad"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary"
                            id="btnGuardar">
                        Guardar
                    </button>
                </div>

            </form>

<?php
}

function ejercicio5(){
    ?>
    EJERCICIO 5:
    <div class="col-md-6">

            <h3 class="text-center mb-4">
                Registro de Persona
            </h3>

            <form id="frmPersona" method="GET" action="ejercicio5.php">

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="txtNombre" class="form-label">
                        Nombre
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtNombre" name=txtNombre
                           placeholder="Ingrese su nombre"
                           required>
                </div>

                <!-- Edad -->
                <div class="mb-3">
                    <label for="txtEdad" class="form-label">
                        Edad
                    </label>

                    <input type="number"
                           class="form-control"
                           id="txtEdad" name=txtEdad
                           min="1"
                           max="120"
                           placeholder="Ingrese su edad"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary"
                            id="btnGuardar">
                        Guardar
                    </button>
                </div>

            </form>
<?php
}


function ejercicio6(){
    ?>
    EJERCICIO 3:
    <div class="col-md-6">

            <h3 class="text-center mb-4">
                Registro de Persona
            </h3>

            <form id="frmPersona">

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="txtNombre" class="form-label">
                        Nombre
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtNombre" name=txtNombre
                           placeholder="Ingrese su nombre"
                           required>
                </div>

                <!-- Edad -->
                <div class="mb-3">
                    <label for="txtEdad" class="form-label">
                        Edad
                    </label>

                    <input type="number"
                           class="form-control"
                           id="txtEdad" name=txtEdad
                           min="1"
                           max="120"
                           placeholder="Ingrese su edad"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary"
                            id="btnGuardar"
                            onclick="Ejercicio6R(2)">
                        Guardar
                    </button>
                </div>
            </form>

<?php
}

function ejercicio7(){
    ?>
    <h3 class="text-center mb-4">
        Mostrar Productos
    </h3>

    <div class="d-grid">
        <button type="button"
                class="btn btn-primary"
                onclick="Ejercicio7R(2)">
            Mostrar Productos
        </button>
    </div>

    <div id="Contenedor1" class="mt-3"></div>

<?php
}



function ejercicio8(){
    ?>
    

        <div class="col-md-6">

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
                           name="txtNombre"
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
                           name="txtEmail"
                           placeholder="ejemplo@correo.com"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="button"onclick="Ejercicio8R(2)"
                            class="btn btn-primary"
                            id="btnGuardar">
                        Guardar
                    </button>
                </div>

            </form>

        </div>
<div id="Contenedor1" class="mt-3"></div>
<?php
}

function ejercicio9(){
    ?>
    <div class="col-md-6">

    <h3 class="text-center mb-4">
        Actualizar Email
    </h3>

    <form>

        <div class="mb-3">
            <label class="form-label">
                ID
            </label>

            <input type="number"
                   class="form-control"
                   id="txtId"
                   placeholder="Ingrese el ID">
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nuevo Correo Electrónico
            </label>

            <input type="email"
                   class="form-control"
                   id="txtEmail"
                   placeholder="ejemplo@correo.com">
        </div>

        <div class="d-grid">
            <button type="button"
                    class="btn btn-primary"
                    onclick="Ejercicio9R(2)">
                Actualizar
            </button>
        </div>

    </form>

</div>

<div id="Contenedor1" class="mt-3"></div>


<?php
}

function ejercicio10(){
    ?>
   <div class="col-md-6">

    <h3 class="text-center mb-4">
        Eliminar Usuario
    </h3>

    <div class="mb-3">
        <label class="form-label">
            ID
        </label>

        <input type="number"
               class="form-control"
               id="txtId"
               placeholder="Ingrese el ID">
    </div>

    <div class="d-grid">
        <button type="button"
                class="btn btn-danger"
                onclick="Ejercicio10R(2)">
            Eliminar
        </button>
    </div>

</div>

<div id="Contenedor1" class="mt-3"></div>

<?php
}

function ejercicio11(){
    ?>
    <div class="col-md-6">

    <h3 class="text-center mb-4">
        Insertar Usuario
    </h3>

    <form>

        <div class="mb-3">
            <label class="form-label">
                Nombre
            </label>

            <input type="text"
                   class="form-control"
                   id="txtNombre"
                   placeholder="Ingrese su nombre">
        </div>

        <div class="mb-3">
            <label class="form-label">
                Correo Electrónico
            </label>

            <input type="email"
                   class="form-control"
                   id="txtEmail"
                   placeholder="ejemplo@correo.com">
        </div>

        <div class="d-grid">
            <button type="button"
                    class="btn btn-primary"
                    onclick="Ejercicio11R(2)">
                Guardar
            </button>
        </div>

    </form>

</div>

<div id="Contenedor1" class="mt-3"></div>


<?php
}

function ejercicio12(){
    ?>
    
 <div class="col-md-6 mb-4">

            <h3 class="text-center mb-4">
                Registro de Producto
            </h3>

            <form id="frmProducto">

                <!-- Nombre -->
                <div class="mb-3">
                    <label for="txtNombre" class="form-label">
                        Nombre del Producto
                    </label>

                    <input type="text"
                           class="form-control"
                           id="txtNombre"
                           name="txtNombre"
                           placeholder="Ingrese el nombre del producto"
                           required>
                </div>

                <!-- Precio -->
                <div class="mb-3">
                    <label for="txtPrecio" class="form-label">
                        Precio
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">$</span>

                        <input type="number"
                               class="form-control"
                               id="txtPrecio"
                               name="txtPrecio"
                               step="0.01"
                               min="0"
                               placeholder="0.00"
                               required>
                    </div>
                </div>

                <!-- Existencia -->
                <div class="mb-3">
                    <label for="txtExistencia" class="form-label">
                        Existencia
                    </label>

                    <input type="number"
                           class="form-control"
                           id="txtExistencia"
                           name="txtExistencia"
                           min="0"
                           placeholder="Cantidad disponible"
                           required>
                </div>

                <!-- Botón -->
                <div class="d-grid">
                    <button type="button"
                            class="btn btn-primary"
                            id="btnGuardar"
                            onclick="Ejercicio12R(2)">
                        Guardar Producto
                    </button>
                </div>

            </form>
            <div id="Contenedor1" class="mt-3"></div>

        </div>

<?php
}

function ejercicio13(){
    ?>
    echo "Ejercicio 2";

<?php
}

function ejercicio14(){
    ?>
    echo "Ejercicio 2";

<?php
}

function ejercicio15(){
    ?>
    echo "Ejercicio 2";

<?php
}
function ejercicio16(){

   include('conexion.php');
   $sql="SELECT * FROM trabajo";
   $result=mysqli_query($link,$sql);

   if(mysqli_num_rows($result)>0){
        echo "<table class='table table-bordered'>
        <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Editar</th>
        </tr>";

        while($row=mysqli_fetch_assoc($result)){
            echo "<tr><td>".$row['id']."</td><td>".$row['nombre']."</td><td>".$row['email']."</td><td><a href='javascript:editarUsuario(2,".$row['id'].")' class='btn btn-sm btn-outline-primary'>Editar</a></td></tr>";
        }

        echo "</table>";
   }


}
function ejercicio17(){
    ?>
    echo "Ejercicio 2";

<?php
}

function ejercicio18(){
    ?>
    echo "Ejercicio 2";

<?php
}

function ejercicio19(){
    ?>
    echo "Ejercicio 2";

<?php
}

function ejercicio20(){
    ?>
    echo "Ejercicio 2";

<?php
}
