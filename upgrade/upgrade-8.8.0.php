<?php
/**
 * @author    Doofinder
 * @copyright Doofinder
 * @license   MIT
 *
 * @see       https://opensource.org/licenses/MIT
 */

use PrestaShop\Module\Doofinder\Configuration\DoofinderConfig;
use PrestaShop\Module\Doofinder\Core\SalesFromPlatform;

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Upgrades the Doofinder module to version 8.8.0.
 *
 * Asks Doofinder to take the sales of its stores from the module, which sends them since 8.7.0.
 * If it fails, the sales keep coming from the order confirmation page, so the upgrade goes on.
 *
 * @param Doofinder $module the Doofinder module instance being upgraded
 *
 * @return bool
 */
function upgrade_module_8_8_0($module)
{
    DoofinderConfig::debug('Initiating 8.8.0 upgrade');

    SalesFromPlatform::activateAll();

    DoofinderConfig::debug('8.8.0 upgrade finished');

    return true;
}
