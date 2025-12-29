<?php
namespace entities;

class Usuario
{
	private $usu_usu_id;
	private $usu_usu_perfil;
	private $usu_usu_ingreso;
	private $usu_usu_clave;
	private $usu_usu_nombre;
	private $usu_usu_email;
	private $usu_usu_telefono;
	private $usu_is_active_yn;
	private $usu_is_deleted_yn;
	private $usu_creation_date;
	private $usu_creator;
	private $usu_lastkey_date;
	private $usu_lastkeyer;
	private $usu_usu_editar;

	public function getUsu_usu_id()
	{
		return $this->usu_usu_id;
	}

	public function getUsu_usu_perfil()
	{
		return $this->usu_usu_perfil;
	}

	public function getUsu_usu_ingreso()
	{
		return $this->usu_usu_ingreso;
	}

	public function getUsu_usu_clave()
	{
		return $this->usu_usu_clave;
	}

	public function getUsu_usu_nombre()
	{
		return $this->usu_usu_nombre;
	}

	public function getUsu_usu_email()
	{
		return $this->usu_usu_email;
	}

	public function getUsu_usu_telefono()
	{
		return $this->usu_usu_telefono;
	}

	public function getUsu_is_active_yn()
	{
		return $this->usu_is_active_yn;
	}

	public function getUsu_is_deleted_yn()
	{
		return $this->usu_is_deleted_yn;
	}

	public function getUsu_creation_date()
	{
		return $this->usu_creation_date;
	}

	public function getUsu_creator()
	{
		return $this->usu_creator;
	}

	public function getUsu_lastkey_date()
	{
		return $this->usu_lastkey_date;
	}

	public function getUsu_lastkeyer()
	{
		return $this->usu_lastkeyer;
	}

	public function getUsu_usu_editar()
	{
		return $this->usu_usu_editar;
	}

	public function setUsu_usu_id($usu_usu_id)
	{
		$this->usu_usu_id=$usu_usu_id;
	}

	public function setUsu_usu_perfil($usu_usu_perfil)
	{
		$this->usu_usu_perfil=$usu_usu_perfil;
	}

	public function setUsu_usu_ingreso($usu_usu_ingreso)
	{
		$this->usu_usu_ingreso=$usu_usu_ingreso;
	}

	public function setUsu_usu_clave($usu_usu_clave)
	{
		$this->usu_usu_clave=$usu_usu_clave;
	}

	public function setUsu_usu_nombre($usu_usu_nombre)
	{
		$this->usu_usu_nombre=$usu_usu_nombre;
	}

	public function setUsu_usu_email($usu_usu_email)
	{
		$this->usu_usu_email=$usu_usu_email;
	}

	public function setUsu_usu_telefono($usu_usu_telefono)
	{
		$this->usu_usu_telefono=$usu_usu_telefono;
	}

	public function setUsu_is_active_yn($usu_is_active_yn)
	{
		$this->usu_is_active_yn=$usu_is_active_yn;
	}

	public function setUsu_is_deleted_yn($usu_is_deleted_yn)
	{
		$this->usu_is_deleted_yn=$usu_is_deleted_yn;
	}

	public function setUsu_creation_date($usu_creation_date)
	{
		$this->usu_creation_date=$usu_creation_date;
	}

	public function setUsu_creator($usu_creator)
	{
		$this->usu_creator=$usu_creator;
	}

	public function setUsu_lastkey_date($usu_lastkey_date)
	{
		$this->usu_lastkey_date=$usu_lastkey_date;
	}

	public function setUsu_lastkeyer($usu_lastkeyer)
	{
		$this->usu_lastkeyer=$usu_lastkeyer;
	}

	public function setUsu_usu_editar($usu_usu_editar)
	{
		$this->usu_usu_editar=$usu_usu_editar;
	}
}