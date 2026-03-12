<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TestMail extends CI_Controller
{

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		
		$this->load->view('welcome_message');
	}

	public function send_test_mail()
	{

		$this->email->from('your@domain.com', 'Test Mail');
		$this->email->to("send@mail.com");
		$this->email->subject('Test Mail');
		$this->email->message("mail body");

		if ($this->email->send()) {
			echo "Mail sent successfully.";
		} else {
			echo "<pre>";
			print_r($this->email->print_debugger());
			echo "</pre>";
		}
		// $this->load->view('welcome_message');
	}
}
