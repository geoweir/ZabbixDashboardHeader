<?php

namespace Modules\ZabbixDashboardHeader\Actions;

use CControllerDashboardWidgetView,
    CControllerResponseData;

use Modules\ZabbixDashboardHeader\Widget;

class WidgetView extends CControllerDashboardWidgetView {
    protected function doAction(): void {
        $fields_values = $this->fields_values + [
            'title' => '',
            'subtitle' => '',
            'show_divider' => Widget::DIVIDER_SHOW,
            'alignment' => Widget::ALIGN_LEFT,
            'size' => Widget::SIZE_MEDIUM
        ];

        $fields_values['title'] = trim((string) $fields_values['title']);
        $fields_values['subtitle'] = trim((string) $fields_values['subtitle']);
        $fields_values['show_divider'] = (int) $fields_values['show_divider'];
        $fields_values['alignment'] = (int) $fields_values['alignment'];
        $fields_values['size'] = (int) $fields_values['size'];

        if (!in_array($fields_values['show_divider'], [Widget::DIVIDER_HIDE, Widget::DIVIDER_SHOW], true)) {
            $fields_values['show_divider'] = Widget::DIVIDER_SHOW;
        }

        if (!in_array($fields_values['alignment'], [Widget::ALIGN_LEFT, Widget::ALIGN_CENTER, Widget::ALIGN_RIGHT], true)) {
            $fields_values['alignment'] = Widget::ALIGN_LEFT;
        }

        if (!in_array($fields_values['size'], [Widget::SIZE_SMALL, Widget::SIZE_MEDIUM, Widget::SIZE_LARGE], true)) {
            $fields_values['size'] = Widget::SIZE_MEDIUM;
        }

        $this->setResponse(new CControllerResponseData([
            'name' => $this->getInput('name', $this->widget->getName()),
            'fields_values' => $fields_values,
            'user' => [
                'debug_mode' => $this->getDebugMode()
            ]
        ]));
    }
}
