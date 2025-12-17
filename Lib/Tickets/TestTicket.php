<?php

namespace FacturaScripts\Plugins\TestNewTicket\Lib\Tickets;

use FacturaScripts\Dinamic\Model\Agente;
use FacturaScripts\Dinamic\Model\TicketPrinter;
use FacturaScripts\Dinamic\Model\User;
use FacturaScripts\Core\Template\ModelClass;
use FacturaScripts\Plugins\Tickets\Lib\Tickets\BaseTicket;
use FacturaScripts\Plugins\Tickets\Model\Ticket;

class TestTicket extends BaseTicket
{
    /**
     * Método estático para imprimir el ticket.
     * Aquí es donde implementarás la lógica de impresión.
     * Normalmente el código aquí siempre es el mismo
     *
     * @param ModelClass $model
     * @param TicketPrinter $printer
     * @param User $user
     * @param Agente|null $agent
     * @return bool
     */
    public static function print(ModelClass $model, TicketPrinter $printer, User $user, ?Agente $agent = null): bool
    {
        // Inicializa la impresora virtual
        static::init();

        // Creamos el ticket donde se guardará la salida
        $ticket = new Ticket();
        $ticket->idprinter = $printer->id;
        $ticket->nick = $user->nick;
        // cambia el título al nombre de tu ticket personalizado
        $ticket->title = self::$i18n->trans('mi-traducción-min') . ' ' . $model->codigo;
        if ($agent) {
            $ticket->codagente = $agent->codagente;
        }

        // generamos el header por defecto o personalizado
        static::setHeader($model, $printer, 'TICKET DE PRUEBA');
        // generamos el cuerpo del ticket por defecto o personalizado
        static::setBody($model, $printer);
        // generamos el footer por defecto o pesonalizado
        static::setFooter($model, $printer);
        
        // guardamos el ticket
        $ticket->body = static::getBody();
        $ticket->base64 = true;
        $ticket->appversion = 1;

        // devolvemos si se ha podido guardar correctamente
        // si se guarda, se añade automáticamente a la cola de impresión
        return $ticket->save();
    }

    /**
     * Opcional: Sobrescribe este método para personalizar el cuerpo del ticket.
     * Aquí puedes añadir o modificar las líneas de los artículos, totales, etc.
     *
     * @param ModelClass $model
     * @param TicketPrinter $printer
     */
    protected static function setBody(ModelClass $model, TicketPrinter $printer): void
    {
        // Ejemplo de cómo añadir una línea personalizada
        static::$escpos->text("--- ESTE ES UN TICKET DE PRUEBA ---\\n");

        // comprobar si es una factura
        if (in_array($model->modelClassName(), ['FacturaCliente', 'FacturaProveedor'])) {
            // imprimir detalles
            static::$escpos->text(self::$i18n->trans('factura') . ": " . $model->codigo . "\\n");
            static::$escpos->text(self::$i18n->trans('fecha') . ": " . $model->fecha . "\\n");
            static::$escpos->text(self::$i18n->trans('cliente') . ": " . $model->nombrecliente . "\\n");
        }

        // comprobar si es un pedido
        if (in_array($model->modelClassName(), ['PedidoCliente', 'PedidoProveedor'])) {
            // imprimir detalles
            static::$escpos->text(self::$i18n->trans('pedido') . ": " . $model->codigo . "\\n");
            static::$escpos->text(self::$i18n->trans('fecha') . ": " . $model->fecha . "\\n");
            static::$escpos->text(self::$i18n->trans('cliente') . ": " . $model->nombrecliente . "\\n");
        }

        // si te preocupa el ancho de la linea:
        
        // imprimir texto teniendo en cuenta el ancho total disponible en caracteres
        $anchoTotal = $printer->linelen;
        $textoIzquierda = "Precio";
        $textoDerecha = "12,34€";

        // Calcula el espacio de relleno para alinear el texto a la derecha
        // si es negativo entonces no cabe
        $relleno = $anchoTotal - strlen($textoIzquierda) - strlen($textoDerecha);

        // Imprime la línea rellenando el espacio entre los caracteres
        $printer->text($textoIzquierda . str_repeat('.', $relleno) . $textoDerecha . "\n");

        // Llama a la implementación de la clase padre para mantener la lógica original
        parent::setBody($model, $printer);
    }
}
