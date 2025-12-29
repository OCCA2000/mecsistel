<?php
namespace entities;

class Panel
{
	private $pan_pan_id;
	private $pan_pan_datetime;
	private $pan_pan_date;
	private $pan_pan_time;
	private $pan_pan_pressure;
	private $pan_pan_radiation;
	private $pan_pan_humidity;
	private $pan_pan_temperature;
	private $pan_pan_angle;

	public function getPan_pan_id()
	{
		return $this->pan_pan_id;
	}

	public function getPan_pan_datetime()
	{
		return $this->pan_pan_datetime;
	}

	public function getPan_pan_date()
	{
		return $this->pan_pan_date;
	}

	public function getPan_pan_time()
	{
		return $this->pan_pan_time;
	}

	public function getPan_pan_pressure()
	{
		return $this->pan_pan_pressure;
	}

	public function getPan_pan_radiation()
	{
		return $this->pan_pan_radiation;
	}

	public function getPan_pan_humidity()
	{
		return $this->pan_pan_humidity;
	}

	public function getPan_pan_temperature()
	{
		return $this->pan_pan_temperature;
	}

	public function getPan_pan_angle()
	{
		return $this->pan_pan_angle;
	}

	public function setPan_pan_id($pan_pan_id)
	{
		$this->pan_pan_id=$pan_pan_id;
	}

	public function setPan_pan_datetime($pan_pan_datetime)
	{
		$this->pan_pan_datetime=$pan_pan_datetime;
	}

	public function setPan_pan_date($pan_pan_date)
	{
		$this->pan_pan_date=$pan_pan_date;
	}

	public function setPan_pan_time($pan_pan_time)
	{
		$this->pan_pan_time=$pan_pan_time;
	}

	public function setPan_pan_pressure($pan_pan_pressure)
	{
		$this->pan_pan_pressure=$pan_pan_pressure;
	}

	public function setPan_pan_radiation($pan_pan_radiation)
	{
		$this->pan_pan_radiation=$pan_pan_radiation;
	}

	public function setPan_pan_humidity($pan_pan_humidity)
	{
		$this->pan_pan_humidity=$pan_pan_humidity;
	}

	public function setPan_pan_temperature($pan_pan_temperature)
	{
		$this->pan_pan_temperature=$pan_pan_temperature;
	}

	public function setPan_pan_angle($pan_pan_angle)
	{
		$this->pan_pan_angle=$pan_pan_angle;
	}
}