<?php

/**
 * Dashboard Header widget form view.
 *
 * @var CView $this
 * @var array $data
 */

(new CWidgetFormView($data))
    ->addField(
        new CWidgetFieldTextBoxView($data['fields']['title'])
    )
    ->addField(
        new CWidgetFieldTextBoxView($data['fields']['subtitle'])
    )
    ->addField(
        new CWidgetFieldSelectView($data['fields']['show_divider'])
    )
    ->addField(
        new CWidgetFieldSelectView($data['fields']['alignment'])
    )
    ->addField(
        new CWidgetFieldSelectView($data['fields']['size'])
    )
    ->show();
