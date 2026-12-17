<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Test\Fixture;

class NavigationDouble
{
    public function getItems(): array
    {
        return [['id' => 'menu:Magento_Sales::sales_order', 'type' => 'menu', 'url' => 'fresh']];
    }
}
