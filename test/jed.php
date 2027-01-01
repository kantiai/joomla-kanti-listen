<?php

/**
 * Runs Joomla's JED Checker on a package: php jed.php JOOMLA_FOLDER PACKAGE.zip
 *
 * @license GNU General Public License version 2 or later
 */

define('_JEXEC', 1);
define('JPATH_BASE', $argv[1] . '/administrator');
require JPATH_BASE . '/includes/defines.php';
require JPATH_BASE . '/includes/framework.php';

use Joomla\CMS\Factory;
use Joomla\Component\Jedchecker\Administrator\Api\CheckerApi;

$box = Factory::getContainer();
$box->alias('session', 'session.cli')->alias('JSession', 'session.cli')->alias(\Joomla\CMS\Session\Session::class, 'session.cli')
    ->alias(\Joomla\Session\Session::class, 'session.cli')->alias(\Joomla\Session\SessionInterface::class, 'session.cli');
Factory::$application = $box->get(\Joomla\Console\Application::class);
Factory::$application->createExtensionNamespaceMap();
Factory::getLanguage()->load('com_jedchecker', JPATH_ADMINISTRATOR . '/components/com_jedchecker') || Factory::getLanguage()->load('com_jedchecker', JPATH_ADMINISTRATOR);
$all = CheckerApi::check($argv[2]);

if (!$all['success']) {
    exit('JED Checker stopped: ' . $all['error'] . "\n");
}

$bad = 0;

foreach ($all['rules'] as $rule) {
    echo $rule['id'], ' ', json_encode($rule['data']['count']), $rule['error'], "\n";
    $bad += ($rule['error'] !== '' ? 1 : 0) + ($rule['data']['count']['error'] ?? 0)
        + ($rule['data']['count']['warning'] ?? 0) + ($rule['data']['count']['compatibility'] ?? 0);

    foreach ($rule['data']['issues'] as $issue) {
        echo '   ', strip_tags(json_encode($issue, JSON_UNESCAPED_SLASHES)), "\n";
    }
}

echo count($all['rules']), " rules, $bad errors and warnings\n";
exit($bad || !$all['rules'] ? 1 : 0);
