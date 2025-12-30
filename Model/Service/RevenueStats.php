<?php

namespace Arthur\Facade\Model\Service;

use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;

class RevenueStats
{
    private $collectionFactory;

    public function __construct(CollectionFactory $collectionFactory)
    {
        $this->collectionFactory = $collectionFactory;
    }

    public function getTotal(): float
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToSelect('grand_total');

        $total = 0;
        foreach ($collection as $order) {
            $total += (float)$order->getGrandTotal();
        }

        return $total;
    }
}
