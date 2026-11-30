<?php

declare(strict_types=1);

require_once dirname(__DIR__, 5) . '/wa-config/SystemConfig.class.php';
waSystem::getInstance(null, new SystemConfig());
