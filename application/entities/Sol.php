<?php
namespace entities;

class Sol
{
	private $sol_sol_id;
	private $sol_sol_datetime;
	private $sol_sol_date;
	private $sol_sol_time;
	private $sol_sol_elevation;
	private $sol_sol_azimut;

	public function getSol_sol_id()
	{
		return $this->sol_sol_id;
	}

	public function getSol_sol_datetime()
	{
		return $this->sol_sol_datetime;
	}

	public function getSol_sol_date()
	{
		return $this->sol_sol_date;
	}

	public function getSol_sol_time()
	{
		return $this->sol_sol_time;
	}

	public function getSol_sol_elevation()
	{
		return $this->sol_sol_elevation;
	}

	public function getSol_sol_azimut()
	{
		return $this->sol_sol_azimut;
	}

	public function setSol_sol_id($sol_sol_id)
	{
		$this->sol_sol_id=$sol_sol_id;
	}

	public function setSol_sol_datetime($sol_sol_datetime)
	{
		$this->sol_sol_datetime=$sol_sol_datetime;
	}

	public function setSol_sol_date($sol_sol_date)
	{
		$this->sol_sol_date=$sol_sol_date;
	}

	public function setSol_sol_time($sol_sol_time)
	{
		$this->sol_sol_time=$sol_sol_time;
	}

	public function setSol_sol_elevation($sol_sol_elevation)
	{
		$this->sol_sol_elevation=$sol_sol_elevation;
	}

	public function setSol_sol_azimut($sol_sol_azimut)
	{
		$this->sol_sol_azimut=$sol_sol_azimut;
	}
}