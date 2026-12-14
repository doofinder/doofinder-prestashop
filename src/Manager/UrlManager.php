<?php
/**
 * @author    Doofinder
 * @copyright Doofinder
 * @license   MIT
 *
 * @see       https://opensource.org/licenses/MIT
 */

namespace PrestaShop\Module\Doofinder\Manager;

use PrestaShop\Module\Doofinder\Core\DoofinderConstants;

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Class UrlManager
 *
 * Provides methods for managing URLs related to the Doofinder module,
 * including shop URLs, feed URLs, and callback URLs.
 */
class UrlManager
{
    /**
     * Get store URL
     *
     * @param int $shop_id
     *
     * @return string
     */
    public static function getShopURL($shop_id)
    {
        $shop = new \Shop($shop_id);
        $force_ssl = (\Configuration::get('PS_SSL_ENABLED')
            && \Configuration::get('PS_SSL_ENABLED_EVERYWHERE'));
        $url = ($force_ssl) ? 'https://' . $shop->domain_ssl : 'http://' . $shop->domain;

        return $url . self::_getShopBaseURI($shop);
    }

    /**
     * Build feed urls
     *
     * @param int $shopId
     * @param string $language
     * @param string|null $currency
     *
     * @return string
     */
    public static function getFeedUrl($shopId, $language, $currency = null)
    {
        $shop = new \Shop($shopId);
        \Context::getContext()->shop = $shop;

        $params = [
            'language' => \Tools::strtoupper($language),
            'dfsec_hash' => \Configuration::get('DF_API_KEY'),
        ];

        if ($currency) {
            $params['currency'] = \Tools::strtoupper($currency);
        }

        $link = \Context::getContext()->link->getModuleLink(DoofinderConstants::NAME, 'feed', $params);

        /*
         * Cleans redundant parameters in URLs for PrestaShop 1.5.3
         *
         * In PrestaShop 1.5.3, 'module' and 'controller' parameters are maintained in URLs even when friendly URLs are
         * enabled, which causes navigation errors.
         * This function removes these parameters when they are not necessary, specifically when the 'fc=module'
         */
        if (\Configuration::get('PS_REWRITING_SETTINGS')) {
            $link = preg_replace('/[&?](module|controller)=[^&]+/', '', $link);
        }

        return $link;
    }

    /**
     * Get Process Callback URL
     *
     * @return string
     */
    public static function getProcessCallbackUrl($shopId)
    {
        $shop = new \Shop($shopId);
        \Context::getContext()->shop = $shop;

        return \Context::getContext()->link->getModuleLink(DoofinderConstants::NAME, 'callback', []);
    }

    /**
     * Get install endpoint URL
     *
     * @param string $region
     *
     * @return string
     */
    public static function getInstallUrl($region)
    {
        return self::getRegionalUrl(DoofinderConstants::DOOPLUGINS_REGION_URL, $region, '/install');
    }

    /**
     * Get update feed endpoint URL
     *
     * @param string $region
     *
     * @return string
     */
    public static function getUpdateFeedUrl($region)
    {
        return self::getRegionalUrl(DoofinderConstants::DOOPLUGINS_REGION_URL, $region, '/prestashop/feed-url-update');
    }

    /**
     * Get the universal "create a single Search Engine" endpoint URL
     *
     * @param string $region
     *
     * @return string
     */
    public static function getCreateSearchEngineUrl($region)
    {
        return self::getRegionalUrl(DoofinderConstants::DOOPLUGINS_REGION_URL, $region, '/install/search-engine');
    }

    /**
     * Get update store options endpoint URL
     *
     * @param string $region
     *
     * @return string
     */
    public static function getUpdateStoreOptionsUrl($region)
    {
        return self::getRegionalUrl(DoofinderConstants::DOOPLUGINS_REGION_URL, $region, '/stores/options');
    }

    /**
     * Get the endpoint URL the sales of a search engine are sent to
     *
     * @param string $region
     * @param string $hashid
     *
     * @return string
     */
    public static function getSalesUrl($region, $hashid)
    {
        return self::getRegionalUrl(DoofinderConstants::DOOPLUGINS_REGION_URL, $region, '/prestashop/' . $hashid . '/sales');
    }

    /**
     * Get the endpoint URL that turns on the sales from the module of a Doofinder store
     *
     * @param string $region
     * @param string $installationId
     *
     * @return string
     */
    public static function getSalesActivationUrl($region, $installationId)
    {
        return self::getRegionalUrl(DoofinderConstants::DOOPLUGINS_REGION_URL, $region, '/prestashop/' . $installationId . '/sales/activate');
    }

    /**
     * Gets an URL with its region filled in. You can also append a path (optional).
     * If the region is provided as '' it will return a regionless URL.
     *
     * @return string
     */
    public static function getRegionalUrl($url, $region, $pathToAppend = '')
    {
        if (empty($region)) {
            return sprintf($url, '') . $pathToAppend;
        }

        return sprintf($url, $region . '-') . $pathToAppend;
    }

    /**
     * Get shop base URI
     *
     * @param \Shop $shop
     *
     * @return string
     */
    private static function _getShopBaseURI($shop)
    {
        return $shop->physical_uri . $shop->virtual_uri;
    }
}
