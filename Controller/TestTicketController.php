<?php

namespace FacturaScripts\Plugins\TestNewTicket\Controller;

use FacturaScripts\Core\Template\Controller;

class TestTicketController extends Controller
{
    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'Test new ticket';
        $data['title'] = 'View';
        $data['icon'] = 'fa-solid fa-page';
        return $data;
    }

    public function run(): void
    {
        parent::run();

        echo "si";
    }
}