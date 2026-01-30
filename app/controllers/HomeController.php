<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        // Редирект на новости - главная страница теперь там
        header('Location: /news');
        exit;
    }
}
