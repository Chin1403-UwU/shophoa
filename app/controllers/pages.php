<?php

class Pages extends Controller
{
    public function gioithieu()
    {
        $data['title'] = "Giới Thiệu";
        $this->view('pages/gioithieu', $data);
    }
}
