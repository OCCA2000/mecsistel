<link rel="stylesheet" href="<?php echo URL?>public/css/usuarios.css">
<div class="container">
    <div class="clearfix">&nbsp;</div>
    <div class="row">
        <div class="col">
        <h1>Bienvenido</h1>
        <hr>
        </div>
    </div>
    <div class="row">
        <?php
        if ($result=="")
        {
        ?>
        <div class="col text-center d-none d-md-block">
            <img src="<?php echo URL?>public/img/mascotas/Mexis_Saludando.png" class="img-fluid" alt="Responsive image" width="400px">
        </div>
        <?php
        }
        else
        {
        ?>
        <div class="col text-center d-none d-md-block">
            <img src="<?php echo URL?>public/img/mascotas/Mexis_Pensando.png" class="img-fluid" alt="Responsive image" width="400px">
        </div>
        <?php
        }
        ?>
        <div class="col-12 col-md-6">
        <form method="POST" action="<?php echo URL?>UsuarioController/ingresar/">
        <div class="form-group">
            <label for="usuarioCorreo">Nombre de usuario o correo electr&oacute;nico</label>
            <input type="text" class="form-control" name="txtUsuarioCorreo" placeholder="Nombre de usuario o correo electr&oacute;nico">
        </div>
        <div class="form-group">
            <label for="usuarioClave">Contrase&ntilde;a</label>
            <input type="password" class="form-control" name="txtUsuarioClave" placeholder="Contrase&ntilde;a">
        </div>
        <button type="submit" class="btn btn-primary">Ingresar</button>
        </form>
        </div>
        <?php
        if ($result=="")
        {
        ?>
        <div class="col text-center d-md-none">
            <img src="<?php echo URL?>public/img/mascotas/Mexis_Saludando.png" class="img-fluid" alt="Responsive image" width="400px">
        </div>
        <?php
        }
        else
        {
        ?>
        <div class="col text-center d-md-none">
            <img src="<?php echo URL?>public/img/mascotas/Mexis_Pensando.png" class="img-fluid" alt="Responsive image" width="400px">
        </div>
        <?php
        }
        ?>
    </div>
</div>
<?php
if ($result!="")
{
?>
<div class="container">
    <div class="clearfix">&nbsp;</div>
    <div class="row">
        <div class="col text-center">
            <?php echo $result;?>
        </div>
    </div>
</div>
<?php
}
?>