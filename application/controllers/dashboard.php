<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
  public function index() {
    $data['title'] = 'Dashboard Catatan RS';
    $this->load->view('dashboard', $data);
  }
}
