<?php

namespace Arthur\Facade\Model\Facade;

use Arthur\Facade\Api\DashboardFacadeInterface;
use Arthur\Facade\Model\Service\OrderStats;
use Arthur\Facade\Model\Service\CustomerStats;
use Arthur\Facade\Model\Service\RevenueStats;

class DashboardFacade implements DashboardFacadeInterface
{
    private $orderStats;
    private $customerStats;
    private $revenueStats;

    public function __construct(
        OrderStats $orderStats,
        CustomerStats $customerStats,
        RevenueStats $revenueStats
    ) {
        $this->orderStats = $orderStats;
        $this->customerStats = $customerStats;
        $this->revenueStats = $revenueStats;
    }

    public function getData(): array
    {
        return [
            'orders'    => $this->orderStats->getTotal(),
            'customers' => $this->customerStats->getTotal(),
            'revenue'   => $this->revenueStats->getTotal()
        ];
    }
}
