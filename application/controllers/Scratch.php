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

        $cache_file = APPPATH . 'cache/student_completable_cache.json';
        if (file_exists($cache_file) && (time() - filemtime($cache_file) < 86400)) {
            echo file_get_contents($cache_file);
            return;
        }

        $get_tasm = $this->db->query("SELECT tahun FROM tahun WHERE aktif = 'Y'")->row_array();
        $tasm = $get_tasm['tahun'];
        $tahun = substr($tasm, 0, 4);

        // Get all valid name_mapel configurations for current year
        $valid_names = [];
        $mappings = $this->db->query("SELECT b.nama nmmapel, c.nama nmkelas 
                                      FROM t_guru_mapel a
                                      INNER JOIN m_mapel b ON a.id_mapel = b.id 
                                      INNER JOIN m_kelas c ON a.id_kelas = c.id 
                                      WHERE a.tasm = '$tasm'")->result_array();

        if (empty($mappings)) {
            echo json_encode(['status' => 'error', 'message' => 'No active mapping found for current year']);
            return;
        }

        foreach ($mappings as $map) {
            $valid_names[] = trim($map['nmmapel']." - ".$map['nmkelas']." - ".$tahun);
        }
        
        $token = get_buzz_token();
        if (!$token) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to get Buzz token']);
            return;
        }

        $dateNow = gmdate('Y-m-d\TH:i:s.000\Z');
        
        // 1. Get Course List
        // You can switch to mutiaraharapan.sch.id/bridge.php if CORS/Proxy is needed
        $coursesUrl = "http://103.247.217.153:8000/listcourses?_token={$token}&limit=500&query=%2Fstartdate%3C%27{$dateNow}%27and%2Fenddate%3E%27{$dateNow}%27&select=enrollmentmetrics&domainid=171953604";
        
        $ch = curl_init($coursesUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $coursesResponse = curl_exec($ch);
        curl_close($ch);
        
        // Parse XML directly
        $xmlCourses = @simplexml_load_string($coursesResponse);
        
        if (!$xmlCourses || !isset($xmlCourses->courses->course)) {
             echo json_encode(['status' => 'error', 'message' => 'Failed to parse course list']);
             return;
        }

        $siswa_query = $this->db->query("SELECT nama FROM m_siswa WHERE stat_data = 'A'")->result_array();
        $active_students = [];
        foreach ($siswa_query as $s) {
            $active_students[] = strtolower(trim($s['nama']));
        }

        $result = [];

        // 2. Loop each course and get entity gradebook
        foreach ($xmlCourses->courses->course as $course) {
            $courseId = isset($course['id']) ? (string)$course['id'] : '';
            $courseTitle = isset($course['title']) ? (string)$course['title'] : '';
            
            if (!$courseId) continue;
            if (!in_array(trim($courseTitle), $valid_names)) continue;

            $gradebookUrl = "http://103.247.217.153:8000/getentitygradebook2?_token={$token}&itemid=**&daysactivepastend=14&entityid={$courseId}";

            $ch = curl_init($gradebookUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $gradebookResponse = curl_exec($ch);
            curl_close($ch);

            $xmlGradebook = @simplexml_load_string($gradebookResponse);
            
            $enrollments = [];
            if ($xmlGradebook && isset($xmlGradebook->enrollments->enrollment)) {
                $enrollments = $xmlGradebook->enrollments->enrollment;
            }

            $studentsInfo = [];
            foreach ($enrollments as $enrollment) {
                // Parse user details
                $firstname = isset($enrollment->user['firstname']) ? (string)$enrollment->user['firstname'] : '';
                $lastname = isset($enrollment->user['lastname']) ? (string)$enrollment->user['lastname'] : '';
                
                $buzz_fullname = strtolower(trim($firstname . ' ' . $lastname));
                
                $is_valid_student = false;
                foreach ($active_students as $as) {
                    if ($as === $buzz_fullname || 
                        ($buzz_fullname !== '' && strpos($as, $buzz_fullname) !== false) ||
                        ($as !== '' && strpos($buzz_fullname, $as) !== false)) {
                        $is_valid_student = true;
                        break;
                    }
                }

                if (!$is_valid_student) {
                    continue;
                }

                // Parse grades details
                $completable = isset($enrollment->grades['completable']) ? (float)$enrollment->grades['completable'] : 0;
                if ($completable > 50) {
                    $completable = 50;
                }

                $completed = isset($enrollment->grades['completed']) ? (float)$enrollment->grades['completed'] : 0;
                if ($completed > 50) {
                    $completed = 50;
                }

                $complete = isset($enrollment->grades['complete']) ? (float)$enrollment->grades['complete'] : 0;
                
                $studentsInfo[] = [
                    'firstname' => trim($firstname),
                    'lastname'  => trim($lastname),
                    'completable' => $completable,
                    'completed' => $completed,
                    'complete'  => $complete
                ];
            }

            $result[] = [
                'courseId' => $courseId,
                'courseTitle' => $courseTitle,
                'students' => $studentsInfo
            ];
        }

        $json_output = json_encode([
            'status' => 'success',
            'data'   => $result
        ]);
        
        @file_put_contents($cache_file, $json_output);
        
        echo $json_output;
    }
}
