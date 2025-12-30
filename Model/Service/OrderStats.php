<?php

namespace Arthur\Facade\Model\Service;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;

class OrderStats
{
    private $collectionFactory;

    public function __construct(CollectionFactory $collectionFactory)
    {
        $this->collectionFactory = $collectionFactory;
    }

    public function getTotal(): int
    {
        return (int)$this->collectionFactory->create()->getSize();
    }
}
