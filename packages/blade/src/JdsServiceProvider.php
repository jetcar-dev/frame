<?php

namespace Jetcar\Jds;

use Illuminate\Support\ServiceProvider;
use Jetcar\Jds\Components\Accordion\Accordion;
use Jetcar\Jds\Components\Accordion\AccordionItem;
use Jetcar\Jds\Components\Alert\Alert;
use Jetcar\Jds\Components\Avatar\Avatar;
use Jetcar\Jds\Components\Avatar\AvatarFallback;
use Jetcar\Jds\Components\Badge\Badge;
use Jetcar\Jds\Components\Breadcrumbs\Breadcrumbs;
use Jetcar\Jds\Components\Button\Button;
use Jetcar\Jds\Components\ButtonGroup\ButtonGroup;
use Jetcar\Jds\Components\Calendar\Calendar;
use Jetcar\Jds\Components\RangeCalendar\RangeCalendar;
use Jetcar\Jds\Components\Card\Card;
use Jetcar\Jds\Components\Checkbox\Checkbox;
use Jetcar\Jds\Components\CheckboxGroup\CheckboxGroup;
use Jetcar\Jds\Components\Chip\Chip;
use Jetcar\Jds\Components\CloseButton\CloseButton;
use Jetcar\Jds\Components\DateField\DateField;
use Jetcar\Jds\Components\DatePicker\DatePicker;
use Jetcar\Jds\Components\DateRangePicker\DateRangePicker;
use Jetcar\Jds\Components\Description\Description;
use Jetcar\Jds\Components\Disclosure\Disclosure;
use Jetcar\Jds\Components\Disclosure\DisclosureGroup;
use Jetcar\Jds\Components\Pagination\Pagination;
use Jetcar\Jds\Components\Tabs\Tabs;
use Jetcar\Jds\Components\Overlay\Drawer;
use Jetcar\Jds\Components\Overlay\Modal;
use Jetcar\Jds\Components\Overlay\AlertDialog;
use Jetcar\Jds\Components\Overlay\Sheet;
use Jetcar\Jds\Components\FieldError\FieldError;
use Jetcar\Jds\Components\Input\Input;
use Jetcar\Jds\Components\InputGroup\InputGroup;
use Jetcar\Jds\Components\Kbd\Kbd;
use Jetcar\Jds\Components\Kbd\KbdAbbr;
use Jetcar\Jds\Components\Label\Label;
use Jetcar\Jds\Components\Link\Link;
use Jetcar\Jds\Components\Meter\Meter;
use Jetcar\Jds\Components\NumberField\NumberField;
use Jetcar\Jds\Components\ProgressBar\ProgressBar;
use Jetcar\Jds\Components\ProgressCircle\ProgressCircle;
use Jetcar\Jds\Components\RadioGroup\Radio;
use Jetcar\Jds\Components\RadioGroup\RadioGroup;
use Jetcar\Jds\Components\Separator\Separator;
use Jetcar\Jds\Components\Select\ListBoxItem;
use Jetcar\Jds\Components\ListBox\ListBox;
use Jetcar\Jds\Components\Select\Select;
use Jetcar\Jds\Components\Autocomplete\Autocomplete;
use Jetcar\Jds\Components\ComboBox\ComboBox;
use Jetcar\Jds\Components\Skeleton\Skeleton;
use Jetcar\Jds\Components\Slider\Slider;
use Jetcar\Jds\Components\Spinner\Spinner;
use Jetcar\Jds\Components\Surface\Surface;
use Jetcar\Jds\Components\Switch\SwitchField;
use Jetcar\Jds\Components\TextArea\TextArea;
use Jetcar\Jds\Components\TextField\TextField;
use Jetcar\Jds\Components\TimeField\TimeField;
use Jetcar\Jds\Components\ToggleButton\ToggleButton;
use Jetcar\Jds\Components\ToggleButtonGroup\ToggleButtonGroup;
use Jetcar\Jds\Components\Toolbar\Toolbar;
use Jetcar\Jds\Components\TagGroup\TagGroup;

