<?php
namespace Joomla\Plugin\GridboxIntegrations\CustomShip\Extension;

use Balbooa\Component\Gridbox\Site\Deliveries\Contracts\AbstractDelivery;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

defined('_JEXEC') or die;

class CustomShipDelivery extends AbstractDelivery
{
    public function getModalBodyHtml(): string
    {
        return <<<HTML
            <div class="ba-carrier-form-wrapper">
                <div class="ba-carrier-form-field">
                    <label for="customship-address">Enter Your Address</label>
                    <input type="text" id="customship-address" maxlength="255" required>
                </div>
                <div class="ba-carrier-form-field">
                    <button type="button" id="apply-customship-address" class="ba-btn ba-btn-primary ba-btn-w-max">Apply</button>
                </div>
            </div>
        HTML;
    }

    public function appendAssets(): void
    {
        Factory::getApplication()->getDocument()
            ->addScript(Uri::root() . 'plugins/gridbox-integrations/customship/assets/customship-delivery.js');
    }
}
