<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Test\Fixture;

class DevConfig extends ScopeConfig
{
    public function isSetFlag($p)
    {
        return (bool) ($this->values[$p] ?? false);
    }
}
