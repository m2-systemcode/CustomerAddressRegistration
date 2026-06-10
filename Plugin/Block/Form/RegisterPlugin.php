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

namespace SystemCode\CustomerAddressRegistration\Plugin\Block\Form;

use Magento\Customer\Block\Form\Register;
use SystemCode\CustomerAddressRegistration\Api\ConfigInterface;

class RegisterPlugin
{
    /**
     * Initialize dependencies.
     *
     * @param ConfigInterface $config
     */
    public function __construct(
        private readonly ConfigInterface $config
    ) {
    }

    /**
     * Execute before to html.
     *
     * @param Register $subject
     * @return void
     */
    public function beforeToHtml(Register $subject): void
    {
        if ($this->config->isEnabled()) {
            $subject->setShowAddressFields(true);
        }
    }
}
