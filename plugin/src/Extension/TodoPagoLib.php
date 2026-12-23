<?php
/**
 * @license     GNU General Public License version 2 or later.
 */

namespace AlejoSotelo\Plugin\System\TodoPagoLib\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

/**
 * Registra el namespace TodoPago de la librería instalada en libraries/todopago.
 */
final class TodoPagoLib extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onAfterInitialise' => 'registerLibrary'];
    }

    public function registerLibrary(): void
    {
        \JLoader::registerNamespace('TodoPago', JPATH_LIBRARIES . '/todopago/lib');
    }
}
