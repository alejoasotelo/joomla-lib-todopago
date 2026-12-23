<?php
/**
 * @copyright   Copyright (C) 2017 alejosotelo.com.ar.
 * @license     GNU General Public License version 2 or later.
 */

namespace Alejosotelo\Plugin\System\TodoPagoLib\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

/**
 * Registra la librería TodoPago para que esté disponible en cualquier extensión.
 */
final class TodoPagoLib extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onAfterInitialise' => 'onAfterInitialise'];
    }

    public function onAfterInitialise(): void
    {
        $path = JPATH_LIBRARIES . '/todopago/lib';

        // Si la librería no está instalada no se hace nada, para no romper el sitio.
        if (is_dir($path)) {
            \JLoader::registerNamespace('TodoPago', $path);
        }
    }
}
