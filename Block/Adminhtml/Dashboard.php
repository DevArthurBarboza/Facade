<?php

namespace Arthur\Facade\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Arthur\Facade\Api\DashboardFacadeInterface;

class Dashboard extends Template
{
    private $facade;

    public function __construct(
        Template\Context $context,
        DashboardFacadeInterface $facade,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->facade = $facade;
    }

    public function getData(): array
    {
        return $this->facade->getData();
    }
}
