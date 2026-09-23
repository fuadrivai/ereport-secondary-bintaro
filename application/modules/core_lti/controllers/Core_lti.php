<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Core_lti extends CI_Controller
{
    // LTI 1.3 Configuration
    private $client_id = 'b9e0274c-0d46-4e66-b642-c7bacf069ea7';
    private $auth_url = 'https://api.agilixbuzz.com/lti/authentication';

    function __construct()
    {
        parent::__construct();
        $get_tasm = $this->db->query("SELECT tahun FROM tahun WHERE aktif = 'Y'")->row_array();
        $this->d['tasm'] = $get_tasm['tahun'];
        $this->d['ta'] = substr($get_tasm['tahun'], 0, 4);
        
        // Load URL helper if not loaded
        $this->load->helper('url');
    }

    // Step 1: LTI 1.3 Login Initiation
    public function login()
    {
        $iss = $this->input->post('iss') ?: $this->input->get('iss');
        $login_hint = $this->input->post('login_hint') ?: $this->input->get('login_hint');
        $target_link_uri = $this->input->post('target_link_uri') ?: $this->input->get('target_link_uri');
        $lti_message_hint = $this->input->post('lti_message_hint') ?: $this->input->get('lti_message_hint');
        $client_id = $this->input->post('client_id') ?: $this->input->get('client_id') ?: $this->client_id;

        if (!$iss || !$login_hint || !$target_link_uri) {
            $this->d['error'] = "Invalid LTI 1.3 Login Initiation. Missing parameters.";
            $this->load->view('student_tracker', $this->d);
            return;
        }

        // Generate state and nonce
        $state = bin2hex(random_bytes(16));
        $nonce = bin2hex(random_bytes(16));

        // Save state in session
        $this->load->library('session');
        $this->session->set_userdata('lti_state', $state);

        // Hardcoding the exact redirect URI configured in Agilix Buzz to prevent mismatch errors
        // caused by the local base_url ('http://localhost/secondary') in CodeIgniter config.
        $exact_redirect_uri = 'https://report.mhis.link/bintaro/secondary/core_lti/launch';

        // Build redirect URL
        $auth_params = [
            'scope' => 'openid',
            'response_type' => 'id_token',
            'client_id' => $client_id,
            'redirect_uri' => $exact_redirect_uri,
            'login_hint' => $login_hint,
            'state' => $state,
            'response_mode' => 'form_post',
            'nonce' => $nonce,
            'prompt' => 'none'
        ];

        if ($lti_message_hint) {
            $auth_params['lti_message_hint'] = $lti_message_hint;
        }

        $redirect_url = $this->auth_url . '?' . http_build_query($auth_params);

        // Redirect to LMS authorization endpoint
        header("Location: $redirect_url");
        exit;
    }

    // Step 2: LTI 1.3 Launch (Receives id_token)
    public function launch()
    {
        $id_token = $this->input->post('id_token');
        $state = $this->input->post('state');
        $error = $this->input->post('error');

        // Allow GET for testing fallback (optional)
        if (empty($id_token) && ENVIRONMENT !== 'production' && $this->input->get('name')) {
             $payload = ['name' => $this->input->get('name')];
        } else {

            if ($error) {
                $this->d['error'] = "LMS Authorization Error: " . $error;
                $this->load->view('student_tracker', $this->d);
                return;
            }

            if (empty($id_token)) {
                $this->d['error'] = "No id_token provided by the LMS. Please ensure LTI 1.3 is properly configured.";
                $this->load->view('student_tracker', $this->d);
                return;
            }

            // Decode JWT payload (id_token)
            $payload = $this->decode_jwt($id_token);

            if (!$payload) {
                $this->d['error'] = "Invalid JWT structure.";
                $this->load->view('student_tracker', $this->d);
                return;
            }
        }

        // Extract student name
        $student_name = '';
        if (isset($payload['name'])) {
            $student_name = $payload['name'];
        } else if (isset($payload['given_name']) && isset($payload['family_name'])) {
            $student_name = trim($payload['given_name'] . ' ' . $payload['family_name']);
        }

        if (empty($student_name)) {
            $post_dump = "<pre>" . print_r($payload, true) . "</pre>";
            $this->d['error'] = "Student name not found in LTI 1.3 JWT payload. Claims found:<br>" . $post_dump;
            $this->load->view('student_tracker', $this->d);
            return;
        }

        // Find the student in the database
        $this->db->where('nama', $student_name);
        $student = $this->db->get('m_siswa')->row_array();

        if (!$student) {
            $this->d['error'] = "Student '" . htmlentities($student_name) . "' not found in the system. Please ensure your LMS name matches the system name exactly.";
            $this->load->view('student_tracker', $this->d);
            return;
        }

        $this->d['student'] = $student;

        // Find the student's active class
        $ta = $this->d['ta'];
        $kelas_siswa = $this->db->query("SELECT b.* FROM t_kelas_siswa a JOIN m_kelas b ON a.id_kelas = b.id WHERE a.id_siswa = {$student['id']} AND a.ta = '$ta'")->row_array();

        if (!$kelas_siswa) {
            $this->d['error'] = "Student is not enrolled in any active class for the current academic year ($ta).";
            $this->load->view('student_tracker', $this->d);
            return;
        }

        $this->d['kelas'] = $kelas_siswa;

        $this->load->library('session');
        $this->session->set_userdata([
            'lti_student_id' => $student['id'],
            'lti_kelas_id' => $kelas_siswa['id']
        ]);

        // Get Targets for this Grade level (Tingkat)
        $this->db->where('tingkat', $kelas_siswa['tingkat']);
        $this->db->order_by('pillar', 'ASC');
        $this->d['targets'] = $this->db->get('core_targets')->result_array();

        // Get Submissions for this student
        $this->db->where('id_siswa', $student['id']);
        $this->db->where('tasm', $this->d['tasm']);
        $submissions = $this->db->get('core_submissions')->result_array();

        // Build Matrix for this single student
        $this->d['matrix'] = [];
        foreach ($submissions as $sub) {
            if (!isset($this->d['matrix'][$sub['target_id']])) {
                $this->d['matrix'][$sub['target_id']] = [
                    'approved_count' => 0,
                    'pending_count' => 0,
                    'rejected_count' => 0,
                    'submissions' => []
                ];
            }
            
            if ($sub['status'] == 'approved') {
                $this->d['matrix'][$sub['target_id']]['approved_count']++;
            } else if ($sub['status'] == 'pending') {
                $this->d['matrix'][$sub['target_id']]['pending_count']++;
            } else if ($sub['status'] == 'rejected') {
                $this->d['matrix'][$sub['target_id']]['rejected_count']++;
            }
            
            $this->d['matrix'][$sub['target_id']]['submissions'][] = $sub;
        }

        // Load View
        $this->load->view('student_tracker', $this->d);
    }

    /**
     * Safely decodes a JWT payload without needing an external library.
     * Note: This does NOT verify the cryptographic signature. 
     */
    private function decode_jwt($jwt)
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return false;
        }

        $payload = $parts[1];
        
        // Base64Url to Base64
        $remainder = strlen($payload) % 4;
        if ($remainder) {
            $padlen = 4 - $remainder;
            $payload .= str_repeat('=', $padlen);
        }
        $payload = strtr($payload, '-_', '+/');
        
        $decoded = base64_decode($payload);
        
        if ($decoded === false) {
            return false;
        }
        
        return json_decode($decoded, true);
    }

    /**
     * Dummy JWKS endpoint.
     * Agilix Buzz requires a "Tool key set URL" to be configured. Since we are not currently
     * sending signed messages *back* to the LMS (only receiving them), this can be empty.
     */
    public function jwks()
    {
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(['keys' => []]));
    }

    public function submit_target()
    {
        $id_siswa = $this->input->post('id_siswa');
        $id_kelas = $this->input->post('id_kelas');
        $target_id = $this->input->post('target_id');
        $title = $this->input->post('title');
        $file_link = $this->input->post('file_link');
        
        if(!$id_siswa || !$id_kelas || !$target_id || !$title || !$file_link) {
            echo json_encode(['status' => 'error', 'message' => 'Missing data or session expired']);
            return;
        }
        
        $data = [
            'target_id' => $target_id,
            'id_siswa' => $id_siswa,
            'id_kelas' => $id_kelas,
            'tasm' => $this->d['tasm'],
            'title' => $title,
            'file_link' => $file_link,
            'status' => 'pending',
            'submitted_at' => date('Y-m-d H:i:s'),
        ];
        
        $this->db->insert('core_submissions', $data);
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'Your CORE Program submission has been sent successfully! Please wait for your homeroom teacher to approve it.',
            'file_link' => $file_link
        ]);
    }
}
