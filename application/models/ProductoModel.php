<?php
namespace models;
include_once APP.'entities/Producto.php';
include_once APP.'entities/Diccionario.php';
include_once APP.'entities/Pedidos.php';
use entities\Producto;
use entities\Diccionario;
use entities\Pedidos;
class ProductoModel
{
    private $connetion;
    function __construct($con) {
        $this->connetion=$con;
    }
    
    public function getTipos()
    {
        $sql = "SELECT * from diccionario where IS_ACTIVE_YN=1 and IS_DELETED_YN=0 and REF_ID=1";
        $result = mysqli_query($this->connetion, $sql);
        $records = array();
        
        while ($record = mysqli_fetch_array($result))
        {
            $objectProducto = new Diccionario();
            $objectProducto->setDic_id($record['DIC_ID']) ;
            $objectProducto->setRef_id($record['REF_ID']);
            $objectProducto->setDic_valor($record['DIC_VALOR']);
            $objectProducto->setDic_codigo($record['DIC_CODIGO']);
            $objectProducto->setDic_palabras($record['DIC_PALABRAS']);
            array_push($records,$objectProducto);
        }
        
        return $records;
    }

    public function getSubtipos($result)
    {
        $sql = "SELECT D.*, R.REF_DESCRIPCION FROM diccionario D, referencia R WHERE D.REF_ID=".$result." and  D.REF_ID = R.REF_ID ORDER BY REF_DESCRIPCION, DIC_VALOR";
        $result = mysqli_query($this->connetion, $sql);
        $records = array();
        
        while ($record = mysqli_fetch_array($result))
        {
            $objectProducto = new Diccionario();
            $objectProducto->setDic_id($record['DIC_ID']) ;
            $objectProducto->setRef_id($record['REF_ID']);
            $objectProducto->setDic_valor($record['DIC_VALOR']);
            $objectProducto->setDic_codigo($record['DIC_CODIGO']);
            $objectProducto->setDic_palabras($record['DIC_PALABRAS']);
            array_push($records,$objectProducto);
        }
        
        return $records;
    }

    public function getResultados($tipo,$subtipo,$txtBusqueda)
    {
        $sql = "SELECT PRO_ID, PRO_TIPO, PRO_SUBTIPO, PRO_CODIGO, PRO_NOMBRE, PRO_CARACTERISTICAS, PRO_FOB, PRO_COSTO, PRO_PRECIO, PRO_IMAGEN, PRO_STOCK, PRO_CANTIDADMINIMA, PRO_PALABRAS, P.IS_ACTIVE_YN, D1.DIC_VALOR AS PRO_TIPO_DESC, D2.DIC_VALOR AS PRO_SUBTIPO_DESC, PRO_RESUMEN, PRO_ESPECIFICACIONES from producto P, diccionario D1, diccionario D2 where P.IS_DELETED_YN = 0 and PRO_TIPO = D1.DIC_ID and PRO_SUBTIPO = D2.DIC_ID";
        if ($txtBusqueda!="default")
        {
            $sql.= " and (";
            $sql.= "(PRO_NOMBRE like '%".$txtBusqueda."%' OR D1.DIC_VALOR like '%".$txtBusqueda."%' OR D2.DIC_VALOR like '%".$txtBusqueda."%' OR D2.DIC_PALABRAS like '%".$txtBusqueda."%' OR D1.DIC_PALABRAS like '%".$txtBusqueda."%'  OR PRO_PALABRAS like '%".$txtBusqueda."%')";
            /*
            $palabras=explode(" ", $txtBusqueda);
            foreach ($palabras as $palabra) 
            {
                $sql.= " or (PRO_NOMBRE like '%".$palabra."%' OR D1.DIC_VALOR like '%".$palabra."%' OR D2.DIC_VALOR like '%".$palabra."%' OR D2.DIC_PALABRAS like '%".$palabra."%' OR D1.DIC_PALABRAS like '%".$palabra."%'  OR PRO_PALABRAS like '%".$palabra."%')";
            }
            */
            $sql.= ")";
        }
        if ($tipo!=0)
        {
            $sql.= " and PRO_TIPO = ".$tipo." ";
        }
        if ($subtipo!=0)
        {
            $sql.= " and PRO_SUBTIPO = ".$subtipo." ";
        }
        
        $sql.=" order by PRO_ID ";

        $result = mysqli_query($this->connetion, $sql);
        $records = array();
        
        while ($record = mysqli_fetch_array($result))
        {
            $objectProducto = new Producto();
            $objectProducto->setPro_id($record['PRO_ID']) ;
            $objectProducto->setPro_tipo($record['PRO_TIPO']);
            $objectProducto->setPro_subtipo($record['PRO_SUBTIPO']);
            $objectProducto->setPro_codigo($record['PRO_CODIGO']);
            $objectProducto->setPro_nombre($record['PRO_NOMBRE']);
            $objectProducto->setPro_caracteristicas($record['PRO_CARACTERISTICAS']);
            $objectProducto->setPro_palabras($record['PRO_PALABRAS']);
            $objectProducto->setPro_fob($record['PRO_FOB']);
            $objectProducto->setPro_costo($record['PRO_COSTO']);
            $objectProducto->setPro_precio($record['PRO_PRECIO']);
            $objectProducto->setPro_imagen($record['PRO_IMAGEN']);
            $objectProducto->setPro_stock($record['PRO_STOCK']);     
            $objectProducto->setPro_cantidadminima($record['PRO_CANTIDADMINIMA']);
            $objectProducto->setPro_resumen($record['PRO_RESUMEN']);
            $objectProducto->setPro_especificaciones($record['PRO_ESPECIFICACIONES']);
            array_push($records,$objectProducto);
        }
        
        return $records;
    }

