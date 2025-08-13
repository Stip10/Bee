<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function index()
    {
        $data["tbl_faq"] = $this->M_faq->SemuaData();
        $data["tbl_header"] = $this->M_header->SemuaData();
        $data["tbl_portfolio"] = $this->M_portofolio->SemuaData();

$data["tbl_faq"] = [];
if (!empty($faqData)) {
    foreach ($faqData as $row) {
        $data["tbl_faq"][] = [
            'pertanyaan' => isset($row['judul']) ? $row['judul'] : '',
            'jawaban'    => isset($row['deskripsi']) ? $row['deskripsi'] : ''
        ];
    }
} else {

    $data["tbl_faq"] = [
        [
            'pertanyaan' => 'Bolehkah saya bertanya sebuah pertanyaan ?',
            'jawaban'    => 'Tentu saja, silakan ajukan pertanyaan Anda.'
        ],
        [
            'pertanyaan' => 'Sebenarnya saya bingung ini pertanyaan apa bukan ?',
            'jawaban'    => 'Tidak masalah, kami akan membantu menjawabnya.'
        ],
        [
            'pertanyaan' => 'Mau nanya tapi nggak tau apa ?',
            'jawaban'    => 'Coba pikirkan dulu topiknya, nanti kami bantu.'
        ],
		[
            'pertanyaan' => 'Bolehkah saya bertanya sebuah pertanyaan ?',
            'jawaban'    => ' In non quam nascetur arcu nec risus congue ornare. Diam sit duis tempor, egestas auctor egestas etiam est nullam. Curabitur 
			justo, semper ut eu quam egestas. Non interdum in adipiscing leo rutrum. Elit, parturient eu facilisi mauris quisque porta. 
			Malesuada erat elementum vulputate sed. Est, risus cras cursus at feugiat ipsum nulla. At blandit viverra scelerisque velit 
			nunc.ghghghghghg'
        ],
		[
            'pertanyaan' => 'Sebenarnya saya bingung ini pertanyaan apa bukan ?',
            'jawaban'    => ' In non quam nascetur arcu nec risus congue ornare. Diam sit duis tempor, egestas auctor egestas etiam est nullam. Curabitur 
			justo, semper ut eu quam egestas. Non interdum in adipiscing leo rutrum. Elit, parturient eu facilisi mauris quisque porta. 
			Malesuada erat elementum vulputate sed. Est, risus cras cursus at feugiat ipsum nulla. At blandit viverra scelerisque velit 
			nunc.ghghghghghg'
        ],
    ];
}
        $data['artikel'] = [
            [
                'kategori' => 'Kampus Merdeka',
                'waktu' => '5 minutes read',
                'judul' => 'Magang Merdeka X PT. Baracipta Esa Engineering',
                'deskripsi' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi mengadakan program yang....',
                'gambar' => base_url('assets/img/artikel1.png')
            ],
            [
                'kategori' => 'Lorem ipsum dolor',
                'waktu' => '5 minutes read',
                'judul' => 'Lorem ipsum dolor sit amet, consectetur adipiscing',
                'deskripsi' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi mengadakan program yang....',
                'gambar' => base_url('assets/img/artikel2.png')
            ],
            [
                'kategori' => 'Lorem Ipsum',
                'waktu' => '5 minutes read',
                'judul' => 'Lorem ipsum dolor sit amet, consectetur adipiscing',
                'deskripsi' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi mengadakan program yang....',
                'gambar' => base_url('assets/img/artikel3.png')
            ],
        ];

        $this->load->view("home", $data);
    }

    public function kirim_proses()
    {
        $this->load->view("kirim_proses");
    }
}