<?php 
if(!isset($_SESSION)) 
	session_start(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport"
	content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Bootstrap CSS -->
<link rel="stylesheet"
	href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
	integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z"
	crossorigin="anonymous">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo URL?>public/css/cabeza.css">
<link rel="stylesheet"
	href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script type="text/javaScript">
	if(localStorage.getItem("matrizProductos")==null && localStorage.getItem("totalProductos")==null)
	{
		localStorage.setItem("matrizProductos", "");
		localStorage.setItem("totalProductos", "0.00");
		localStorage.setItem("contadorCarrito", 0);
		localStorage.setItem("nombre", "");
		localStorage.setItem("apellido", "");
		localStorage.setItem("celular", "");
		localStorage.setItem("correo", "");
	}
    var titulo  = '<?php echo $titulo; ?>';
    if (titulo=='MECSISTEL | Tus compras') 
    {
    	localStorage.setItem("contadorCarrito", parseInt(localStorage.getItem("contadorCarrito"))+1);
    }
</script>
<link rel="apple-touch-icon" sizes="57x57" href="<?php echo URL?>public/img/favicon/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="<?php echo URL?>public/img/favicon/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo URL?>public/img/favicon/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="<?php echo URL?>public/img/favicon/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo URL?>public/img/favicon/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="<?php echo URL?>public/img/favicon/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="<?php echo URL?>public/img/favicon/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="<?php echo URL?>public/img/favicon/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo URL?>public/img/favicon/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="<?php echo URL?>public/img/favicon/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo URL?>public/img/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="<?php echo URL?>public/img/favicon/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo URL?>public/img/favicon/favicon-16x16.png">
<!-- Facebook Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '463874780940058');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=463874780940058&ev=PageView&noscript=1"
/></noscript>
<!-- End Facebook Pixel Code -->

<!-- Configuración para seleccionar una fecha -->
<!--<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/cupertino/jquery-ui.css">-->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/overcast/jquery-ui.css">
<!--<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/redmond/jquery-ui.css">-->
<!--<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">-->
<!--<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/start/jquery-ui.css">-->
<script
	src="https://code.jquery.com/jquery-3.6.0.min.js"
	integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
	crossorigin="anonymous"
></script>
<script
	src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"
	integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA=="
	crossorigin="anonymous"
	referrerpolicy="no-referrer"
></script>
<script src="<?php echo URL?>/public/js/datepicker-es.js"></script>
<!-- -->

<title><?php echo $titulo?></title>
    <?php
    for($x=0;$x<7;$x++)
    {
        $activo[]="";
        $navegar[]="nav-link";
    }
    switch ($titulo) {
        case "MECSISTEL | Inicio":
            $activo[0] = "active";
            $navegar[0] = "disabled";
            break;
        case "MECSISTEL | Nosotros":
            $activo[1] = "active";
            $navegar[1] = "disabled";
            break;
        case "MECSISTEL | Publicaciones":
            $activo[2] = "active";
            //$navegar[2] = "disabled";
            break;
        case "MECSISTEL | Servicios":
            $activo[3] = "active";
            $navegar[3] = "disabled";
            break;
        case "MECSISTEL | Cursos":
            $activo[4] = "active";
            //$navegar[4] = "disabled";
            break;
        case "MECSISTEL | Dispositivos":
            $activo[5] = "active";
            $navegar[5] = "disabled";
            break;
        case "MECSISTEL | Contacto":
            $activo[6] = "active";
            $navegar[6] = "disabled";
            break;
    }
    ?>
  </head>
<body>
	<div class="container">
		<div class="row">
			<div class="col-12 col-sm-5 col-lg-4 col-xl-3">
				<img class="img-fluid max-width: 100% height: auto"
					src="<?php echo URL?>public/img/cabecera.png" alt="test">
			</div>
			<div class="col">
				<div class="container">
					<div class="row">
						<div class="col-12 col-sm-5 col-lg-8"></div>
						<div class="col-12 col-sm-7 col-lg-4" align="center">
							<a href="https://www.facebook.com/mecsistel" target="_blank"
								class="fa fa-facebook"></a> 
							<a href="https://twitter.com/mecsistel_ec" target="_blank" 
								class="fa fa-twitter"></a>
							<a href="https://www.instagram.com/mecsistel/" target="_blank"
								class="fa fa-instagram"></a> 
							<a href="https://www.youtube.com/channel/UC1vrsDZH5GzBVNe38VC3zbQ" target="_blank"
								class="fa fa-youtube"></a>
							<a href="https://api.whatsapp.com/send?phone=593986790471&text=%C2%A1Hola!%20Necesito%20tu%20ayuda." target="_blank" 
								class="fa fa-whatsapp"></a>
						</div>
					</div>
					<div class="row">
						<div class="col-12 col-sm-5 col-lg-8"></div>
						<div class="col-12 col-sm-7 col-lg-4" align="center">
							<?php
							if (!isset($_SESSION['nombre']) || $_SESSION['nombre']=="")
							{
							?>
							<a href="<?php echo URL?>UsuarioController/index/" class="cabeza"><i class="fa fa-user"></i>Iniciar Sesi&oacute;n</a>
							<?php
							}
							else if ($_SESSION['nombre']!="")
							{
							?>
							<a href="<?php echo URL?>UsuarioController/perfil" class="cabeza"><i class="fa fa-user"></i><?php  echo $_SESSION['nombre'] ?></a>
							<?php
							}
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="col-lg-1"></div>
		<a class="navbar-brand" href="#">Menú</a>
		<button class="navbar-toggler" type="button" data-toggle="collapse"
			data-target="#navbarSupportedContent"
			aria-controls="navbarSupportedContent" aria-expanded="false"
			aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarSupportedContent">
			<ul class="navbar-nav mr-auto nav-lg">
				<li class=<?php echo $activo[0]?>><a class=<?php echo "'nav-link ".$navegar[0]."'"?> href="<?php echo URL?>DefaultController/index/">Inicio</a></li>
				<li class=<?php echo $activo[1]?>><a class=<?php echo "'nav-link ".$navegar[1]."'"?> href="<?php echo URL?>DefaultController/nosotros/">Nosotros</a></li>
				<li class=<?php echo $activo[2]?>><a class=<?php echo "'nav-link ".$navegar[2]."'"?> href="<?php echo URL?>PublicacionesController/index/">Publicaciones</a></li>
				<li class=<?php echo $activo[3]?>><a class=<?php echo "'nav-link ".$navegar[3]."'"?> href="<?php echo URL?>DefaultController/servicios/">Servicios</a></li>
				<li class=<?php echo $activo[4]?>><a class=<?php echo "'nav-link ".$navegar[4]."'"?> href="<?php echo URL?>DefaultController/cursos/">Cursos</a></li>
				<li class=<?php echo $activo[5]?>><a class=<?php echo "'nav-link ".$navegar[5]."'"?> href="<?php echo URL?>DefaultController/dispositivos/">Dispositivos</a></li>
				<li class=<?php echo $activo[6]?>><a class=<?php echo "'nav-link ".$navegar[6]."'"?> href="<?php echo URL?>DefaultController/contacto/">Contacto</a></li>
				<!--
				<li class="nav-item dropdown"><a class="nav-link dropdown-toggle"
					href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
					aria-haspopup="true" aria-expanded="false"> Dropdown </a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
						<a class="dropdown-item" href="#">Action</a> <a
							class="dropdown-item" href="#">Another action</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="#">Something else here</a>
					</div>
				</li>
				-->
		</div>
		<div class="col-lg-1"></div>
	</nav>