    public function getDispositivo($id)
    {
        $sql = "SELECT * from producto where PRO_ID=".$id;
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        $objectProducto = new Producto();
        $objectProducto->setPro_id($record['PRO_ID']) ;
        $objectProducto->setPro_tipo($record['PRO_TIPO']);
        $objectProducto->setPro_subtipo($record['PRO_SUBTIPO']);
        $objectProducto->setPro_codigo($record['PRO_CODIGO']);
        $objectProducto->setPro_nombre($record['PRO_NOMBRE']);
        $objectProducto->setPro_caracteristicas($record['PRO_CARACTERISTICAS']);
        $objectProducto->setPro_palabras($record['PRO_PALABRAS']);
        $objectProducto->setPro_fob($record['PRO_FOB']);
        $objectProducto->setPro_costo($record['PRO_COSTO']);
        $objectProducto->setPro_precio($record['PRO_PRECIO']);
        $objectProducto->setPro_imagen($record['PRO_IMAGEN']);
        $objectProducto->setPro_stock($record['PRO_STOCK']);     
        $objectProducto->setPro_cantidadminima($record['PRO_CANTIDADMINIMA']);
        $objectProducto->setPro_resumen($record['PRO_RESUMEN']);
        $objectProducto->setPro_especificaciones($record['PRO_ESPECIFICACIONES']);

        return $objectProducto;
    }

    public function getPedido($codigo)
    {
        $sql = "SELECT * from producto where PRO_CODIGO='".$codigo."'";
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        $objectProducto = new Producto();
        $objectProducto->setPro_id($record['PRO_ID']) ;
        $objectProducto->setPro_tipo($record['PRO_TIPO']);
        $objectProducto->setPro_subtipo($record['PRO_SUBTIPO']);
        $objectProducto->setPro_codigo($record['PRO_CODIGO']);
        $objectProducto->setPro_nombre($record['PRO_NOMBRE']);
        $objectProducto->setPro_caracteristicas($record['PRO_CARACTERISTICAS']);
        $objectProducto->setPro_palabras($record['PRO_PALABRAS']);
        $objectProducto->setPro_fob($record['PRO_FOB']);
        $objectProducto->setPro_costo($record['PRO_COSTO']);
        $objectProducto->setPro_precio($record['PRO_PRECIO']);
        $objectProducto->setPro_imagen($record['PRO_IMAGEN']);
        $objectProducto->setPro_stock($record['PRO_STOCK']);     
        $objectProducto->setPro_cantidadminima($record['PRO_CANTIDADMINIMA']);
        $objectProducto->setPro_resumen($record['PRO_RESUMEN']);
        $objectProducto->setPro_especificaciones($record['PRO_ESPECIFICACIONES']);

        return $objectProducto;
    }

