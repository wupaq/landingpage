<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing/index');
    }

    public function page(string $page): string
    {
        $pages = [
            'rastreo',
            'integraciones',
            'empresa',
            'terminos',
            'privacidad',
            'cookies',
        ];

        if (! in_array($page, $pages, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('landing/' . $page);
    }
}
