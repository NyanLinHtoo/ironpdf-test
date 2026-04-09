<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $content = [];
        $path = ROOTPATH . 'data/content.json';

        if (is_file($path)) {
            $json = file_get_contents($path);
            $decoded = json_decode($json, true);

            if (is_array($decoded)) {
                $content = $decoded;
            }
        }

        $data['content'] = $content;

        return view('home', $data);
    }
}