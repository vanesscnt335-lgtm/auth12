
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    // Memeriksa apakah request berasal dari AJAX POST
    private function is_ajax_post()
    {
        return $this->input->method(TRUE) === 'POST'
            && $this->input->is_ajax_request();
    }

    // Mengirim respons JSON beserta token CSRF terbaru
    private function json_response($data, $status = 200)
    {
        $data['csrf'] = array(
            'token_name' => $this->security->get_csrf_token_name(),
            'token_hash' => $this->security->get_csrf_hash()
        );

        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    // LOGIN
    public function login()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        if ($this->is_ajax_post()) {

            $email = trim($this->input->post('email', TRUE));
            $password = $this->input->post('password');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
                empty($password)) {

                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Email dan password wajib diisi.'
                ), 400);
            }

            $user = $this->db
                ->get_where('users', array('email' => $email))
                ->row();

            if (!$user || !password_verify($password, $user->password)) {

                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Email atau password salah.'
                ), 401);
            }

            // Membuat session login
            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata(array(
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'is_logged_in' => TRUE
            ));

            return $this->json_response(array(
                'status' => true,
                'message' => 'Login berhasil!',
                'redirect' => site_url('dashboard')
            ));
        }

        $this->load->view('auth/login');
    }

    // REGISTER
    public function register()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        if ($this->is_ajax_post()) {

            $name = trim($this->input->post('name', TRUE));
            $email = trim($this->input->post('email', TRUE));
            $password = $this->input->post('password');
            $confirm = $this->input->post('confirm_password');

            if (
                $name === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($password) < 8 ||
                $password !== $confirm
            ) {
                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Periksa data. Password minimal 8 karakter dan konfirmasi harus sama.'
                ), 400);
            }

            $exists = $this->db
                ->get_where('users', array('email' => $email))
                ->row();

            if ($exists) {
                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Email sudah digunakan.'
                ), 409);
            }

            $this->db->insert('users', array(
                'name' => $name,
                'email' => $email,
                'password' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                )
            ));

            return $this->json_response(array(
                'status' => true,
                'message' => 'Registrasi berhasil! Silakan login.',
                'redirect' => site_url('login')
            ));
        }

        $this->load->view('auth/register');
    }

    // FORGOT PASSWORD
    public function forgot_password()
    {
        if ($this->is_ajax_post()) {

            $email = trim($this->input->post('email', TRUE));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Masukkan email yang valid.'
                ), 400);
            }

            $user = $this->db
                ->get_where('users', array('email' => $email))
                ->row();

            if (!$user) {
                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Email tidak ditemukan.'
                ), 404);
            }

            $token = bin2hex(random_bytes(32));

            $this->db->where('id', $user->id);
            $this->db->update('users', array(
                'reset_token' => hash('sha256', $token),
                'reset_expires_at' => date(
                    'Y-m-d H:i:s',
                    time() + 3600
                )
            ));

            // Simulasi tugas: link ditampilkan pada halaman.
            // Aplikasi nyata harus mengirimkannya melalui email.
            $reset_link = site_url('reset-password/' . $token);

            return $this->json_response(array(
                'status' => true,
                'message' => 'Link reset password berhasil dibuat.',
                'reset_link' => $reset_link
            ));
        }

        $this->load->view('auth/forgot_password');
    }

    // RESET PASSWORD
    public function reset_password($token = NULL)
    {
        if (
            !$token ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            show_404();
            return;
        }

        $token_hash = hash('sha256', $token);

        $user = $this->db
            ->where('reset_token', $token_hash)
            ->where('reset_expires_at >=', date('Y-m-d H:i:s'))
            ->get('users')
            ->row();

        if (!$user) {
            show_error(
                'Token tidak valid atau sudah kedaluwarsa.',
                400
            );
            return;
        }

        if ($this->is_ajax_post()) {

            $password = $this->input->post('password');
            $confirm = $this->input->post('confirm_password');

            if (
                strlen($password) < 8 ||
                $password !== $confirm
            ) {
                return $this->json_response(array(
                    'status' => false,
                    'message' => 'Password minimal 8 karakter dan konfirmasi harus sama.'
                ), 400);
            }

            $this->db->where('id', $user->id);
            $this->db->update('users', array(
                'password' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                'reset_token' => NULL,
                'reset_expires_at' => NULL
            ));

            return $this->json_response(array(
                'status' => true,
                'message' => 'Password berhasil diubah!',
                'redirect' => site_url('login')
            ));
        }

        $this->load->view('auth/reset_password', array(
            'token' => $token
        ));
    }

    // LOGOUT
    public function logout()
    {
        if (!$this->is_ajax_post()) {
            redirect('dashboard');
            return;
        }

        $this->session->sess_destroy();

        return $this->json_response(array(
            'status' => true,
            'message' => 'Logout berhasil.',
            'redirect' => site_url('login')
        ));
    }
}
