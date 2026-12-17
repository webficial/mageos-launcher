<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Test\Fixture;

class AdminUrl
{
    public function getUrl($route, $params = [])
    {
        return $route . '/' . http_build_query($params);
    }
}
