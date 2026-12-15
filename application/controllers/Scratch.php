<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Scratch extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('buzz');
    }

    public function get_student_completable() {
        release_session_lock();
        header('Content-Type: application/json');

        $payload = get_buzz_student_completable_data($this);
        unset($payload['cached_at']);
        echo json_encode($payload);
    }
}
