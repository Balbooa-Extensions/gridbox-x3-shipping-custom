<?php
namespace Joomla\Plugin\GridboxIntegrations\CustomShip\Extension;

use Balbooa\Component\Gridbox\Administrator\Helper\Integrations\Contracts\MultiFieldIntegration;

defined('_JEXEC') or die;

class CustomShipIntegration extends MultiFieldIntegration
{
    protected array $privateSettings = ['secret_key'];

    protected function getSettingsFields(): array
    {
        return [
            "site_key" => 'Site Key',
            "secret_key" => 'Secret Key'
        ];
    }
}
