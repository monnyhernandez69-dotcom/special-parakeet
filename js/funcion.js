
function menu(div,frm){
 
    contenedor=SeleccionarDiv(div);
    parametros={
        "frm":frm
    }
   
       $.ajax({
        type: "POST",
        url: "vistas.php",
        data: parametros,
       success: function (response) {
            contenedor.innerHTML=response
        }
    });
}
 
function SeleccionarDiv(div){
    switch(div){
case 1:
      contenedor=document.getElementById('contenido');
      break;
        case 2:
    contenedor=document.getElementById('Contenedor1');
  break;
  case 3:
    contenedor=document.getElementById('Contenedor2');
    break;
case 4:
    contenedor=document.getElementById('Contenedor3');
    break;
  }
return contenedor;
 
}
function Ejercicio1R(div,opcionBoton){
    contenedor=SeleccionarDiv(div);
    parametros={"opcionBoton":opcionBoton}

$.ajax({
    type: "POST",
    url: "Ejercicio1.php",
    data: parametros ,
    success: function (response) {
     contenedor.innerHTML=response
    }
});
}

function Ejercicio2(div){

    texto = document.getElementById("txtBusqueda").value;

    $.ajax({
        type: "POST",
        url: "Ejercicio2.php",
        data: {
            txtBusqueda: texto
        },
        success: function(response){
            document.getElementById("Contenedor2").innerHTML = response;
        }
    });


}
function Ejercicio3R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;
    edad = document.getElementById("txtEdad").value;

    parametros = {
        txtNombre: nombre,
        txtEdad: edad
    };

    $.ajax({
        type: "POST",
        url: "procesar.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}
function Ejercicio8R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;
    email = document.getElementById("txtEmail").value;

    parametros={"nombre":nombre, "email":email}
    

    $.ajax({
        type: "POST",
        url: "Ejercicio8.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio7R(div){

    contenedor = SeleccionarDiv(div);
$.ajax({
    type: "POST",
    url: "Ejercicio7.php",
    data: "parametros",
    success: function (response) {
    contenedor.innerHTML = response;
    }
});

}

function editarUsuario(div,id){
    contenedor=SeleccionarDiv(div);
 
parametros={"id":id }
 
    $.ajax({
        type: "POST",
        url: "Editarusuario.php",
        data: parametros,
        success: function (response) {
            contenedor.innerHTML=response
        }
    });
 
      }
    function Ejercicio16R(div,id){

    contenedor=SeleccionarDiv(div);
 
    nombre=document.getElementById('txtNombre').value;
    email=document.getElementById('txtEmail').value;
 
parametros={"nombre":nombre,"email":email,"id":id }
 
    $.ajax({
        type: "POST",
        url: "Ejercicio8.php",
        data: parametros,
        success: function (response) {
            contenedor.innerHTML=response
        }
    });
 
}

function Ejercicio9R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById("txtId").value;
    email = document.getElementById("txtEmail").value;

    parametros = {
        "id": id,
        "email": email
    };

    $.ajax({
        type: "POST",
        url: "actualizar.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio10R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById("txtId").value;

    parametros = {
        "id": id
    };

    $.ajax({
        type: "POST",
        url: "eliminar.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio11R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;
    email = document.getElementById("txtEmail").value;

    parametros = {
        "nombre": nombre,
        "email": email
    };

    $.ajax({
        type: "POST",
        url: "Ejercicio11.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}
function Ejercicio12R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;
    precio = document.getElementById("txtPrecio").value;
    existencia = document.getElementById("txtExistencia").value;

    parametros = {
        "nombre": nombre,
        "precio": precio,
        "existencia": existencia
    };

    $.ajax({
        type: "POST",
        url: "Ejercicio12.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio13R(div){

    contenedor = SeleccionarDiv(div);

    $.ajax({
        type: "POST",
        url: "listar.php",
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio14R(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;

    parametros = {
        "nombre": nombre
    };

    $.ajax({
        type: "POST",
        url: "buscar.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio15R(div){

    contenedor = SeleccionarDiv(div);

    $.ajax({
        type: "POST",
        url: "contar.php",
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio17R(div,id){

    contenedor = SeleccionarDiv(div);

    parametros = {
        "id": id
    };

    $.ajax({
        type: "POST",
        url: "cambiar_estado.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio17Insertar(div){

    contenedor = SeleccionarDiv(div);

    nombre = document.getElementById("txtNombre").value;
    email = document.getElementById("txtEmail").value;

    parametros = {
        "nombre": nombre,
        "email": email
    };

    $.ajax({
        type: "POST",
        url: "Ejercicio17.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio18R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById("txtId").value;
    nombre = document.getElementById("txtNombre").value;
    email = document.getElementById("txtEmail").value;

    parametros = {
        "id": id,
        "nombre": nombre,
        "email": email
    };

    $.ajax({
        type: "POST",
        url: "Ejercicio18.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}

function Ejercicio20R(div){

    contenedor = SeleccionarDiv(div);

    id = document.getElementById("txtId").value;

    parametros = {
        "id": id
    };

    $.ajax({
        type: "POST",
        url: "Ejercicio20.php",
        data: parametros,
        success: function(response){
            contenedor.innerHTML = response;
        }
    });

}