<?php
class Learning extends CI_Controller
{
          function index()
          {
                    $this->load->view('learning/learning');
          }

          public function detail_course()
          {

                    $this->load->view('learning/detail_course');
          }

          public function detail_training()
          {
                    $this->load->view('learning/detail_training');
          }

          public function login_popup()
          {
                    $this->load->view('course/login_popup');
          }

          public function details_bundling($parameter)
          {
                    $data['courselatest'] = json_decode(file_get_contents($this->config->item('url_server') . 'api/course/latest'));
                    $data['bundlingdetail'] = json_decode(file_get_contents($this->config->item('url_server') . 'api/bundling/detail/' . $parameter));

                    $this->load->view('course/details_bundling', $data, $data);
          }

          public function quiz()
          {
                    $this->load->view('course/quiz');
          }

          public function curl_get_file_contents($URL)
          {
                    $c = curl_init();
                    curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($c, CURLOPT_URL, $URL);
                    $contents = curl_exec($c);
                    curl_close($c);

                    if ($contents) return $contents;
                    else return FALSE;
          }
}
