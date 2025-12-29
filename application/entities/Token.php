<?php
namespace entities;

class Token
{
	private $tok_tok_id;
	private $tok_usu_id;
	private $tok_tok_token;
	private $tok_tok_estado;
	private $tok_tok_fecha;

	public function getTok_tok_id()
	{
		return $this->tok_tok_id;
	}

	public function getTok_usu_id()
	{
		return $this->tok_usu_id;
	}

	public function getTok_tok_token()
	{
		return $this->tok_tok_token;
	}

	public function getTok_tok_estado()
	{
		return $this->tok_tok_estado;
	}

	public function getTok_tok_fecha()
	{
		return $this->tok_tok_fecha;
	}

	public function setTok_tok_id($tok_tok_id)
	{
		$this->tok_tok_id=$tok_tok_id;
	}

	public function setTok_usu_id($tok_usu_id)
	{
		$this->tok_usu_id=$tok_usu_id;
	}

	public function setTok_tok_token($tok_tok_token)
	{
		$this->tok_tok_token=$tok_tok_token;
	}

	public function setTok_tok_estado($tok_tok_estado)
	{
		$this->tok_tok_estado=$tok_tok_estado;
	}

	public function setTok_tok_fecha($tok_tok_fecha)
	{
		$this->tok_tok_fecha=$tok_tok_fecha;
	}
}