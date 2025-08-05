<?php
class HoTroController extends Controller {
    public function chinhsach_doitra() {
        $this->view('pages/chinhsach-doitra');
    }

    public function baomat() {
        $this->view('pages/baomat');
    }

    public function thanhtoan() {
        $this->view('pages/thanhtoan');
    }

    public function faq() {
        $this->view('pages/faq');
    }
}
