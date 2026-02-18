<?php
$xml = simplexml_load_file("xmlgeneral.xml");

// Obtener alumnos
$alumnos = $xml->xpath("/facultad/posgrado/maestria/areas/area/alumnos/alumno");

// Obtener profesores
$profesores = $xml->xpath("/facultad/posgrado/maestria/personal/profesores/profesor");

// Si es edición, cargar datos
if (isset($_GET["id"])) {
    $tesis = $xml->xpath("/facultad/posgrado/maestria/tesis/tesis[@clave='".$_GET["id"]."']");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro de Tesis</title>

  <!-- Bootstrap + jQuery (MISMO STACK QUE EL PROYECTO BASE) -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"/>
  <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

  <link rel="stylesheet" href="css/jquery-ui.min.css"/>
  <link rel="stylesheet" href="css/estilos.css"/>
  <script src="js/external/jquery/jquery.js"></script>
  <script src="js/jquery-ui.js"></script>
</head>

<script type="text/javascript">
function guardar() {
  $.ajax({
    url: "include/funciones.php",
    type: "post",
    data: $("#formulario").serialize(),
    success: function (response) {
      if (response == "0") {
        $("<div>Error en validaciones (clave duplicada, alumno/profesor inexistente o tesis en proceso).</div>").dialog({
          title:"Error",
          modal:true,
          buttons:{ "Entendido": function(){ $(this).dialog("close"); } }
        });
      } else {
        $("<div>Registro guardado correctamente.</div>").dialog({
          title:"Éxito",
          modal:true,
          buttons:{
            "Aceptar": function(){
              $(this).dialog("close");
              document.location="xmlgeneral.xml";
            }
          }
        });
      }
    }
  });
}
</script>

<body class="fondo_main">

<br><br>
<h2 align="center" class="titulo">Registro de Tesis y Protocolos</h2>

<form id="formulario" action="javascript:guardar();">
<div class="container">

<div class="card">
  <div class="card-header">Datos de la Tesis</div>
  <div class="card-body">

    <!-- Clave -->
    <div class="form-group">
      <label>Clave de Protocolo</label>
      <input type="text" name="clave" class="form-control" required
      <?php if(isset($_GET["id"])) echo "value='".$tesis[0]['clave']."'"; ?>>
    </div>

    <!-- Título -->
    <div class="form-group">
      <label>Título de la Tesis</label>
      <textarea name="titulo" class="form-control" minlength="20" required><?php
        if(isset($_GET["id"])) echo $tesis[0]->titulo;
      ?></textarea>
    </div>

    <!-- Alumno -->
    <div class="form-group">
      <label>Alumno (Matrícula)</label>
      <select name="matricula" class="form-control" required>
        <option value="">Seleccione alumno</option>
        <?php foreach ($alumnos as $a): ?>
          <option value="<?= $a->matricula ?>"
          <?php if(isset($_GET["id"]) && $tesis[0]->matricula == $a->matricula) echo "selected"; ?>>
            <?= $a->matricula ?> - <?= $a->nombre ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Director -->
    <div class="form-group">
      <label>Director de Tesis</label>
      <select name="director" class="form-control" required>
        <option value="">Seleccione director</option>
        <?php foreach ($profesores as $p): ?>
          <option value="<?= $p['id_profesor'] ?>"
          <?php if(isset($_GET["id"]) && $tesis[0]->director == $p['id_profesor']) echo "selected"; ?>>
            <?= $p['id_profesor'] ?> - <?= $p->nombre ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Codirector -->
    <div class="form-group">
      <label>Co-Director (opcional)</label>
      <select name="codirector" class="form-control">
        <option value="">Ninguno</option>
        <?php foreach ($profesores as $p): ?>
          <option value="<?= $p['id_profesor'] ?>"
          <?php if(isset($_GET["id"]) && isset($tesis[0]->codirector) && $tesis[0]->codirector == $p['id_profesor']) echo "selected"; ?>>
            <?= $p['id_profesor'] ?> - <?= $p->nombre ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Línea -->
    <div class="form-group">
      <label>Línea de Investigación</label>
      <select name="linea" class="form-control" required>
        <option>IA</option>
        <option>BD</option>
        <option>Redes</option>
        <option>Ingeniería de Sw</option>
      </select>
    </div>

    <!-- Fecha -->
    <div class="form-group">
      <label>Fecha de Registro</label>
      <input type="text" name="fecha" class="form-control" placeholder="YYYY-MM-DD" required
      value="<?php if(isset($_GET["id"])) echo $tesis[0]->fecha; ?>">
    </div>

    <!-- Avance -->
    <div class="form-group">
      <label>Porcentaje de Avance</label>
      <input type="number" name="avance" class="form-control" min="0" max="100" required
      value="<?php if(isset($_GET["id"])) echo $tesis[0]->avance; ?>">
    </div>

    <!-- Modalidad -->
    <div class="form-group">
      <label>Modalidad</label>
      <select name="modalidad" class="form-control">
        <option>Tesis Experimental</option>
        <option>Teórica</option>
        <option>Desarrollo Tecnológico</option>
      </select>
    </div>

    <!-- Estatus -->
    <div class="form-group">
      <label>Estatus</label>
      <select name="estatus" class="form-control">
        <option>Registrado</option>
        <option>En Revisión</option>
        <option>Aprobado</option>
        <option>Defendido</option>
      </select>
    </div>

    <!-- Campos ocultos -->
    <input type="hidden" name="tipo" value="4">
    <input type="hidden" name="acc" value="<?php echo isset($_GET["id"]) ? 2 : 1; ?>">
    <input type="hidden" name="id" value="<?php echo isset($_GET["id"]) ? $_GET["id"] : ""; ?>">

    <div align="center">
      <button class="btn btn-primary" style="width:300px;">
        <?php echo isset($_GET["id"]) ? "Editar" : "Guardar"; ?>
      </button>
    </div>

  </div>
</div>

</div>
</form>

<script>
$("#fecha").datepicker({ dateFormat:"yy-mm-dd" });
</script>

</body>
</html>
