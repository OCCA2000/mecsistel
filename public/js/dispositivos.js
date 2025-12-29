function redirigirTipo(tipo,url) 
{
	url=url+'DefaultController/dispositivos/'+tipo;
	location.replace(url);
}

function redirigirSubtipo(tipo,subtipo,url) 
{
	url=url+'DefaultController/dispositivos/'+tipo+'/'+subtipo;
	location.replace(url);
}

function redirigirBuscar(texto,tipo,subtipo,url) 
{
	texto=texto.replace(/ /gi,'_');
	url=url+'DefaultController/dispositivos/'+tipo+'/'+subtipo+'/'+texto;
	location.replace(url);
}

function realizarRegistro(nombre, apellido, celular, correo) 
{
	localStorage.setItem("nombre", nombre);
	localStorage.setItem("apellido", apellido);
	localStorage.setItem("celular", celular);
	localStorage.setItem("correo", correo);
}

function insertarCarrito(url,imagen,codigo,nombre,precio,cantidad)
{
	matriz=localStorage.getItem("matrizProductos");
	valorCantidad=parseInt(cantidad);
	if(valorCantidad!=NaN && valorCantidad>0) 
	{
		subtotal=parseFloat(valorCantidad*precio).toFixed(2);
		total=parseFloat(subtotal)+parseFloat(localStorage.getItem("totalProductos"));
		total=parseFloat(total).toFixed(2);

		localStorage.setItem("totalProductos", total);
		matriz=matriz+[imagen,codigo,nombre,precio,cantidad,subtotal]+';';
		localStorage.setItem("matrizProductos", matriz);
		url=url+'DefaultController/dispositivos/';
		location.replace(url);
	}
	else 
	{
	  	alert("Ingresar valores mayores a cero.");
	}
}

