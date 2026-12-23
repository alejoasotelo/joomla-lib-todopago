<?php
/**
 * @license     GNU General Public License version 2 or later.
 */

\defined('_JEXEC') or die;

use AlejoSotelo\Plugin\System\TodoPagoLib\Extension\TodoPagoLib;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                // El dispatcher como primer argumento es obligatorio en Joomla 4 y 5.0-5.2, y se acepta en 5.x y 6.
                $dispatcher = $container->get(DispatcherInterface::class);
                $plugin     = new TodoPagoLib($dispatcher, (array) PluginHelper::getPlugin('system', 'todopagolib'));
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
