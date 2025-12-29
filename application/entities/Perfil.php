<?php
namespace entities;

class Perfil
{
	private $per_per_id;
	private $per_dic_id;
	private $per_per_domotica;
	private $per_per_compras;
	private $per_per_panel;
	private $per_per_editar;

	public function getPer_per_id()
	{
		return $this->per_per_id;
	}

	public function getPer_dic_id()
	{
		return $this->per_dic_id;
	}

	public function getPer_per_domotica()
	{
		return $this->per_per_domotica;
	}

	public function getPer_per_compras()
	{
		return $this->per_per_compras;
	}

	public function getPer_per_panel()
	{
		return $this->per_per_panel;
	}

	public function getPer_per_editar()
	{
		return $this->per_per_editar;
	}

	public function setPer_per_id($per_per_id)
	{
		$this->per_per_id=$per_per_id;
	}

	public function setPer_dic_id($per_dic_id)
	{
		$this->per_dic_id=$per_dic_id;
	}

	public function setPer_per_domotica($per_per_domotica)
	{
		$this->per_per_domotica=$per_per_domotica;
	}

	public function setPer_per_compras($per_per_compras)
	{
		$this->per_per_compras=$per_per_compras;
	}

	public function setPer_per_panel($per_per_panel)
	{
		$this->per_per_panel=$per_per_panel;
	}

	public function setPer_per_editar($per_per_editar)
	{
		$this->per_per_editar=$per_per_editar;
	}
}