final class JdsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'jds');
        $compiler = $this->app->make('blade.compiler');
        $compiler->components([
            Alert::class => 'jds::alert',
            'jds::components.alert.indicator' => 'jds::alert.indicator',
            'jds::components.alert.content' => 'jds::alert.content',
            'jds::components.alert.title' => 'jds::alert.title',
            'jds::components.alert.description' => 'jds::alert.description',
            Avatar::class => 'jds::avatar',
            AvatarFallback::class => 'jds::avatar.fallback',
            'jds::components.avatar.image' => 'jds::avatar.image',
            Badge::class => 'jds::badge',
            'jds::components.badge.anchor' => 'jds::badge.anchor',
            'jds::components.badge.label' => 'jds::badge.label',
            Button::class => 'jds::button',
            ButtonGroup::class => 'jds::button-group',
            Calendar::class => 'jds::calendar',
            RangeCalendar::class => 'jds::range-calendar',
            'jds::components.button-group.separator' => 'jds::button-group.separator',
            Card::class => 'jds::card',
            'jds::components.card.header' => 'jds::card.header',
            'jds::components.card.title' => 'jds::card.title',
            'jds::components.card.description' => 'jds::card.description',
            'jds::components.card.content' => 'jds::card.content',
            'jds::components.card.footer' => 'jds::card.footer',
            Checkbox::class => 'jds::checkbox',
            CheckboxGroup::class => 'jds::checkbox-group',
            'jds::components.checkbox.control' => 'jds::checkbox.control',
            'jds::components.checkbox.indicator' => 'jds::checkbox.indicator',
            Chip::class => 'jds::chip',
            'jds::components.chip.label' => 'jds::chip.label',
            CloseButton::class => 'jds::close-button',
            Description::class => 'jds::description',
            FieldError::class => 'jds::field-error',
            Input::class => 'jds::input',
            InputGroup::class => 'jds::input-group',
            'jds::components.input-group.input' => 'jds::input-group.input',
            'jds::components.input-group.textarea' => 'jds::input-group.textarea',
            'jds::components.input-group.prefix' => 'jds::input-group.prefix',
            'jds::components.input-group.suffix' => 'jds::input-group.suffix',
            Kbd::class => 'jds::kbd',
            KbdAbbr::class => 'jds::kbd.abbr',
            'jds::components.kbd.content' => 'jds::kbd.content',
            Label::class => 'jds::label',
            Link::class => 'jds::link',
            'jds::components.link.icon' => 'jds::link.icon',
            Meter::class => 'jds::meter',
            'jds::components.meter.output' => 'jds::meter.output',
            'jds::components.meter.track' => 'jds::meter.track',
            'jds::components.meter.fill' => 'jds::meter.fill',
            NumberField::class => 'jds::number-field',
            'jds::components.number-field.group' => 'jds::number-field.group',
            'jds::components.number-field.input' => 'jds::number-field.input',
            'jds::components.number-field.increment-button' => 'jds::number-field.increment-button',
            'jds::components.number-field.decrement-button' => 'jds::number-field.decrement-button',
            ProgressBar::class => 'jds::progress-bar',
            'jds::components.progress-bar.output' => 'jds::progress-bar.output',
            'jds::components.progress-bar.track' => 'jds::progress-bar.track',
            'jds::components.progress-bar.fill' => 'jds::progress-bar.fill',
            ProgressCircle::class => 'jds::progress-circle',
            'jds::components.progress-circle.track' => 'jds::progress-circle.track',
            'jds::components.progress-circle.track-circle' => 'jds::progress-circle.track-circle',
            'jds::components.progress-circle.fill-circle' => 'jds::progress-circle.fill-circle',
            RadioGroup::class => 'jds::radio-group',
            Radio::class => 'jds::radio',
            'jds::components.radio-group.content' => 'jds::radio.content',
            'jds::components.radio-group.control' => 'jds::radio.control',
            'jds::components.radio-group.indicator' => 'jds::radio.indicator',
            Separator::class => 'jds::separator',
            Select::class => 'jds::select',
            Autocomplete::class => 'jds::autocomplete',
            ComboBox::class => 'jds::combo-box',
            ListBoxItem::class => 'jds::list-box.item',
            ListBox::class => 'jds::list-box',
            'jds::components.list-box.section' => 'jds::list-box.section',
            'jds::components.list-box.section-header' => 'jds::list-box.section-header',
            'jds::components.list-box.item-indicator' => 'jds::list-box.item-indicator',
            Skeleton::class => 'jds::skeleton',
            Slider::class => 'jds::slider',
            Accordion::class => 'jds::accordion',
            AccordionItem::class => 'jds::accordion.item',
            Disclosure::class => 'jds::disclosure',
            DisclosureGroup::class => 'jds::disclosure-group',
            Pagination::class => 'jds::pagination',
            Tabs::class => 'jds::tabs',
            Drawer::class => 'jds::drawer',
            Modal::class => 'jds::modal',
            AlertDialog::class => 'jds::alert-dialog',
            Sheet::class => 'jds::sheet',
            'jds::components.popover.popover' => 'jds::popover',
            Breadcrumbs::class => 'jds::breadcrumbs',
            'jds::components.breadcrumbs.item' => 'jds::breadcrumbs.item',
            Spinner::class => 'jds::spinner',
            Surface::class => 'jds::surface',
            SwitchField::class => 'jds::switch',
            'jds::components.switch.control' => 'jds::switch.control',
            'jds::components.switch.thumb' => 'jds::switch.thumb',
            'jds::components.switch.icon' => 'jds::switch.icon',
            TextArea::class => 'jds::textarea',
            TextField::class => 'jds::text-field',
            DateField::class => 'jds::date-field',
            DatePicker::class => 'jds::date-picker',
            DateRangePicker::class => 'jds::date-range-picker',
            TimeField::class => 'jds::time-field',
            ToggleButton::class => 'jds::toggle-button',
            ToggleButtonGroup::class => 'jds::toggle-button-group',
            Toolbar::class => 'jds::toolbar',
            TagGroup::class => 'jds::tag-group',
            'jds::components.tag-group.list' => 'jds::tag-group.list',
            'jds::components.tag.tag' => 'jds::tag',
            'jds::components.tag.remove-button' => 'jds::tag.remove-button',
            'jds::components.toggle-button-group.separator' => 'jds::toggle-button-group.separator',
        ]);

        foreach (['heading', 'trigger', 'indicator', 'panel', 'body'] as $part) {
            $compiler->component('jds::components.accordion.'.$part, 'jds::accordion.'.$part);
        }

        foreach (['trigger', 'content', 'arrow', 'dialog', 'heading'] as $part) {
            $compiler->component('jds::components.popover.'.$part, 'jds::popover.'.$part);
        }
        $compiler->component(Sheet::class, 'jds::sheet.nested-root');
        foreach (['trigger', 'close', 'backdrop', 'content', 'dialog', 'header', 'heading', 'body', 'footer', 'handle', 'close-trigger'] as $part) {
            $compiler->component('jds::components.sheet.'.$part, 'jds::sheet.'.$part);
        }

        foreach (['heading', 'trigger', 'indicator', 'content', 'body'] as $part) {
            $compiler->component('jds::components.disclosure.'.$part, 'jds::disclosure.'.$part);
        }

        $compiler->component('jds::components.dropdown.dropdown', 'jds::dropdown');
        foreach (['trigger', 'popover', 'menu', 'item', 'item-indicator', 'section', 'section-header', 'submenu-trigger', 'submenu-indicator'] as $part) {
            $compiler->component('jds::components.dropdown.'.$part, 'jds::dropdown.'.$part);
        }

        foreach (['summary', 'content', 'item', 'link', 'previous', 'previous-icon', 'next', 'next-icon', 'ellipsis'] as $part) {
            $compiler->component('jds::components.pagination.'.$part, 'jds::pagination.'.$part);
        }

        foreach (['list-container', 'list', 'tab', 'panel', 'indicator', 'separator'] as $part) {
            $compiler->component('jds::components.tabs.'.$part, 'jds::tabs.'.$part);
        }

        foreach (['drawer' => ['content', 'handle'], 'modal' => ['container', 'icon']] as $overlay => $specific) {
            foreach ([...$specific, 'trigger', 'backdrop', 'dialog', 'header', 'heading', 'body', 'footer', 'close-trigger'] as $part) {
                $compiler->component('jds::components.'.$overlay.'.'.$part, 'jds::'.$overlay.'.'.$part);
            }
        }
        foreach (['backdrop', 'container', 'dialog', 'body'] as $part) {
            $compiler->component('jds::components.modal.'.$part, 'jds::alert-dialog.'.$part);
        }
        foreach (['trigger', 'header', 'heading', 'icon', 'footer', 'close-trigger'] as $part) {
            $compiler->component('jds::components.alert-dialog.'.$part, 'jds::alert-dialog.'.$part);
        }

        foreach (['output', 'track', 'fill', 'thumb', 'steps', 'marks', 'mark'] as $part) {
            $compiler->component('jds::components.slider.'.$part, 'jds::slider.'.$part);
        }

        foreach (['date-field', 'time-field'] as $field) {
            foreach (['group', 'input', 'input-container', 'segment', 'prefix', 'suffix'] as $part) {
                $compiler->component('jds::components.date-input-group.'.$part, 'jds::'.$field.'.'.$part);
            }
        }
        foreach (['trigger', 'trigger-indicator', 'popover'] as $part) {
            $compiler->component('jds::components.date-picker.'.$part, 'jds::date-picker.'.$part);
            $compiler->component('jds::components.date-picker.'.$part, 'jds::date-range-picker.'.$part);
        }
        $compiler->component('jds::components.date-range-picker.range-separator', 'jds::date-range-picker.range-separator');

        foreach (['trigger', 'value', 'indicator', 'clear-button', 'popover'] as $part) {
            $compiler->component('jds::components.select.'.$part, 'jds::select.'.$part);
        }
        foreach (['value', 'indicator', 'popover'] as $part) {
            $compiler->component('jds::components.select.'.$part, 'jds::autocomplete.'.$part);
        }
        foreach (['value', 'popover'] as $part) {
            $compiler->component('jds::components.select.'.$part, 'jds::combo-box.'.$part);
        }
        foreach (['input-group', 'trigger'] as $part) {
            $compiler->component('jds::components.combo-box.'.$part, 'jds::combo-box.'.$part);
        }
        $compiler->component('jds::components.autocomplete.empty-state', 'jds::combo-box.empty-state');
        foreach (['trigger', 'clear-button', 'filter', 'empty-state'] as $part) {
            $compiler->component('jds::components.autocomplete.'.$part, 'jds::autocomplete.'.$part);
        }
        $compiler->component('jds::components.search-field.search-field', 'jds::search-field');
        foreach (['group', 'input', 'search-icon', 'clear-button'] as $part) {
            $compiler->component('jds::components.search-field.'.$part, 'jds::search-field.'.$part);
        }

        foreach ([
            'header', 'heading', 'nav-button', 'grid', 'grid-header', 'grid-body', 'header-cell', 'cell',
            'cell-indicator', 'year-picker-trigger', 'year-picker-trigger-heading', 'year-picker-trigger-indicator',
            'year-picker-grid', 'year-picker-grid-body', 'year-picker-cell',
        ] as $part) {
            $compiler->component('jds::components.calendar.'.$part, 'jds::calendar.'.$part);
            $compiler->component('jds::components.calendar.'.$part, 'jds::range-calendar.'.$part);
        }
    }
}
