<?php

namespace Arthur\Facade\Model\Service;

use Magento\Customer\Model\ResourceModel\Customer\CollectionFactory;

class CustomerStats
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
