<?php

namespace App\Controllers;

use App\Core\Controller;

class GiftController extends Controller
{
    public function vlad(): void
    {
        // чтобы не индексировалось (на всякий)
        header('X-Robots-Tag: noindex, nofollow', true);

        // отдельный шаблон без общего layout
        require BASE_PATH . '/app/views/gift/vlad.php';
    }
}
