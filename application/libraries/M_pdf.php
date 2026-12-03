<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

/**
 * Pengganti class lama MPDF57 (fatal di PHP 8) memakai mpdf/mpdf 8.x.
 * Urutan argumen constructor sama dengan yang lama, supaya `new mPDF(...)` di controller tetap jalan.
 */
class mPDF extends \Mpdf\Mpdf
{
    public function __construct($mode = '', $format = 'A4', $fontSize = 0, $font = '', $mgl = 15, $mgr = 15, $mgt = 16, $mgb = 16, $mgh = 9, $mgf = 9, $orientation = 'P')
    {
        $tempDir = APPPATH . 'cache/mpdf';
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        parent::__construct(array(
            'mode' => $mode,
            'format' => $format,
            'default_font_size' => (float) $fontSize,
            'default_font' => $font,
            'margin_left' => (float) $mgl,
            'margin_right' => (float) $mgr,
            'margin_top' => (float) $mgt,
            'margin_bottom' => (float) $mgb,
            'margin_header' => (float) $mgh,
            'margin_footer' => (float) $mgf,
            'orientation' => $orientation,
            'tempDir' => $tempDir,
        ));
    }

    // mpdf memunculkan Warning untuk HTML yang tag-nya tidak seimbang (ada di view lama).
    // Warning yang tercetak membuat PDF gagal dikirim, jadi disembunyikan selama parsing saja.
    public function WriteHTML($html, $mode = \Mpdf\HTMLParserMode::DEFAULT_MODE, $init = true, $close = true)
    {
        $level = error_reporting();
        error_reporting($level & ~E_WARNING);
        try {
            parent::WriteHTML($html, $mode, $init, $close);
        } finally {
            error_reporting($level);
        }
    }
}

class M_pdf
{
    // Versi lama mengirim satu string gabungan sebagai $mode, sehingga hasilnya memakai
    // setelan default (A4 portrait). Perilaku itu dipertahankan dengan default constructor.
    function load()
    {
        return new mPDF();
    }

    function load_a4()
    {
        return new mPDF();
    }

    function load_c()
    {
        return new mPDF();
    }
}
