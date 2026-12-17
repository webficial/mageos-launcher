<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Test\Fixture;

class DevDatabase extends RecordingDatabase
{
    /** @var array */
    public array $watermarks = [0, 0];
    public function fetchOne($sql)
    {
        return array_shift($this->watermarks) ?? 0;
    }
}
