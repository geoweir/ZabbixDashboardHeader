<?php

namespace Modules\ZabbixDashboardHeader\Includes;

use Modules\ZabbixDashboardHeader\Widget;

use Zabbix\Widgets\{
    CWidgetField,
    CWidgetForm
};

use Zabbix\Widgets\Fields\{
    CWidgetFieldSelect,
    CWidgetFieldTextBox
};

class WidgetForm extends CWidgetForm {
    public function addFields(): self {
        return $this
            ->addField(
                (new CWidgetFieldTextBox('title', _('Title')))
                    ->setFlags(CWidgetField::FLAG_NOT_EMPTY | CWidgetField::FLAG_LABEL_ASTERISK)
            )
            ->addField(
                new CWidgetFieldTextBox('subtitle', _('Subtitle'))
            )
            ->addField(
                (new CWidgetFieldSelect('show_divider', _('Divider'), [
                    Widget::DIVIDER_SHOW => _('Show'),
                    Widget::DIVIDER_HIDE => _('Hide')
                ]))->setDefault(Widget::DIVIDER_SHOW)
            )
            ->addField(
                (new CWidgetFieldSelect('alignment', _('Alignment'), [
                    Widget::ALIGN_LEFT => _('Left'),
                    Widget::ALIGN_CENTER => _('Center'),
                    Widget::ALIGN_RIGHT => _('Right')
                ]))->setDefault(Widget::ALIGN_LEFT)
            )
            ->addField(
                (new CWidgetFieldSelect('size', _('Size'), [
                    Widget::SIZE_SMALL => _('Small'),
                    Widget::SIZE_MEDIUM => _('Medium'),
                    Widget::SIZE_LARGE => _('Large')
                ]))->setDefault(Widget::SIZE_MEDIUM)
            );
    }
}
