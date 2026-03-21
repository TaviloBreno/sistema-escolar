<?php

namespace App\Controllers;

class SettingsController extends BaseController
{
    private const VIEWS_DIRECTORY = 'Settings/';

    public function index(): string
    {
        return view(self::VIEWS_DIRECTORY . 'index', [
            'title' => 'Configuracoes do Sistema',
        ]);
    }
}