    public function pedido($nombre,$apellido,$celular,$correo)
    {
        $hoyUTC=date("Y-m-d H:i:s");
        $fecha=date("Y-m-d H:i:s", strtotime($hoyUTC."- 6 hours"));
        $result = false;
        $sql = "insert into pedido(PED_NOMBRE, PED_TELEFONO, PED_CORREO, CREATION_DATE, LASTKEY_DATE) values(?,?,?,?,?)";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "sssss", $val1, $val2, $val3, $val4, $val5);
        $val1 = $nombre.' '.$apellido;
        $val2 = $celular;
        $val3 = $correo;
        $val4 = $fecha;
        $val5 = $fecha;
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) 
        {
            $result=true;
        }
        return $result;
    }

    public function ultimoPedido()
    {
        $sql = "SELECT * from pedido where IS_ACTIVE_YN=1 and IS_DELETED_YN=0 ORDER BY CREATION_DATE DESC LIMIT 1";
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        $objectPublicacion = new Pedidos();
        $objectPublicacion->setPed_id($record['PED_ID']);
        $objectPublicacion->setPed_nombre($record['PED_NOMBRE']);
        $objectPublicacion->setPed_telefono($record['PED_TELEFONO']);
        $objectPublicacion->setPed_correo($record['PED_CORREO']);
        return $objectPublicacion;
    }

    public function getUltimoValor()
    {
        $sql = "SELECT * from producto where IS_ACTIVE_YN=1 and IS_DELETED_YN=0 ORDER BY CREATION_DATE DESC LIMIT 1";
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        return $record['PRO_ID'];
    }

    public function pedidoDetalle($id,$codigo,$cantidad)
    {
        $hoyUTC=date("Y-m-d H:i:s");
        $fecha=date("Y-m-d H:i:s", strtotime($hoyUTC."- 6 hours"));
        $result = false;
        $producto=$this->getPedido($codigo);
        $sql = "insert into detallepedido(PED_ID, PRO_ID, DPE_PRECIO, DPE_CANTIDAD, CREATION_DATE, LASTKEY_DATE) values(?,?,?,?,?,?)";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "ddddss", $val1, $val2, $val3, $val4, $val5, $val6);
        $val1 = $id;
        $val2 = $producto->getPro_id();
        $val3 = $producto->getPro_precio();
        $val4 = $cantidad;
        $val5 = $fecha;
        $val6 = $fecha;
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) 
        {
            $result=true;
        }
        return $result;
    }
    
    public function save($product)
    {
        $result = false;
        $sql = "insert into product(description, price, status) values(?,?,?)";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "sds", $val1, $val2, $val3);
        $val1 = $product->getDescription();
        $val2 = $product->getPrice();
        $val3 = $product->getStatus();
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) {
            $result=true;
        }
        return $result;
    }

    public function update($product){
        $result = false;
        $sql = "update product set description = ?, price = ?, status = ? where id=?";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "sdsi", $val1, $val2, $val3, $val4);
        $val1 = $product->getDescription();
        $val2 = $product->getPrice();
        $val3 = $product->getStatus();
        $val4 = $product->getId();
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) {
            $result=true;
        }
        return $result;
    }
    //DELETE FROM `product` WHERE 0
    public function delete($product){
        $result = false;
        $sql = "DELETE FROM product where id=?";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "i", $val1);
        $val1 = $product->getId();
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) {
            $result=true;
        }
        return $result;
    }
}