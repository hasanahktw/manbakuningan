<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Loginrest extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('resepsionis');
        $this->load->model('m_beranda');
        $this->load->model('bk');
    }

    public function index()
    {
        $data = array(
            'data_profil' => $this->m_beranda->get_profil()->result()
        );

        if($this->resepsionis->is_logged_in())
        {
            redirect("resepsionis/dashboard");
        }
        else
        {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() == TRUE) {
                $username = $this->input->post("username", TRUE);
                $password = MD5($this->input->post('password', TRUE));
                $checking = $this->bk->check_login('tbl_users', array('username' => $username), array('password' => $password));

                if ($checking != FALSE) {
                    foreach ($checking as $apps) {
                        $session_data = array(
                            'user_id'   => $apps->id_user,
                            'user_name' => $apps->username,
                            'user_pass' => $apps->password,
                            'user_nama' => $apps->nama_user,
                            'role'      => $apps->role
                        );
                        $this->session->set_userdata($session_data);
                        redirect('resepsionis/dashboard/');
                    }
                } else {
                    $data['error'] = '<div class="alert alert-danger" style="margin-top: 3px">username atau password salah !</div>';
                    $this->load->view('loginresepsionis', $data);
                }
            } else {
                $this->load->view('loginresepsionis', $data);
            }
        }
    }
}
