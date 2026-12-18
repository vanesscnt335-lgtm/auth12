<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index()
    {
        // Memeriksa session login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            return;
        }

        $data['nama'] = $this->session->userdata('user_name');
        $data['email'] = $this->session->userdata('user_email');

        $this->load->view('dashboard', $data);
    }
}