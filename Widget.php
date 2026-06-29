<?php

namespace Modules\ZabbixDashboardHeader;

use Zabbix\Core\CWidget;

class Widget extends CWidget {
    public const ALIGN_LEFT = 0;
    public const ALIGN_CENTER = 1;
    public const ALIGN_RIGHT = 2;

    public const SIZE_SMALL = 0;
    public const SIZE_MEDIUM = 1;
    public const SIZE_LARGE = 2;

    public const DIVIDER_HIDE = 0;
    public const DIVIDER_SHOW = 1;
}
