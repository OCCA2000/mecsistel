<?php
namespace controllers;

use core\Controller;
use models\ProductoModel;
use entities\Producto;

class ProductoController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->loadModel("ProductoModel.php");
        // create new "model" (and pass the database connection)
        $this->con = $this->connectDb();
        $this->model = new ProductoModel($this->con);
    }
    
    public function __destruct()
    {
        $this->disconnectDb($this->con);
    }
    
    public function index($tipo = 0,$subtipo = 0,$texto = "default",$indiceInicial=1,$indiceFinal=1)
    {
        $titulo="MECSISTEL | Dispositivos";
        $bandera=1;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/productos/producto.php';
        require_once '../application/views/pie.php';
    }

    public function preventa($indice)
    {
        $titulo="MECSISTEL | Preventa";
        require_once '../application/views/cabeza.php';
        require_once '../application/views/productos/preventa.php';
        require_once '../application/views/pie.php';
    }

    public function carrito($validar="default")
    {
        $titulo="MECSISTEL | Tus compras";
        if ($validar=='validado') 
        {
            if(!isset($_POST["nombre"]))
            {
                require_once '../application/views/cabeza.php';
                require_once '../application/views/productos/carritocero.php';
                require_once '../application/views/pie.php';
            } 
            else 
            {
                $nombre = $_POST["nombre"];
                $apellido = $_POST["apellido"];
                $celular = $_POST["celular"];
                $correo = $_POST["correo"];
                $codigos = $_POST["codigos"];
                $vectorCodigos=explode(",", $codigos);
                unset($vectorCodigos[sizeof($vectorCodigos)-1]);
                $cantidades = $_POST["cantidades"];
                $vectorCantidades=explode(",", $cantidades);
                unset($vectorCantidades[sizeof($vectorCantidades)-1]);
                $celular = (int)($celular);
                $errores=0;

                if (!preg_match('/^[A-ZÁÉÍÓÚÑ ]+$/', strtoupper($nombre)))
                {
                    echo '<script>localStorage.setItem("nombre", "");</script>';
                    $errores += 1;
                }

                if (!preg_match('/^[A-ZÁÉÍÓÚÑ ]+$/', strtoupper($apellido)))
                {
                    echo '<script>localStorage.setItem("apellido", "");</script>';
                    $errores += 1;
                }

                if (!preg_match('/[9]\d{8}/', $celular))
                {
                    echo '<script>localStorage.setItem("celular", "");</script>';
                    $errores += 1;
                }

                if (!preg_match('/[-0-9a-zA-Z.+_]+@[-0-9a-zA-Z.+_]+.[a-zA-Z]{2,4}/', $correo))
                {
                    echo '<script>localStorage.setItem("correo", "");</script>';
                    $errores += 1;
                }

                $celular = '0'.strval($celular);

                echo '<script>localStorage.setItem("contadorCarrito", -1);</script>';
                
                if ($errores>0) 
                {
                    echo '<script>alert("Hubo un error en el ingreso de datos. Por favor, corregirlos.");</script>';
                    require_once '../application/views/cabeza.php';
                    require_once '../application/views/productos/carrito.php';
                    require_once '../application/views/pie.php';
                }
                else
                {
                    $verificar=$this->model->pedido($nombre,$apellido,$celular,$correo);
                    $pos=0;
                    if ($verificar==true) 
                    {
                        $pedidoCliente=$this->model->ultimoPedido();
                        foreach ($vectorCodigos as $codigo) 
                        {
                            $verificarDetalle=$this->model->pedidoDetalle($pedidoCliente->getPed_id(),$codigo,$vectorCantidades[$pos]);
                            $pos+=1;
                        }
                    }
                    
                    require_once '../application/views/cabeza.php';
                    require_once '../application/views/productos/registro.php';
                    require_once '../application/views/pie.php';
                }
            }
        }
        else
        {
            require_once '../application/views/cabeza.php';
            require_once '../application/views/productos/carrito.php';
            require_once '../application/views/pie.php';
        }
    }

    public function carritocero()
    {
        $titulo="MECSISTEL | Tus compras";
        require_once '../application/views/cabeza.php';
        require_once '../application/views/productos/carritocero.php';
        require_once '../application/views/pie.php';
    }
    
    public function tipos()
    {
        $mostrarTipos = $this->model->getTipos();
        foreach ($mostrarTipos as $tipo)
        {
            echo '<div>';
            echo '<a href="'.URL.'ProductoController/index/'.$tipo->getDic_id().'" class="producto">';
            echo $tipo->getDic_valor();
            echo "</a>";
            echo '</div>';
        }
    }

    public function seleccionarTipo($result = 0)
    {
        $mostrarTipos = $this->model->getTipos();
        if($result == 0)
        {
            echo '<div>';
            echo '<option selected value="0">TODOS</option>';
            echo '</div>';
            foreach ($mostrarTipos as $tipo)
            {
                echo '<div>';
                echo '<option value="'.$tipo->getDic_id().'">';
                echo $tipo->getDic_valor();
                echo '</option>';
                echo '</div>';
            }
        }
        else
        {
            echo '<div>';
            echo '<option value="0">TODOS</option>';
            echo '</div>';
            foreach ($mostrarTipos as $tipo)
            {
                if($result==$tipo->getDic_id())
                {
                    echo '<div>';
                    echo '<option selected value="'.$tipo->getDic_id().'">';
                    echo $tipo->getDic_valor();
                    echo '</option>';
                    echo '</div>';
                }
                else
                {
                    echo '<div>';
                    echo '<option value="'.$tipo->getDic_id().'">';
                    echo $tipo->getDic_valor();
                    echo '</option>';
                    echo '</div>';
                }
            }
        }
    }
    public function seleccionarSubtipo($result = 0,$subtipos=0)
    {
        if($result == 0 or $result == 1)
        {
            echo '<div>';
            echo '<option selected value="0">TODOS</option>';
            echo '</div>';
        }
        else
        {
            $mostrarSubtipos = $this->model->getSubtipos($result);
            echo '<div>';
            echo '<option value="0">TODOS</option>';
            echo '</div>';
            foreach ($mostrarSubtipos as $subtipo)
            {
                if($subtipos==$subtipo->getDic_id())
                {
                    echo '<div>';
                    echo '<option selected value="'.$subtipo->getDic_id().'">';
                    echo $subtipo->getDic_valor();
                    echo '</option>';
                    echo '</div>';
                }
                else
                {
                    echo '<div>';
                    echo '<option value="'.$subtipo->getDic_id().'">';
                    echo $subtipo->getDic_valor();
                    echo '</option>';
                    echo '</div>';
                }
            }
        }
    }

    public function tablaResultados($tipo=0,$subtipo=0,$txtBusqueda="default",$indiceInicial=1,$indiceFinal=1)
    {

        if($txtBusqueda=="")
        {
            $txtBusqueda="default";
        }

        $txtBusqueda=str_replace('_', ' ', $txtBusqueda);

        $obtenerResultados = $this->model->getResultados($tipo,$subtipo,$txtBusqueda);

        if ((sizeof($obtenerResultados)<$indiceFinal and $indiceFinal!=1) or (sizeof($obtenerResultados)<25)) 
            $elementos=sizeof($obtenerResultados);
        else if ($indiceFinal==1) 
            $elementos=25;
        else
            $elementos=$indiceFinal;

        if($elementos>0)
        {
            $indiceFinal=$obtenerResultados[$elementos-1]->getPro_id();

            foreach ($obtenerResultados as $resultado)
            {
                if ($resultado->getPro_id()>=$indiceInicial and $resultado->getPro_id()<=$indiceFinal)
                {
                    echo '<div class="row blanco">';
                    echo '<div class="col">';
                    echo '<h5>';
                    echo $resultado->getPro_nombre();
                    echo '</h5>';
                    echo '<b>';
                    echo 'ID: ';
                    echo $resultado->getPro_id();
                    echo '<br>';
                    echo 'Código: ';
                    echo $resultado->getPro_codigo();
                    echo '<br>';
                    echo 'Precio: $ ';
                    echo $resultado->getPro_precio();
                    echo '</b>';
                    echo '<br>';
                    echo '<br>';
                    echo $resultado->getPro_resumen();
                    echo '</div>';
                    echo '<div class="col-5 col-lg-3">';
                    echo '<div class="row justify-content-center">';
                    echo '<img src="'.URL.'public/img/productos/'.$resultado->getPro_imagen().'" class="img-fluid" alt="Responsive image">';
                    echo '</div>';
                    echo '<br>';
                    echo '<div class="row justify-content-center">';
                    echo '<a href="'.URL.'ProductoController/preventa/'.$resultado->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '<hr>';
                }
            }

            echo '<br>';
            echo '<div class="row justify-content-center">';
            echo '<nav aria-label="Page navigation example">';
            echo '  <ul class="pagination">';

            $url=URL.'DefaultController/dispositivos/'.$tipo.'/'.$subtipo.'/'.$txtBusqueda.'/'.($indiceInicial-26).'/'.($indiceInicial-1);

            if ($indiceInicial>1) 
            {
                echo '    <li class="page-item"><a class="page-link" href="'.$url.'">Anterior</a></li>';
            }

            $indiceInicial=$indiceFinal+1;
            if(sizeof($obtenerResultados)>$elementos+25)
                $indiceFinal=$obtenerResultados[$elementos+25]->getPro_id();
            else
                $indiceFinal=$obtenerResultados[sizeof($obtenerResultados)-1]->getPro_id();

            $url=URL.'DefaultController/dispositivos/'.$tipo.'/'.$subtipo.'/'.$txtBusqueda.'/'.$indiceInicial.'/'.$indiceFinal;

            if ($elementos!=sizeof($obtenerResultados)) 
            {
                echo '    <li class="page-item"><a class="page-link" href="'.$url.'">Siguiente</a></li>';
            }
            echo '  </ul>';
            echo '</nav>';
            echo '</div>';
        } 
        else 
        {
            echo '<div class="row" align="center">';
            echo '<div class="col">';
            echo '<h5>';
            echo 'No se encontr&oacute; ninguna coincidencia. Intente de nuevo usando otros par&aacute;metros de b&uacute;squeda.';
            echo '</h5>';
            echo '</div>';
            echo '</div>';
        }
    }

    public function obtenerDispositivo($id)
    {
        $dispositivo = $this->model->getDispositivo($id);
        echo '<div class="container blanco">';
        echo '<div class="row"  align="center">';
        echo '<div class="col">';
        echo '<img src="'.URL.'public/img/productos/'.$dispositivo->getPro_imagen().'" class="img-fluid" alt="Responsive image">';
        echo '</div>';
        echo '<div class="col">';
        echo '<h5 align="center">';
        echo $dispositivo->getPro_nombre();
        echo '</h5>';
        echo '<div align="left">';
        echo $dispositivo->getPro_resumen();
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="clearfix">&nbsp;</div>';
        echo '<div class="row"  align="center">';
        echo '<div class="col">';
        echo '<div class="precio">';
        echo 'Precio: $ '.$dispositivo->getPro_precio();
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<hr>';
        echo '<div class="row"  align="center">';
        echo '<div class="col">';
        echo '<div class="container">';
        echo '<form  name="FrmPagina" action="" method="post">';
        echo '<div class="row g-3 align-items-center">';
        echo '  <div class="col-6 col-sm-4">';
        echo '    <label for="cantidad" class="col-form-label"><b style="color:#0f75bc; font-size: 18px;">Cantidad: </b></label>';
        echo '  </div>';
        echo '  <div class="col-6 col-sm-4">';
        echo '    <input type="text" name="TxtCantidad" id="cantidad" class="form-control" value="1">';
        echo '  </div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        return $dispositivo;
    }

    public function ultimoValor()
    {
        return $this->model->getUltimoValor();
    }

    public function dispositivoRequerido($id)
    {
        return $this->model->getDispositivo($id);
    }
}