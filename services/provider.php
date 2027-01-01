<?php

/**
 * @package     Kantilisten
 * @copyright   (C) 2026 Kanti AI <https://kantiai.com>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// phpcs:disable PSR1.Files.SideEffects
defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use KantiAI\Plugin\Content\Kantilisten\Extension\Kantilisten;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(PluginInterface::class, function (Container $container) {
            $plugin = new Kantilisten((array) PluginHelper::getPlugin('content', 'kantilisten'));
            $plugin->setDispatcher($container->get(DispatcherInterface::class));
            $plugin->setApplication(Factory::getApplication());

            return $plugin;
        });
    }
};
