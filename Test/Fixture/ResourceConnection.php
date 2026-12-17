<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Test\Fixture;

class ResourceConnection
{
    public function __construct(public RecordingDatabase $db)
    {
    }

    public function getConnection(string $name = 'default'): RecordingDatabase
    {
        return $this->db;
    }

    public function getTableName(string $name, string $connectionName = 'default'): string
    {
        return 'prefix_' . $name;
    }
}
