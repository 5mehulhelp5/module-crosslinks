<?php
declare(strict_types=1);

namespace Panth\Crosslinks\Cron;

use Magento\Framework\Module\Manager as ModuleManager;
use Panth\Crosslinks\Service\InstallReporter;

class SendHeartbeat
{
    public function __construct(
        private readonly InstallReporter $reporter,
        private readonly ModuleManager $moduleManager
    ) {
    }

    public function execute(): void
    {
        if ($this->moduleManager->isEnabled('Panth_Core')) {
            return;
        }
        $this->reporter->reportHeartbeat();
    }
}
