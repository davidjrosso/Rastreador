<?php 
session_start(); 
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/Elements.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Controladores/CtrGeneral.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Modelo/Persona.php");
require_once($_SERVER["DOCUMENT_ROOT"] . "/Modelo/Account.php");

header("Content-Type: text/html;charset=utf-8");

/*     CONTROL DE USUARIOS                    */
if(!isset($_SESSION["Usuario"])){
    header("Location: Error_Session.php");
    exit();
}

  $id_usuario = $_SESSION["Usuario"];
  $account = new Account(account_id: $id_usuario);
  $tipo_usuario = $account->get_id_tipo_usuario();

  $ID_Persona = $_REQUEST["ID_Persona"] ?? null;
  $volver = null;

  $Element = new Elements();

  $http_referer = (!empty($_SERVER["HTTP_REFERER"])) ? $_SERVER["HTTP_REFERER"] : null;
  $origen_view_movimientos = preg_match("~view_movimientos~", $http_referer);

  $redireccion = !empty($_SESSION["origen_pag_view_movimientos"]);

  $_SESSION["origen_pag_view_movimientos"] = $origen_view_movimientos;

  $persona = null;
  if ($ID_Persona) $persona = new Persona(ID_Persona: $ID_Persona);

  $observaciones_medicina = "Peso: <br> Talla: <br> P.C. : <br> PERC. IMC : <br> T.A. :<br> HTA :<br> DBT: <br> HBA1C GLICOSILADA : <br> TEST FINDRISK:";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Rastreador III</title>
  <meta charset="utf-8">
  <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <link rel="stylesheet" type="text/css" href="css/Estilos.css">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet"> 
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.7.1/css/bootstrap-datepicker.min.css" rel="stylesheet"/>

  <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>   
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

  <script src="js/Utils.js"></script>
  <script src="js/bootstrap-datepicker.min.js"></script>
  <script src="js/ValidarMovimiento.js"></script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script>
      let cantResponsables = 1;
      let cantMotivos = 3;
      let listaMotivos = new Map();
      let datosPrev = <?= (!empty($_SESSION["request_prev"])) ? json_encode($_SESSION["request_prev"]) : 'null';?>;

       $(function (e) {
              let date_input=$('input[name="Fecha"]'); //our date input has the name "date"
              let container=$('.bootstrap-iso form').length > 0 ? $('.bootstrap-iso form').parent() : "body";
              date_input.datepicker({
                  format: 'dd/mm/yyyy',
                  container: container,
                  todayHighlight: true,
                  autoclose: true,
                  closeText: 'Cerrar', /* HASTA ACA */
                  days: ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"],
                  daysShort: ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"],
                  daysMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
                  months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                  monthsShort: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
                  today: "Hoy",
                  monthsTitle: "Meses",
                  clear: "Borrar",
                  weekStart: 1,
              });
              $("#volver").on("click", function (e) {
                  e.preventDefault();
                  if (datosPrev) sendToRepL(datosPrev);
                  if (!datosPrev) location.href = 'view_movimientos.php';
              });

       });

       function buscarPersonas() {
        var xNombre = document.getElementById('SearchPersonas').value;
        var textoBusqueda = xNombre;
        xmlhttp=new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            contenidosRecibidos = xmlhttp.responseText;
            document.getElementById("ResultadosPersonas").innerHTML=contenidosRecibidos;
            }
        }
        xmlhttp.open('POST', 'buscarPersonas.php?valorBusqueda=' + textoBusqueda, true); // Método post y url invocada
        xmlhttp.send();
      }

      function agregarMotivo() {
        if (cantMotivos <= 4) {
          cantMotivos++;
          var divContenedor = document.getElementById('contenedorMotivos');
          var divMotivo = document.createElement("div");
          divMotivo.setAttribute('class','form-group row');
          var labelMotivo = document.createElement("label");
          labelMotivo.setAttribute('class','col-md-2 col-form-label LblForm');
          labelMotivo.innerText = 'Motivo '+ cantMotivos +':';
          var divBotonMotivo = document.createElement("div");
          divBotonMotivo.setAttribute("id", "Motivo_" + cantMotivos);
          divBotonMotivo.setAttribute('class','col-md-10');
          var boton = "<button type = 'button' class = 'btn btn-lg btn-primary btn-block' data-toggle='modal' data-target='#ModalMotivo_" + cantMotivos + "'>Seleccione un Motivo</button>";
          divBotonMotivo.innerHTML = boton;      
          divMotivo.appendChild(labelMotivo);
          divMotivo.appendChild(divBotonMotivo);
          divContenedor.appendChild(divMotivo);
          var divInputsGenerales = document.getElementById('InputsGenerales');
          var divInput = document.createElement("input");
          divInput.setAttribute("id", "ID_Motivo_" + cantMotivos);
          divInput.setAttribute("name", "ID_Motivo_" + cantMotivos);
          divInput.setAttribute("data-pre", "1");
          divInput.setAttribute("type", "hidden");
          divInputsGenerales.appendChild(divInput);
        }
      }

      function buscarMotivos_1(){
        var xMotivo = document.getElementById('SearchMotivos_1').value;
        var textoBusqueda = xMotivo;
        xmlhttp=new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            contenidosRecibidos = xmlhttp.responseText;
            document.getElementById("ResultadosMotivos_1").innerHTML = contenidosRecibidos;
            $("div[data-id-element]").css("display", "block");
          }
        } 
        xmlhttp.open('POST', 'buscarMotivos_1.php?valorBusqueda=' + textoBusqueda, true); // Método post y url invocada
        xmlhttp.send();
      }

      function buscarMotivos_2(){
        var xMotivo = document.getElementById('SearchMotivos_2').value;
        var textoBusqueda = xMotivo;
        xmlhttp=new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            contenidosRecibidos = xmlhttp.responseText;
            document.getElementById("ResultadosMotivos_2").innerHTML = contenidosRecibidos;
            $("div[data-id-element]").css("display", "block");
            }
        }
        xmlhttp.open('POST', 'buscarMotivos_2.php?valorBusqueda=' + textoBusqueda, true); // Método post y url invocada
        xmlhttp.send();
      }

      function buscarMotivos_3() {
        var xMotivo = document.getElementById('SearchMotivos_3').value;
        var textoBusqueda = xMotivo;
        xmlhttp=new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            contenidosRecibidos = xmlhttp.responseText;
            document.getElementById("ResultadosMotivos_3").innerHTML=contenidosRecibidos;
            $("div[data-id-element]").css("display", "block");
            }
        }
        xmlhttp.open('POST', 'buscarMotivos_3.php?valorBusqueda=' + textoBusqueda, true); // Método post y url invocada
        xmlhttp.send();
      }

      function buscarMotivosGeneral(id_Motivo) {
        let xMotivo = document.getElementById("SearchMotivos" + id_Motivo).value;
        let bodyJson = Object.fromEntries(listaMotivos);
        let textoBusqueda = xMotivo;
        let vs = $("#select-motivo" + id_Motivo)[0].value;
        xmlhttp=new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
            contenidosRecibidos = xmlhttp.responseText;
            document.getElementById("ResultadosMotivos" + id_Motivo).innerHTML = contenidosRecibidos;
            $("div[data-id-element]").css("display", "block");
            $("button[data-motivo-select]").on("click", function (e) {
                let nombreMotivo = $(this).attr("data-nombre-mv");
                let idMotivo = $(this).attr("data-id-mv");
                addMultipleMotivo(nombreMotivo, idMotivo, $(this).get(0));
            });
          }
        }
        xmlhttp.open('POST', 'buscarMotivos.php?valorBusqueda=' + textoBusqueda + '&number=' + id_Motivo + "&vs=" + vs, true); // Método post y url invocada
        xmlhttp.send(JSON.stringify(bodyJson));
      }

      function seleccionPersona(xNombre, xID) {
        var Persona = document.getElementById("Persona");
        var ID_Persona = document.getElementById("ID_Persona");
        Persona.innerHTML = "";
        Persona.innerHTML = "<p>" + xNombre + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalPersona'><i class='fa fa-cog text-secondary'></i></button></p>";
        ID_Persona.setAttribute('value', xID);
      }

      function seleccionMultipleMotivo() {
        let motivoNumero = 1;
        let idMotivo = null;
        listaMotivos.forEach((value, key, map) => {
            idMotivo = value;
            if (motivoNumero <= 1) {
              if (motivoNumero == 1) {
                $("#Motivo_1").html("<p>" + key + "<button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_" + motivoNumero + "'><i class='fa fa-cog text-secondary'></i></button></p>");
                $("#ID_Motivo_1").val(idMotivo);
              } else {
                $("#Motivo_" + motivoNumero).html("<p>" + key + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_" + motivoNumero + "'><i class='fa fa-cog text-secondary'></i></button></p>");
                $("#ID_Motivo_" + motivoNumero).val(idMotivo);
              }
            } else {
              agregarMotivo();
              $("#Motivo_" + motivoNumero).html("<p>" + key + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_" + motivoNumero + "'><i class='fa fa-cog text-secondary'></i></button></p>");
              $("#ID_Motivo_" + motivoNumero).val(idMotivo);
            }
            motivoNumero++;
        });
        for (let index = motivoNumero; index <= 5; index++) {
          if (index == 1) {
            $("#Motivo_1").html("<button class='btn btn-lg btn-primary btn-block' type='button' data-toggle='modal' data-target='#ModalMotivo_1'>Seleccione Motivo</button>");
            $("#ID_Motivo_1").val(null);
          } else {
            $("#Motivo_" + index).html("<button class='btn btn-lg btn-primary btn-block' type='button' data-toggle='modal' data-target='#ModalMotivo_" + index + "'>Seleccione Motivo</button>");
            $("#ID_Motivo_" + index).val(null);
          }

        }
      }


      function seleccionMotivo_1(xMotivo, xID) {
        var Motivo = document.getElementById("Motivo_1");
        var ID_Motivo = document.getElementById("ID_Motivo_1");
        Motivo.innerHTML = "";
        Motivo.innerHTML = "<p>" + xMotivo + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_1'><i class='fa fa-cog text-secondary'></i></button></p>";
        ID_Motivo.setAttribute('value', xID);
      }

      function seleccionMotivo_2(xMotivo, xID) {
        var Motivo = document.getElementById("Motivo_2");
        var ID_Motivo = document.getElementById("ID_Motivo_2");
        Motivo.innerHTML = "";
        Motivo.innerHTML = "<p>" + xMotivo + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_2'><i class='fa fa-cog text-secondary'></i></button></p>";
        ID_Motivo.setAttribute('value', xID);
      }

      function seleccionMotivo_3(xMotivo, xID) {
        var Motivo = document.getElementById("Motivo_3");
        var ID_Motivo = document.getElementById("ID_Motivo_3");
        Motivo.innerHTML = "";
        Motivo.innerHTML = "<p>" + xMotivo + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_3'><i class='fa fa-cog text-secondary'></i></button></p>";
        ID_Motivo.setAttribute('value', xID);
      }

      function seleccionMotivo(xMotivo, xID, xNumber) {
        if(xNumber > 1) {
          var Motivo = document.getElementById("Motivo_" + xNumber);
          var ID_Motivo = document.getElementById("ID_Motivo_" + xNumber);
          Motivo.innerHTML = "";
          Motivo.innerHTML = "<p>" + xMotivo + "</p>";
          ID_Motivo.setAttribute('value', xID);
        } else{
          var Motivo = document.getElementById("Motivo");
          var ID_Motivo = document.getElementById("ID_Motivo");
          Motivo.innerHTML = "";
          Motivo.innerHTML = "<p>" + xMotivo + "</p>";
          ID_Motivo.setAttribute('value', xID);
        }
    }

      function agregarResponsable() {        
        cantResponsables++;
        if(cantResponsables < 5) {
          var divContenedor = document.getElementById('contenedorResponsables');
          var divResponsables= document.createElement("div");
          divResponsables.setAttribute('class','form-group row');
          var labelResponsables= document.createElement("label");
          labelResponsables.setAttribute('class','col-md-2 col-form-label LblForm');
          labelResponsables.innerText = 'Responsable '+cantResponsables+':';
          var divSelectResponsables= document.createElement("div");
          divSelectResponsables.setAttribute('class','col-md-10');
          var select = `<?php echo $Element->CBResponsables(); ?>`;
          divSelectResponsables.innerHTML = select;      
          divResponsables.appendChild(labelResponsables);
          divResponsables.appendChild(divSelectResponsables);
          divContenedor.appendChild(divResponsables);
        }

      }

      function resetearForm() {
            swal({
              title: "¿Está seguro?",
              text: "¿Seguro de querer resetear el formulario?",
              icon: "warning",
              buttons: true,
              dangerMode: true,
            })
            .then((willDelete) => {
              if (willDelete) {
                reiniciarFormulario();
              }
            });
      }

      function tomarElemento(xID) {
        return document.getElementById(xID);
      }

      function crearElemento(xTipo) {
        return document.createElement(xTipo);
      }

      function agregarAtributoxElemento(xElemento, xAtributo, xValue) {
          xElemento.setAttribute(xAtributo, xValue);
      }

      function agregarEtiqueta(xElemento, xEtiqueta) {
        xElemento.innerHTML = xEtiqueta;
      }

      function resetearValorElemento(xID) {
        document.getElementById(xID).value = "";
      }

      function resetearValorSelect(xID) {
        document.getElementById(xID).selectedIndex = 0;
      }

      function resetearValorDiv(xDiv) {
        xDiv.innerHTML = "";
      }

      function agregarElementoxDiv(xDiv,xElemento) {
        xDiv.appendChild(xElemento);
      }



      function reiniciarFormulario() {
        //RESETEANDO CAMPO FECHA
        resetearValorElemento("datepicker");        
        //RESETEANDO BOTON PERSONA
        var btnPersona = crearElemento("button");
        agregarAtributoxElemento(btnPersona,"type","button");
        agregarAtributoxElemento(btnPersona,"class","btn btn-lg btn-primary btn-block");
        agregarAtributoxElemento(btnPersona,"data-toggle","modal");
        agregarAtributoxElemento(btnPersona,"data-target","#ModalPersona");        
        agregarEtiqueta(btnPersona,"Seleccione una Persona");        
        var div_btnPersona = tomarElemento("Persona");
        resetearValorDiv(div_btnPersona);        
        agregarElementoxDiv(div_btnPersona,btnPersona);        
        //RESETEANDO BOTON SELECCIONE UN MOTIVO 1
        var btnMotivo_1 = crearElemento("button");
        agregarAtributoxElemento(btnMotivo_1,"type","button");
        agregarAtributoxElemento(btnMotivo_1,"class","btn btn-lg btn-primary btn-block");
        agregarAtributoxElemento(btnMotivo_1,"data-toggle","modal");
        agregarAtributoxElemento(btnMotivo_1,"data-target","#ModalMotivo_1");        
        agregarEtiqueta(btnMotivo_1,"Seleccione un Motivo");        
        var div_btnMotivo_1 = tomarElemento("Motivo_1");
        resetearValorDiv(div_btnMotivo_1);        
        agregarElementoxDiv(div_btnMotivo_1,btnMotivo_1); 
        //RESETEANDO BOTON SELECCIONE UN MOTIVO 2
        var btnMotivo_2 = crearElemento("button");
        agregarAtributoxElemento(btnMotivo_2,"type","button");
        agregarAtributoxElemento(btnMotivo_2,"class","btn btn-lg btn-primary btn-block");
        agregarAtributoxElemento(btnMotivo_2,"data-toggle","modal");
        agregarAtributoxElemento(btnMotivo_2,"data-target","#ModalMotivo_2");        
        agregarEtiqueta(btnMotivo_2,"Seleccione un Motivo");        
        var div_btnMotivo_2 = tomarElemento("Motivo_2");
        resetearValorDiv(div_btnMotivo_2);        
        agregarElementoxDiv(div_btnMotivo_2,btnMotivo_2);  
        //RESETEANDO BOTON SELECCIONE UN MOTIVO 3
        var btnMotivo_3 = crearElemento("button");
        agregarAtributoxElemento(btnMotivo_3,"type","button");
        agregarAtributoxElemento(btnMotivo_3,"class","btn btn-lg btn-primary btn-block");
        agregarAtributoxElemento(btnMotivo_3,"data-toggle","modal");
        agregarAtributoxElemento(btnMotivo_3,"data-target","#ModalMotivo_3");        
        agregarEtiqueta(btnMotivo_3,"Seleccione un Motivo");        
        var div_btnMotivo_3 = tomarElemento("Motivo_3");
        resetearValorDiv(div_btnMotivo_3);        
        agregarElementoxDiv(div_btnMotivo_3,btnMotivo_3);  
        //RESETEANDO OBSERVACIONES
        resetearValorElemento("Observaciones");
        //RESETEANDO RESPONSABLE
        resetearValorSelect("ID_Responsable");
        //RESETEANDO CENTRO DE SALUD
        resetearValorSelect("ID_Centro");
        //RESETEANDO RESPONSABLES CREADOS
        var div_btnPersona = tomarElemento("contenedorResponsables");
        resetearValorDiv(div_btnPersona);   
        cantResponsables = 1; 
      }

    function addMultipleMotivo(xMotivo, xID, element) {
      if (!listaMotivos.has(xMotivo) && (listaMotivos.size <= 4)) {
        listaMotivos.set(xMotivo, xID);
        element.innerHTML = "&#10003";
        element.style.width = "12ch";
      } else if (listaMotivos.has(xMotivo)) {
        listaMotivos.delete(xMotivo);
        element.innerHTML = "seleccionar";
      }
    }

    function seleccionCentroSalud(Centro, xID) {
      var Motivo = document.getElementById("centro-contenedor");
      var ID_Motivo = document.getElementById("id_centro_1");
      Motivo.innerHTML = "";
      Motivo.innerHTML = "<p>" + Centro + " <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalMotivo_3'><i class='fa fa-cog text-secondary'></i></button></p>";
      ID_Motivo.setAttribute('value', xID);
    }

  </script>
</head>
<body>
<div class='col-md-2' id='expandir' style='padding-left: 6px; position: fixed; z-index: 1000' hidden>
  <a id='abrir' class='btn btn-secondary btn-sm' href='javascript:void(0)' onclick='mostrar()'>
    <i class='fa fa-arrows-alt fa-lg' color='tomato'></i>
  </a>
</div>
<div class = "row margin-right-cero">
<?php
  echo $Element->menuDeNavegacion($tipo_usuario, $id_usuario, $Element::PAGINA_MOVIMIENTO);
  ?>
  <div class = "col-md-9 inicio-md-2">
    <div class="row">
      <div class="col"></div>
      <div class="col-10 Titulo">
        <p>Nuevo Movimiento</p>
      </div>
      <div class="col"></div>
    </div><br>
    <div class="row" style="justify-content: center;">
      <div class="col-10 row" style="justify-content: center;">
          <div class="row">
              <center><button class = "btn btn-secondary btn-sm" onClick="location.href ='view_newmovimientos.php'">Agregar Nuevo Movimiento</button>
                      <button class = "btn btn-secondary btn-sm" onClick="location.href='view_newpersonas.php'">Agregar Nueva Persona</button>
                      <button class = "btn btn-secondary btn-sm" onClick="location.href='view_newmotivos.php'">Agregar Nuevo Motivo</button>
                      <button class = "btn btn-secondary btn-sm" onClick="location.href='view_newresponsables.php'">Agregar Nuevo Responsable</button>
                      <button class = "btn btn-secondary btn-sm" onClick="location.href='view_newcentros.php'">Agregar Nuevo Centro</button>
              </center>
          </div>
      </div>
    </div>
    <br>
     <div class = "row" style="justify-content: center;">
      <div class = "col-10">
          <!-- Carga -->
          <p class = "Titulos">Cargar Nuevo Movimiento</p>
          <form id="form-movimiento" method = "post" onKeydown="return event.key != 'Enter';" action = "Controladores/InsertMovimiento.php" onSubmit = "return ValidarMovimiento();">
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Fecha: </label>
              <div class="col-md-10">
                <input type="text" class="form-control" name = "Fecha" data-date-format="dd/mm/yyyy" id="datepicker" width="100%" autocomplete="off" placeholder= "<?php echo implode("/", array_reverse(explode("-",date('Y-m-d')))); ?>">
              </div>
            </div>
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Persona: </label>
              <div class="col-md-10" id = "Persona">
                <?php if (!$ID_Persona) { ?>
                <button type = "button" class = "btn btn-lg btn-primary btn-block" data-toggle="modal" data-target="#ModalPersona">Seleccione una Persona</button>  

                <?php } else { ?>
                <p> <?php echo $persona->getNombre() . " " . $persona->getApellido();?> <button class='btn btn-sm btn-light' type='button' data-toggle='modal' data-target='#ModalPersona'><i class='fa fa-cog text-secondary'></i></button></p>
                <?php }?>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Motivo 1: </label>
              <div class="col-md-9" id = "Motivo_1">
                <button type = "button" class = "btn btn-lg btn-primary btn-block" data-toggle="modal" data-target="#ModalMotivo_1">Seleccione un Motivo</button>   
              </div>
                <div class="col-md-1">
                  <button type="button" class="btn btn-primary" onClick="agregarMotivo()" id="agregarMotivoID">+</button>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Motivo 2: </label>
              <div class="col-md-10" id = "Motivo_2">
                <button type = "button" class = "btn btn-lg btn-primary btn-block" data-toggle="modal" data-target="#ModalMotivo_2">Seleccione un Motivo</button> 
              </div>
            </div>
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Motivo 3: </label>
              <div class="col-md-10" id = "Motivo_3">
                <button type = "button" class = "btn btn-lg btn-primary btn-block" data-toggle="modal" data-target="#ModalMotivo_3">Seleccione un Motivo</button> 
              </div>
            </div>
            <div id="contenedorMotivos">              
            </div>

            <div class="form-group row">
              <label for="exampleFormControlSelect1" class="col-md-2 col-form-label LblForm">Responsable: </label>
              <div class = "col-md-9">
                <?php  
                if (!empty($_SESSION["UltResponsable"]) || !empty($_REQUEST["ID_Responsable"][0])) {
                  $xID_Responsable = $_REQUEST["ID_Responsable"][0] ?? $_SESSION["UltResponsable"];
                  echo $Element->CBModResponsables($xID_Responsable);
                } else {
                  echo $Element->CBResponsables();
                }
                ?>
              </div>
              <div class="col-md-1">
                  <button type="button" class="btn btn-primary" onClick="agregarResponsable()" id="agregarResponsableID">+</button>
              </div>
            </div>
            <div id="contenedorResponsables">              
            </div>
            <div class="form-group row">
              <label for="exampleFormControlSelect1" class="col-md-2 col-form-label LblForm">Centro de Salud: </label>
              <div class = "col-md-10" id = "centro-contenedor">
                <?php  
                $xID_Centro = $_SESSION["UltCentro"] ?? ($_REQUEST["ID_Centro"] ?? null);

                if ($xID_Centro ) {
                  echo $Element->CBModCentros($xID_Centro);                  
                } else {
                  echo $Element->CBCentros();
                }
                ?>
              </div>
            </div>
            <div class="form-group row">
              <label for="exampleFormControlSelect1" class="col-md-2 col-form-label LblForm">Otras Instituciones: </label>
              <div class = "col-md-10">
                <?php  
                if (isset($_REQUEST["ID_institucion"])) {
                  $xID_OtraInstitucion = $_REQUEST["ID_institucion"];
                  echo $Element->CBModOtrasInstituciones($xID_OtraInstitucion);                  
                }else{
                  echo $Element->CBOtrasInstituciones();
                }

                ?>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Observaciones: </label>
              <div class="col-md-10">
                <div id="element-ct" class="col"></div>
              </div>
            </div>
            <div class="form-group row">
              <label for="inputPassword" class="col-md-2 col-form-label LblForm">Otras Observaciones: </label>
              <div class="col-md-10">
                <div id="element-ct-2" class="col"></div>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-md-12 row" style="justify-content: center;" id = "InputsGenerales">
                <input type="hidden" name="ID_Persona" id = "ID_Persona" value = "<?php echo ($ID_Persona) ? $ID_Persona : "0"?>">
                <input type="hidden" name="ID_Motivo_1" id = "ID_Motivo_1" value = "0">
                <input type="hidden" name="ID_Motivo_2" id = "ID_Motivo_2" value = "0">
                <input type="hidden" name="ID_Motivo_3" id = "ID_Motivo_3" value = "0">
                <textarea style="display: none" class = "form-control" row = "3" name = "observacion-general" id="observacion-general"></textarea>
                    <textarea style="display: none;" id="observacion-medicina" class = "form-control" row = "3" name = "observacion-medicina" value = "">
                      <?php echo $observaciones_medicina; ?>
                    </textarea>
                <div style="margin: auto;">
                  <button type="submit" class="btn btn-outline-success">Guardar</button> 
                  <button type="button" class="btn btn-outline-secondary" onClick="resetearForm()">Cancelar</button>
                  <button id="volver" type = "button" class = "btn btn-danger" onClick = "location.href = 'view_movimientos.php'">Atras</button>
                </div>
              </div>
            </div>
          </form>
          <div class="row">
              <div class="col-10"></div>
              <div class="col-2">
                
              </div>
          </div>
          <!-- Fin Carga -->
           <!-- SECCION DE MODALES -->
      <!-- Modal SELECCION PERSONAS -->
      <div class="modal fade bd-example-modal-lg" id="ModalPersona" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLongTitle">Selección de Persona</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-8">
                    <div class="input-group mb-3">
                      <input class = "form-control" type="text" name="BuscarPersona" id = "SearchPersonas" onKeyUp="buscarPersonas()" onpaste="buscarPersonas()" autocomplete="off" placeholder="Ingrese el nombre, apellido o dni de la persona">
                      <div class="input-group-append">
                        <span class="input-group-text" id="basic-addon2">Buscar</span>
                      </div>  
                    </div>                    
                  </div>
                  <div class="col"></div>
                </div>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10" id = "ResultadosPersonas">
                    
                  </div>
                  <div class="col"></div>
                </div>                
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>             
            </div>
          </div>
        </div>
      </div>
      <!-- FIN MODAL SELECCION PERSONAS -->
      <!-- Modal SELECCION MOTIVO -->
      <div class="modal fade bd-example-modal-lg" id="ModalMotivo_1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLongTitle" style="margin-left: auto">Selección de Motivo</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10">
                    <div class="input-group mb-3">
                      <input class = "form-control" type="text" name="BuscarMotivos" id = "SearchMotivos1" onKeyUp="buscarMotivosGeneral(1)" autocomplete="off">
                      <select id="select-motivo1" name="select-motivo1" oninput="buscarMotivosGeneral(1)" class="btn btn-outline-secondary dropdown-toggle input-group-text">
                        <option value="denominacion" selected>Denominacion</option>
                        <option value="codigo">Codigo</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" id="basic-addon2">Buscar</span>
                      </div>  
                    </div>                    
                  </div>
                  <div class="col"></div>
                </div>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10" id = "ResultadosMotivos1">
                    
                  </div>
                  <div class="col"></div>
                </div>
                <div id="btn-up-scroll" class="scroll" data-id-element='SearchMotivos1' style="display: none;">
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003" transform="rotate(180)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g>
                        <g id="SVGRepo_iconCarrier"> 
                            <rect width="24" height="24" fill="white"></rect> 
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> 
                        </g>
                    </svg>
                </div>
                <div id="btn-down-scroll" class="scroll" style='bottom: 248px; display: none;' data-id-element='cerrar-motivo1'>
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g><g id="SVGRepo_iconCarrier"> <rect width="24" height="24" fill="white"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> </g></svg>
                    <i class='far fa-arrow-alt-circle-down' style='font-size:48px; color:red'></i>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" id="cerrar-motivo1" onclick="seleccionMultipleMotivo()" data-dismiss="modal">OK</button>
              <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>             
            </div>
          </div>
        </div>
      </div>
      <!-- FIN MODAL SELECCION MOTIVO -->
      <!-- Modal SELECCION MOTIVO -->
      <div class="modal fade bd-example-modal-lg" id="ModalMotivo_2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLongTitle" style="margin-left: auto">Selección de Motivo</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10">
                    <div class="input-group mb-3">
                      <input class = "form-control" type="text" name="BuscarMotivos" id = "SearchMotivos2" onKeyUp="buscarMotivosGeneral(2)" autocomplete="off">
                      <select id="select-motivo2" name="select-motivo2" oninput="buscarMotivosGeneral(2)" class="btn btn-outline-secondary dropdown-toggle input-group-text">
                        <option value="denominacion" selected>Denominacion</option>
                        <option value="codigo">Codigo</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" id="basic-addon2">Buscar</span>
                      </div>  
                    </div>                    
                  </div>
                  <div class="col"></div>
                </div>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10" id = "ResultadosMotivos2">
                    
                  </div>
                  <div class="col"></div>
                </div>
                <div id="btn-up-scroll" class="scroll" data-id-element='SearchMotivos2' style="display: none;">
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003" transform="rotate(180)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g>
                        <g id="SVGRepo_iconCarrier"> 
                            <rect width="24" height="24" fill="white"></rect> 
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> 
                        </g>
                    </svg>
                </div>
                <div id="btn-down-scroll" class="scroll" style='bottom: 248px; display: none;' data-id-element='cerrar-motivo2'>
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g><g id="SVGRepo_iconCarrier"> <rect width="24" height="24" fill="white"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> </g></svg>
                    <i class='far fa-arrow-alt-circle-down' style='font-size:48px; color:red'></i>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" id="cerrar-motivo2" onclick="seleccionMultipleMotivo()" data-dismiss="modal">OK</button>
              <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>             
            </div>
          </div>
        </div>
      </div>
      <!-- FIN MODAL SELECCION MOTIVO -->
      <!-- Modal SELECCION MOTIVO -->
      <div class="modal fade bd-example-modal-lg" id="ModalMotivo_3" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLongTitle" style="margin-left: auto">Selección de Motivo</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10">
                    <div class="input-group mb-3">
                      <input class = "form-control" type="text" name="BuscarMotivos" id = "SearchMotivos3" onKeyUp="buscarMotivosGeneral(3)" autocomplete="off">
                      <select id="select-motivo3" name="select-motivo3" oninput="buscarMotivosGeneral(3)" class="btn btn-outline-secondary dropdown-toggle input-group-text">
                        <option value="denominacion" selected>Denominacion</option>
                        <option value="codigo">Codigo</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" id="basic-addon2">Buscar</span>
                      </div>  
                    </div>                    
                  </div>
                  <div class="col"></div>
                </div>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10" id = "ResultadosMotivos3">
                    
                  </div>
                  <div class="col"></div>
                </div>
                <div id="btn-up-scroll" class="scroll" data-id-element='SearchMotivos3' style="display: none;">
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003" transform="rotate(180)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g>
                        <g id="SVGRepo_iconCarrier"> 
                            <rect width="24" height="24" fill="white"></rect> 
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> 
                        </g>
                    </svg>
                </div>
                <div id="btn-down-scroll" class="scroll" style='bottom: 248px; display: none;' data-id-element='cerrar-motivo3'>
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g><g id="SVGRepo_iconCarrier"> <rect width="24" height="24" fill="white"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> </g></svg>
                    <i class='far fa-arrow-alt-circle-down' style='font-size:48px; color:red'></i>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" id="cerrar-motivo3" onclick="seleccionMultipleMotivo()" data-dismiss="modal">OK</button>
              <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>             
            </div>
          </div>
        </div>
      </div>
      <!-- FIN MODAL SELECCION MOTIVO -->
      <!-- Modal SELECCION MOTIVO 4 -->
      <div class="modal fade bd-example-modal-lg" id="ModalMotivo_4" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLongTitle" style="margin-left: auto">Selección de Motivo</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10">
                    <div class="input-group mb-3">
                      <input class = "form-control" type="text" name="BuscarMotivos" id = "SearchMotivos4" onKeyUp="buscarMotivosGeneral(4)" autocomplete="off">
                      <select id="select-motivo4" name="select-motivo4" oninput="buscarMotivosGeneral(4)" class="btn btn-outline-secondary dropdown-toggle input-group-text">
                        <option value="denominacion" selected>Denominacion</option>
                        <option value="codigo">Codigo</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" id="basic-addon2">Buscar</span>
                      </div>  
                    </div>                    
                  </div>
                  <div class="col"></div>
                </div>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10" id = "ResultadosMotivos4">
                    
                  </div>
                  <div class="col"></div>
                </div>
                <div id="btn-up-scroll" class="scroll" data-id-element='SearchMotivos4' style="display: none;">
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003" transform="rotate(180)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g>
                        <g id="SVGRepo_iconCarrier"> 
                            <rect width="24" height="24" fill="white"></rect> 
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> 
                        </g>
                    </svg>
                </div>
                <div id="btn-down-scroll" class="scroll" style='bottom: 248px; display: none;' data-id-element='cerrar-motivo4'>
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g><g id="SVGRepo_iconCarrier"> <rect width="24" height="24" fill="white"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> </g></svg>
                    <i class='far fa-arrow-alt-circle-down' style='font-size:48px; color:red'></i>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" id="cerrar-motivo4" onclick="seleccionMultipleMotivo()" data-dismiss="modal">OK</button>
              <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>             
            </div>
          </div>
        </div>
      </div>
      <!-- FIN MODAL SELECCION MOTIVO -->
      <!-- Modal SELECCION MOTIVO 5 -->
      <div class="modal fade bd-example-modal-lg" id="ModalMotivo_5" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLongTitle" style="margin-left: auto">Selección de Motivo</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <form>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10">
                    <div class="input-group mb-3">
                      <input class = "form-control" type="text" name="BuscarMotivos" id = "SearchMotivos5" onKeyUp="buscarMotivosGeneral(5)" autocomplete="off">
                      <select id="select-motivo5" name="select-motivo5" oninput="buscarMotivosGeneral(5)" class="btn btn-outline-secondary dropdown-toggle input-group-text">
                        <option value="denominacion" selected>Denominacion</option>
                        <option value="codigo">Codigo</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text" id="basic-addon2">Buscar</span>
                      </div>  
                    </div>                    
                  </div>
                  <div class="col"></div>
                </div>
                <div class="row">
                  <div class="col"></div>
                  <div class="col-10" id = "ResultadosMotivos5">
                    
                  </div>
                  <div class="col"></div>
                </div>
                <div id="btn-up-scroll" class="scroll" data-id-element='SearchMotivos5' style="display: none;">
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003" transform="rotate(180)">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g>
                        <g id="SVGRepo_iconCarrier"> 
                            <rect width="24" height="24" fill="white"></rect> 
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> 
                        </g>
                    </svg>
                </div>
                <div id="btn-down-scroll" class="scroll" style='bottom: 248px; display: none;' data-id-element='cerrar-motivo5'>
                    <svg width="46px" height="46px" viewBox="0 0 24.00 24.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.144"></g><g id="SVGRepo_iconCarrier"> <rect width="24" height="24" fill="white"></rect> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM13 8C13 7.44772 12.5523 7 12 7C11.4477 7 11 7.44772 11 8L11 13.5858L9.70711 12.2929C9.31658 11.9024 8.68342 11.9024 8.29289 12.2929C7.90237 12.6834 7.90237 13.3166 8.29289 13.7071L11.2059 16.6201C11.2209 16.6351 11.2363 16.6497 11.252 16.6637C11.4352 16.87 11.7024 17 12 17C12.2976 17 12.5648 16.87 12.748 16.6637C12.7637 16.6497 12.7791 16.6351 12.7941 16.6201L15.7071 13.7071C16.0976 13.3166 16.0976 12.6834 15.7071 12.2929C15.3166 11.9024 14.6834 11.9024 14.2929 12.2929L13 13.5858L13 8Z" fill="#aea7a7"></path> </g></svg>
                    <i class='far fa-arrow-alt-circle-down' style='font-size:48px; color:red'></i>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" id="cerrar-motivo5" onclick="seleccionMultipleMotivo()" data-dismiss="modal">OK</button>
              <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>             
            </div>
          </div>
        </div>
      </div>
      <!-- FIN MODAL SELECCION MOTIVO -->
      <!-- Modal de Imagen-->
      <div class="modal fade bd-example-modal-lg" id="ModalImagen" tabindex="-1" role="dialog" 
           aria-labelledby="Imagen" aria-hidden="true" style="z-index: 2000000; background: rgb(0 0 0 / 67%);">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="min-width: 90%;">
            <div class="modal-content">
              <div class="modal-header" style="max-height: 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 4px;">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div id="body-imagen" class="modal-body">

              </div>
              <div class="modal-footer" style="margin: auto;">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>			        
              </div>
            </div>
        </div>
      </div>
      <!-- Modal de Imagen-->
      <!-- FIN SECCION DE MODALES -->
  </div>
</div>
</div>
<?php  
if(isset($_REQUEST["Mensaje"])){
  echo "<script type='text/javascript'>
  swal('".$_REQUEST["Mensaje"]."','','success').then((result) => {
    if (result && datosPrev && !" . (($redireccion) ? "true" : "false") . ") {
    sendToRepL(datosPrev);
  }});
</script>";
}
?>
<?php
/*
 *
 * This file is part of Rastreador3.
 *
 * Rastreador3 is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * Rastreador3 is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Rastreador3; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA
 */
?>
</body>
<script src="./dist/editor.js"></script>
</html>