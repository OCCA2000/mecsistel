<link rel="stylesheet" href="<?php echo URL?>public/css/usuarios.css">
<div class="container">
    <div class="clearfix">&nbsp;</div>
    <div class="row">
        <div class="col">
        <h1>¡Hola, <?php echo $_SESSION['nombre'] ?>!</h1>
        <hr>
        </div>
    </div>
    <div class="row">
        <div class="col text-center d-none d-md-block">
        <img src="<?php echo URL?>public/img/mascotas/Mexis_Exponiendo.png" class="img-fluid" alt="Responsive image" width="400px">
        </div>
        <div class="col-sm-12 col-md-6">
            <div class="container">
                <div class="row">
                    <div class="col text-center">
                    <h2>¿Qué te gustaría hacer?</h2>
                    </div>
                </div>
                <?php 
                if($permisos->getPer_per_domotica())
                {
                ?>
                <div class="row">
                    <div class="col text-center btn btn-primary" onclick="location.href='<?php echo URL?>DomoticaController/'">
                        Controlar dom&oacute;tica
                    </div>
                </div>
                <?php
                }
                if($permisos->getPer_per_compras())
                {
                ?>
                <div class="row">
                    <div class="col text-center btn btn-primary" onclick="location.href='<?php echo URL?>DefaultController/dispositivos'">
                        Comprar
                    </div>
                </div>
                <?php
                }
                if($permisos->getPer_per_panel())
                {
                ?>
                <div class="row">
                    <div class="col text-center btn btn-primary" onclick="location.href='<?php echo URL?>PanelController/'">
                        Monitorear panel
                    </div>
                </div>
                <?php
                }
                if($permisos->getPer_per_editar())
                {
                ?>
                <div class="row">
                    <div class="col text-center btn btn-primary" onclick="location.href='<?php echo URL?>DomoticaController/'">
                        Editar art&iacute;culos
                    </div>
                </div>
                <?php
                }
                ?>
                <div class="row">
                    <div class="col text-center btn btn-danger" onclick="location.href='<?php echo URL?>UsuarioController/salir'">
                        Cerrar sesi&oacute;n
                    </div>
                </div>
            </div>         
        </div>
        <div class="col-12 text-center d-md-none">
        <img src="<?php echo URL?>public/img/mascotas/Mexis_Presentando.png" class="img-fluid" alt="Responsive image" width="400px">
        </div>
    </div>
</div>
