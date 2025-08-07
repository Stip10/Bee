<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
	public function index()
	{
		$data["tbl_faq"] = $this->M_faq->SemuaData();
		$data["tbl_header"] = $this->M_header->SemuaData();
		$data["tbl_portfolio"] = $this->M_portofolio->SemuaData();

		$this->load->view("home", $data);
	}

	public function kirim_proses()
	{
		$this->load->view("kirim_proses");
	}
}
