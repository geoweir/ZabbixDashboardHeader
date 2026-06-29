<?php

/**
 * Dashboard Header widget view.
 *
 * @var CView $this
 * @var array $data
 */

use Modules\ZabbixDashboardHeader\Widget;

$alignment_classes = [
    Widget::ALIGN_LEFT => 'is-left',
    Widget::ALIGN_CENTER => 'is-center',
    Widget::ALIGN_RIGHT => 'is-right'
];

$size_classes = [
    Widget::SIZE_SMALL => 'is-small',
    Widget::SIZE_MEDIUM => 'is-medium',
    Widget::SIZE_LARGE => 'is-large'
];

$widget = (new CDiv())
    ->addClass('dashboard-header')
    ->addClass($alignment_classes[$data['fields_values']['alignment']])
    ->addClass($size_classes[$data['fields_values']['size']])
    ->addItem(
        (new CDiv($data['fields_values']['title']))
            ->addClass('header-title')
    );

if ($data['fields_values']['subtitle'] !== '') {
    $widget->addItem(
        (new CDiv($data['fields_values']['subtitle']))
            ->addClass('header-subtitle')
    );
}

if ($data['fields_values']['show_divider'] === Widget::DIVIDER_SHOW) {
    $widget->addItem(
        (new CDiv())
            ->addClass('header-divider')
    );
}

(new CWidgetView($data))
    ->addItem($widget)
    ->show();
