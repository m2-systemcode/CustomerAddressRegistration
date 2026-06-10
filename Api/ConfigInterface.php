<?php
/**
 * NOTICE OF LICENSE
 *
 * @category  SystemCode
 * @package   Systemcode_CustomerAddressRegistration
 * @author    Eduardo Diogo Dias <contato@systemcode.com.br>
 * @copyright System Code LTDA - ME
 * @license   http://opensource.org/licenses/osl-3.0.php
 */
declare(strict_types=1);

namespace SystemCode\CustomerAddressRegistration\Api;

interface ConfigInterface
{
    public const string XML_PATH_ENABLED = 'customeraddressregistration/general/enabled';

    /**
     * Check whether enabled.
     *
     * @return bool
     */
    public function isEnabled(): bool;
}
