<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class AboutController extends Controller
{
    /**
     * Страница "О гильдии"
     */
    public function index(): void
    {
        View::render('about/index', [
            'title' => 'О гильдии',
        ]);
    }
}
