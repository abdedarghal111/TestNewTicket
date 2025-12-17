<?php

namespace FacturaScripts\Plugins\TestNewTicket;

use FacturaScripts\Core\Template\InitClass;
use FacturaScripts\Plugins\TestNewTicket\Lib\Tickets\TestTicket;
use FacturaScripts\Dinamic\Controller\SendTicket;

class Init extends InitClass
{
    public function init(): void
    {
        // Registra el nuevo tipo de ticket para Facturas de Cliente y Factura proveedor
        SendTicket::addFormat(
            TestTicket::class,
            'FacturaCliente',
            'Ticket de Prueba'
        );
        SendTicket::addFormat(
            TestTicket::class,
            'FacturaProveedor',
            'Ticket de Prueba'
        );
        
        // Registra el nuevo tipo de ticket para Pedidos de Cliente y Pedido proveedor
        SendTicket::addFormat(
            TestTicket::class,
            'PedidoCliente',
            'Ticket de Prueba'
        );
        SendTicket::addFormat(
            TestTicket::class,
            'PedidoProveedor',
            'Ticket de Prueba'
        );
    }

    
    public function uninstall(): void
    {
        // Limpieza de datos o configuraciones al desinstalar el plugin
    }

    public function update(): void
    {
        // Ajustes al instalar o actualizar el plugin
    }
}