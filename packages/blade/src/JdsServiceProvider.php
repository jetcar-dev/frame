<?php

namespace Jetcar\Jds;

use Illuminate\Support\ServiceProvider;
use Jetcar\Jds\Components\Alert\Alert;
use Jetcar\Jds\Components\Avatar\Avatar;
use Jetcar\Jds\Components\Avatar\AvatarFallback;
use Jetcar\Jds\Components\Badge\Badge;
use Jetcar\Jds\Components\Button\Button;
use Jetcar\Jds\Components\ButtonGroup\ButtonGroup;
use Jetcar\Jds\Components\Card\Card;
use Jetcar\Jds\Components\Checkbox\Checkbox;
use Jetcar\Jds\Components\Chip\Chip;
use Jetcar\Jds\Components\CloseButton\CloseButton;
use Jetcar\Jds\Components\Description\Description;
use Jetcar\Jds\Components\FieldError\FieldError;
use Jetcar\Jds\Components\Input\Input;
use Jetcar\Jds\Components\InputGroup\InputGroup;
use Jetcar\Jds\Components\Kbd\Kbd;
use Jetcar\Jds\Components\Kbd\KbdAbbr;
use Jetcar\Jds\Components\Label\Label;
use Jetcar\Jds\Components\Link\Link;
use Jetcar\Jds\Components\Meter\Meter;
use Jetcar\Jds\Components\ProgressBar\ProgressBar;
use Jetcar\Jds\Components\ProgressCircle\ProgressCircle;
use Jetcar\Jds\Components\RadioGroup\Radio;
use Jetcar\Jds\Components\RadioGroup\RadioGroup;
use Jetcar\Jds\Components\Separator\Separator;
use Jetcar\Jds\Components\Skeleton\Skeleton;
use Jetcar\Jds\Components\Spinner\Spinner;
use Jetcar\Jds\Components\Surface\Surface;
use Jetcar\Jds\Components\Switch\SwitchField;
use Jetcar\Jds\Components\TextArea\TextArea;
use Jetcar\Jds\Components\TextField\TextField;

final class JdsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'jds');
        $this->app->make('blade.compiler')->components([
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
            'jds::components.button-group.separator' => 'jds::button-group.separator',
            Card::class => 'jds::card',
            'jds::components.card.header' => 'jds::card.header',
            'jds::components.card.title' => 'jds::card.title',
            'jds::components.card.description' => 'jds::card.description',
            'jds::components.card.content' => 'jds::card.content',
            'jds::components.card.footer' => 'jds::card.footer',
            Checkbox::class => 'jds::checkbox',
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
            Skeleton::class => 'jds::skeleton',
            Spinner::class => 'jds::spinner',
            Surface::class => 'jds::surface',
            SwitchField::class => 'jds::switch',
            'jds::components.switch.control' => 'jds::switch.control',
            'jds::components.switch.thumb' => 'jds::switch.thumb',
            'jds::components.switch.icon' => 'jds::switch.icon',
            TextArea::class => 'jds::textarea',
            TextField::class => 'jds::text-field',
        ]);
    }
}
