<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Test\Fixture;

class EavConfig
{
    public function getAttribute($entity, $code)
    {
        return new class {
            public function getId()
            {
                return 41;
            }
            public function getBackendType()
            {
                return 'varchar';
            }
        };
    }
}
