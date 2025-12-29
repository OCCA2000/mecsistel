<?php
namespace entities;

class Potencia
{
	private $pot_pot_id;
	private $pot_pot_datetime;
	private $pot_pot_date;
	private $pot_pot_time;
	private $pot_pot_voltage;
	private $pot_pot_current;
	private $pot_pot_power;
	private $pot_pot_case;

	public function getPot_pot_id()
	{
		return $this->pot_pot_id;
	}

	public function getPot_pot_datetime()
	{
		return $this->pot_pot_datetime;
	}

	public function getPot_pot_date()
	{
		return $this->pot_pot_date;
	}

	public function getPot_pot_time()
	{
		return $this->pot_pot_time;
	}

	public function getPot_pot_voltage()
	{
		return $this->pot_pot_voltage;
	}

	public function getPot_pot_current()
	{
		return $this->pot_pot_current;
	}

	public function getPot_pot_power()
	{
		return $this->pot_pot_power;
	}

	public function getPot_pot_case()
	{
		return $this->pot_pot_case;
	}

	public function setPot_pot_id($pot_pot_id)
	{
		$this->pot_pot_id=$pot_pot_id;
	}

	public function setPot_pot_datetime($pot_pot_datetime)
	{
		$this->pot_pot_datetime=$pot_pot_datetime;
	}

	public function setPot_pot_date($pot_pot_date)
	{
		$this->pot_pot_date=$pot_pot_date;
	}

	public function setPot_pot_time($pot_pot_time)
	{
		$this->pot_pot_time=$pot_pot_time;
	}

	public function setPot_pot_voltage($pot_pot_voltage)
	{
		$this->pot_pot_voltage=$pot_pot_voltage;
	}

	public function setPot_pot_current($pot_pot_current)
	{
		$this->pot_pot_current=$pot_pot_current;
	}

	public function setPot_pot_power($pot_pot_power)
	{
		$this->pot_pot_power=$pot_pot_power;
	}

	public function setPot_pot_case($pot_pot_case)
	{
		$this->pot_pot_case=$pot_pot_case;
	}
}