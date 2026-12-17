<?php
declare(strict_types=1);

namespace Webficial\MageosLauncher\Model\OpenSearch;

class ProductIndexer extends Indexer
{
    /**
     * Initialize scheduled product updates.
     *
     * @param IndexManager $manager
     */
    public function __construct(IndexManager $manager)
    {
        parent::__construct($manager, 'product-name');
    }
}
