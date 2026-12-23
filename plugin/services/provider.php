<?php
/**
 * @copyright   Copyright (C) 2017 alejosotelo.com.ar.
 * @license     GNU General Public License version 2 or later.
 */

defined('_JEXEC') or die;

use Alejosotelo\Plugin\System\TodoPagoLib\Extension\TodoPagoLib;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container)
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $config = (array) PluginHelper::getPlugin('system', 'todopagolib');

                // Joomla 4 y 5 exigen el dispatcher en el constructor; desde Joomla 6 está deprecado.
                if (version_compare(JVERSION, '6.0', '>=')) {
                    return new TodoPagoLib($config);
                }

                return new TodoPagoLib($container->get(DispatcherInterface::class), $config);
            }
        );
    }
};
