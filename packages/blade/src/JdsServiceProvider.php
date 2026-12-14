<?php

namespace Jetcar\Jds;

use Illuminate\Support\ServiceProvider;
use Jetcar\Jds\Components\Accordion\Accordion;
use Jetcar\Jds\Components\Accordion\AccordionItem;
use Jetcar\Jds\Components\Alert\Alert;
use Jetcar\Jds\Components\Avatar\Avatar;
use Jetcar\Jds\Components\Avatar\AvatarFallback;
use Jetcar\Jds\Components\AvatarGroup\AvatarGroup;
use Jetcar\Jds\Components\Badge\Badge;
use Jetcar\Jds\Components\Breadcrumbs\Breadcrumbs;
use Jetcar\Jds\Components\Button\Button;
use Jetcar\Jds\Components\ButtonGroup\ButtonGroup;
use Jetcar\Jds\Components\Calendar\Calendar;
use Jetcar\Jds\Components\RangeCalendar\RangeCalendar;
use Jetcar\Jds\Components\Card\Card;
use Jetcar\Jds\Components\CellSelect\CellSelect;
use Jetcar\Jds\Components\CellSwitch\CellSwitch;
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
use Jetcar\Jds\Components\Segment\Segment;
use Jetcar\Jds\Components\Overlay\Drawer;
use Jetcar\Jds\Components\Overlay\Modal;
use Jetcar\Jds\Components\Overlay\AlertDialog;
use Jetcar\Jds\Components\Overlay\Sheet;
use Jetcar\Jds\Components\FieldError\FieldError;
use Jetcar\Jds\Components\Input\Input;
use Jetcar\Jds\Components\InputGroup\InputGroup;
use Jetcar\Jds\Components\InputOtp\InputOtp;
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
use Jetcar\Jds\Components\ScrollShadow\ScrollShadow;
use Jetcar\Jds\Components\SearchField\SearchField;
use Jetcar\Jds\Components\Separator\Separator;
use Jetcar\Jds\Components\Select\ListBoxItem;
use Jetcar\Jds\Components\ListBox\ListBox;
use Jetcar\Jds\Components\ListView\ListView;
use Jetcar\Jds\Components\DropZone\DropZone;
use Jetcar\Jds\Components\Stepper\Stepper;
use Jetcar\Jds\Components\ChainOfThought\ChainOfThought;
use Jetcar\Jds\Components\Reasoning\Reasoning;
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
use Jetcar\Jds\Components\Table\TableContent;
use Jetcar\Jds\Components\Table\TableRow;

final class JdsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\Jetcar\Jds\Assets\AssetManager::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'jds');
        $compiler = $this->app->make('blade.compiler');
        $compiler->directive('frameAssets', static fn (string $expression): string =>
            '<?php app(\\Jetcar\\Jds\\Assets\\AssetManager::class)->enable((bool) ('.$expression.')); ?>');
        $this->app->make('view')->composer('jds::*', static function ($view): void {
            app(\Jetcar\Jds\Assets\AssetManager::class)->used($view->name());
        });
        $this->callAfterResolving('router', static function (\Illuminate\Routing\Router $router): void {
            $router->aliasMiddleware('frame.assets', \Jetcar\Jds\Assets\InjectAssets::class);
        });
        $this->callAfterResolving(\Illuminate\Contracts\Http\Kernel::class, static function ($kernel): void {
            $kernel->appendMiddlewareToGroup('web', \Jetcar\Jds\Assets\InjectAssets::class);
        });
        $this->loadRoutesFrom(__DIR__.'/../routes/assets.php');
        foreach ([
            'chart-tooltip' => ['header', 'item', 'indicator', 'label', 'value'],
            'trend-chip' => ['indicator', 'prefix', 'suffix'],
            'kpi' => ['header', 'content', 'icon', 'title', 'value', 'trend', 'progress', 'actions', 'chart', 'separator', 'footer'],
            'kpi-group' => ['separator'],
            'floating-toc' => ['trigger','bar','content','item'],
            'hover-card' => ['trigger','content','arrow'],
            'file-tree' => ['item','indicator','section','header'],
            'carousel' => ['content','item','previous','next','dots','thumbnails','thumbnail'],
            'kanban' => ['column','column-header','column-indicator','column-title','column-count','column-actions','column-body','card-list','card','drag-handle'],
            'data-grid' => [],
            'map' => ['marker','popup','route','layer','controls'],
        ] as $name => $parts) {
            $compiler->component("jds::components.$name.$name", "jds::$name");
            foreach ($parts as $part) {
                $compiler->component("jds::components.$name.$part", "jds::$name.$part");
            }
        }
        $compiler->component(\Jetcar\Jds\Components\Markdown\StreamMarkdown::class, 'jds::stream-markdown');
        $compiler->components([
            \Jetcar\Jds\Components\Charts\CartesianAreaChart::class => 'jds::area-chart',
            \Jetcar\Jds\Components\Charts\CartesianBarChart::class => 'jds::bar-chart',
            \Jetcar\Jds\Components\Charts\CartesianComposedChart::class => 'jds::composed-chart',
            \Jetcar\Jds\Components\Charts\CartesianLineChart::class => 'jds::line-chart',
            \Jetcar\Jds\Components\Charts\PolarPieChart::class => 'jds::pie-chart',
            \Jetcar\Jds\Components\Charts\PolarRadarChart::class => 'jds::radar-chart',
            \Jetcar\Jds\Components\Charts\PolarRadialChart::class => 'jds::radial-chart',
            \Jetcar\Jds\Components\NumberValue\NumberValue::class => 'jds::number-value',
            'jds::components.number-value.prefix' => 'jds::number-value.prefix',
            'jds::components.number-value.suffix' => 'jds::number-value.suffix',
            \Jetcar\Jds\Components\ModelSelector\ModelSelector::class => 'jds::model-selector',
            \Jetcar\Jds\Components\PromptInput\PromptInput::class => 'jds::prompt-input',
            'jds::components.model-selector.trigger' => 'jds::model-selector.trigger',
            'jds::components.model-selector.popover' => 'jds::model-selector.popover',
            'jds::components.model-selector.search' => 'jds::model-selector.search',
            'jds::components.model-selector.list' => 'jds::model-selector.list',
            'jds::components.model-selector.group' => 'jds::model-selector.group',
            'jds::components.model-selector.item' => 'jds::model-selector.item',
            'jds::components.model-selector.effort' => 'jds::model-selector.effort',
            'jds::components.model-selector.detail' => 'jds::model-selector.detail',
            'jds::components.prompt-input.shell' => 'jds::prompt-input.shell',
            'jds::components.prompt-input.content' => 'jds::prompt-input.content',
            'jds::components.prompt-input.textarea' => 'jds::prompt-input.textarea',
            'jds::components.prompt-input.toolbar' => 'jds::prompt-input.toolbar',
            'jds::components.prompt-input.toolbar-start' => 'jds::prompt-input.toolbar-start',
            'jds::components.prompt-input.toolbar-end' => 'jds::prompt-input.toolbar-end',
            'jds::components.prompt-input.action' => 'jds::prompt-input.action',
            'jds::components.prompt-input.send' => 'jds::prompt-input.send',
            'jds::components.prompt-input.footer' => 'jds::prompt-input.footer',
            'jds::components.prompt-input.attachments' => 'jds::prompt-input.attachments',
            'jds::components.prompt-input.tokens' => 'jds::prompt-input.tokens',
            'jds::components.prompt-input.token-input' => 'jds::prompt-input.token-input',
            'jds::components.prompt-input.token' => 'jds::prompt-input.token',
            'jds::components.prompt-input.token-suggestions' => 'jds::prompt-input.token-suggestions',
            'jds::components.prompt-input.token-option' => 'jds::prompt-input.token-option',
            'jds::components.prompt-input.queue' => 'jds::prompt-input.queue',
            'jds::components.prompt-input.queue-list' => 'jds::prompt-input.queue.list',
            'jds::components.prompt-input.queue-item' => 'jds::prompt-input.queue.item',
            'jds::components.prompt-input.queue-item-handle' => 'jds::prompt-input.queue.item.handle',
            'jds::components.prompt-input.queue-item-body' => 'jds::prompt-input.queue.item.body',
            'jds::components.prompt-input.queue-item-icon' => 'jds::prompt-input.queue.item.icon',
            'jds::components.prompt-input.queue-item-content' => 'jds::prompt-input.queue.item.content',
            'jds::components.prompt-input.queue-item-description' => 'jds::prompt-input.queue.item.description',
            'jds::components.prompt-input.queue-item-actions' => 'jds::prompt-input.queue.item.actions',
            'jds::components.prompt-input.queue-item-action' => 'jds::prompt-input.queue.item.action',
            'jds::components.prompt-input.queue-item-remove' => 'jds::prompt-input.queue.item.remove',
            'jds::components.prompt-input.queue-item-more' => 'jds::prompt-input.queue.item.more',
            'jds::components.prompt-input.queue-item-steer' => 'jds::prompt-input.queue.item.steer',
            'jds::components.prompt-input.queue-item-attachments' => 'jds::prompt-input.queue.item.attachments',
            'jds::components.prompt-input.queue-item-attachments-overflow' => 'jds::prompt-input.queue.item.attachments-overflow',

            \Jetcar\Jds\Components\Markdown\Markdown::class => 'jds::markdown',
            \Jetcar\Jds\Components\ChatSource\ChatSource::class => 'jds::chat-source',
            \Jetcar\Jds\Components\ChatSource\ChatSources::class => 'jds::chat-sources',
            'jds::components.chat-tool.chat-tool' => 'jds::chat-tool',
            'jds::components.chat-tool.group' => 'jds::chat-tool-group',
            'jds::components.chat-conversation.chat-conversation' => 'jds::chat-conversation',
            'jds::components.chat-source.trigger' => 'jds::chat-source.trigger',
            'jds::components.chat-source.icon' => 'jds::chat-source.icon',
            'jds::components.chat-source.title' => 'jds::chat-source.title',
            'jds::components.chat-source.preview' => 'jds::chat-source.preview',
            'jds::components.chat-source.document-icon' => 'jds::chat-source.document-icon',
            'jds::components.chat-source.sources-trigger' => 'jds::chat-sources.trigger',
            'jds::components.chat-source.sources-content' => 'jds::chat-sources.content',
            'jds::components.chat-source.sources-list' => 'jds::chat-sources.list',
            'jds::components.chat-tool.status-icon' => 'jds::chat-tool.status-icon',
            'jds::components.chat-tool.args' => 'jds::chat-tool.args',
            'jds::components.chat-tool.result' => 'jds::chat-tool.result',
            'jds::components.chat-tool.error' => 'jds::chat-tool.error',
            'jds::components.chat-tool.approval' => 'jds::chat-tool.approval',
            'jds::components.chat-tool.meta' => 'jds::chat-tool.meta',
            'jds::components.chat-conversation.content' => 'jds::chat-conversation.content',
            'jds::components.chat-conversation.scroll-anchor' => 'jds::chat-conversation.scroll-anchor',
            'jds::components.chat-conversation.scroll-button' => 'jds::chat-conversation.scroll-button',
            'jds::components.prompt-suggestion.prompt-suggestion' => 'jds::prompt-suggestion',
            'jds::components.prompt-suggestion.header' => 'jds::prompt-suggestion.header',
            'jds::components.prompt-suggestion.title' => 'jds::prompt-suggestion.title',
            'jds::components.prompt-suggestion.description' => 'jds::prompt-suggestion.description',
            'jds::components.prompt-suggestion.group' => 'jds::prompt-suggestion.group',
            'jds::components.prompt-suggestion.items' => 'jds::prompt-suggestion.items',
            'jds::components.prompt-suggestion.item' => 'jds::prompt-suggestion.item',
            'jds::components.prompt-suggestion.item-header' => 'jds::prompt-suggestion.item-header',
            'jds::components.prompt-suggestion.item-title' => 'jds::prompt-suggestion.item-title',
            'jds::components.prompt-suggestion.item-description' => 'jds::prompt-suggestion.item-description',
            'jds::components.prompt-suggestion.item-meta' => 'jds::prompt-suggestion.item-meta',
            'jds::components.prompt-suggestion.item-tags' => 'jds::prompt-suggestion.item-tags',
            'jds::components.prompt-suggestion.item-footer' => 'jds::prompt-suggestion.item-footer',
            'jds::components.text-shimmer.text-shimmer' => 'jds::text-shimmer',
            'jds::components.chat-loader.dots' => 'jds::chat-loader.dots',
            'jds::components.chat-loader.pulse' => 'jds::chat-loader.pulse',
            'jds::components.chat-loader.spinner' => 'jds::chat-loader.spinner',
            'jds::components.chat-loader.skeleton-avatar' => 'jds::chat-loader.skeleton-avatar',
            'jds::components.chat-loader.skeleton-block' => 'jds::chat-loader.skeleton-block',
            'jds::components.chat-loader.skeleton-line' => 'jds::chat-loader.skeleton-line',
            'jds::components.chat-message-actions.chat-message-actions' => 'jds::chat-message-actions',
            'jds::components.chat-message-actions.action' => 'jds::chat-message-actions.action',
            'jds::components.chat-message-actions.copy' => 'jds::chat-message-actions.copy',
            'jds::components.chat-message-actions.thumbs-up' => 'jds::chat-message-actions.thumbs-up',
            'jds::components.chat-message-actions.thumbs-down' => 'jds::chat-message-actions.thumbs-down',
            'jds::components.chat-message-actions.regenerate' => 'jds::chat-message-actions.regenerate',
            'jds::components.chat-message-actions.menu' => 'jds::chat-message-actions.menu',
            'jds::components.chat-message-actions.copy-icon' => 'jds::chat-message-actions.copy-icon',
            'jds::components.chat-message-actions.copied-icon' => 'jds::chat-message-actions.copied-icon',
            'jds::components.chat-message-actions.thumbs-up-icon' => 'jds::chat-message-actions.thumbs-up-icon',
            'jds::components.chat-message-actions.thumbs-down-icon' => 'jds::chat-message-actions.thumbs-down-icon',
            'jds::components.chat-message-actions.regenerate-icon' => 'jds::chat-message-actions.regenerate-icon',
            'jds::components.chat-message-actions.menu-icon' => 'jds::chat-message-actions.menu-icon',
            'jds::components.chat-list-view.chat-list-view' => 'jds::chat-list-view',
            'jds::components.chat-list-view.item' => 'jds::chat-list-view.item',
            'jds::components.chat-list-view.item-content' => 'jds::chat-list-view.item-content',
            'jds::components.chat-list-view.icon' => 'jds::chat-list-view.icon',
            'jds::components.chat-list-view.text' => 'jds::chat-list-view.text',
            'jds::components.chat-list-view.title' => 'jds::chat-list-view.title',
            'jds::components.chat-list-view.preview' => 'jds::chat-list-view.preview',
            'jds::components.chat-list-view.meta' => 'jds::chat-list-view.meta',
            'jds::components.chat-message.assistant' => 'jds::chat-message.assistant',
            'jds::components.chat-message.user' => 'jds::chat-message.user',
            'jds::components.chat-message.avatar' => 'jds::chat-message.avatar',
            'jds::components.chat-message.body' => 'jds::chat-message.body',
            'jds::components.chat-message.bubble' => 'jds::chat-message.bubble',
            'jds::components.chat-message.content' => 'jds::chat-message.content',
            'jds::components.chat-message.media' => 'jds::chat-message.media',
            'jds::components.chat-message.actions' => 'jds::chat-message.actions',
            'jds::components.chat-message.action' => 'jds::chat-message.action',
            \Jetcar\Jds\Components\ChatLoader\Skeleton::class => 'jds::chat-loader.skeleton',
            Alert::class => 'jds::alert',
            'jds::components.alert.indicator' => 'jds::alert.indicator',
            'jds::components.alert.content' => 'jds::alert.content',
            'jds::components.alert.title' => 'jds::alert.title',
            'jds::components.alert.description' => 'jds::alert.description',
            Avatar::class => 'jds::avatar',
            AvatarFallback::class => 'jds::avatar.fallback',
            'jds::components.avatar.image' => 'jds::avatar.image',
            AvatarGroup::class => 'jds::avatar-group',
            'jds::components.avatar-group.count' => 'jds::avatar-group.count',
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
            'jds::components.error-message.error-message' => 'jds::error-message',
            FieldError::class => 'jds::field-error',
            Input::class => 'jds::input',
            InputGroup::class => 'jds::input-group',
            'jds::components.input-group.input' => 'jds::input-group.input',
            'jds::components.input-group.textarea' => 'jds::input-group.textarea',
            'jds::components.input-group.prefix' => 'jds::input-group.prefix',
            'jds::components.input-group.suffix' => 'jds::input-group.suffix',
            InputOtp::class => 'jds::input-otp',
            'jds::components.input-otp.group' => 'jds::input-otp.group',
            'jds::components.input-otp.slot' => 'jds::input-otp.slot',
            'jds::components.input-otp.separator' => 'jds::input-otp.separator',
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
            DropZone::class => 'jds::drop-zone',
            Stepper::class => 'jds::stepper',
            ChainOfThought::class => 'jds::chain-of-thought',
            Reasoning::class => 'jds::reasoning',
            'jds::components.chain-of-thought.step' => 'jds::chain-of-thought.step',
            'jds::components.chain-of-thought.step-title' => 'jds::chain-of-thought.step-title',
            'jds::components.chain-of-thought.step-description' => 'jds::chain-of-thought.step-description',
            'jds::components.reasoning.trigger' => 'jds::reasoning.trigger',
            'jds::components.reasoning.content' => 'jds::reasoning.content',
            'jds::components.reasoning.label' => 'jds::reasoning.label',
            'jds::components.reasoning.loader' => 'jds::reasoning.loader',
            'jds::components.reasoning.indicator' => 'jds::reasoning.indicator',
            'jds::components.reasoning.duration' => 'jds::reasoning.duration',
            'jds::components.reasoning.text' => 'jds::reasoning.text',
            'jds::components.drop-zone.area' => 'jds::drop-zone.area',
            'jds::components.drop-zone.input' => 'jds::drop-zone.input',
            'jds::components.drop-zone.icon' => 'jds::drop-zone.icon',
            'jds::components.drop-zone.label' => 'jds::drop-zone.label',
            'jds::components.drop-zone.description' => 'jds::drop-zone.description',
            'jds::components.drop-zone.trigger' => 'jds::drop-zone.trigger',
            'jds::components.drop-zone.file-list' => 'jds::drop-zone.file-list',
            'jds::components.drop-zone.file-item' => 'jds::drop-zone.file-item',
            'jds::components.drop-zone.file-format-icon' => 'jds::drop-zone.file-format-icon',
            'jds::components.drop-zone.file-info' => 'jds::drop-zone.file-info',
            'jds::components.drop-zone.file-name' => 'jds::drop-zone.file-name',
            'jds::components.drop-zone.file-meta' => 'jds::drop-zone.file-meta',
            'jds::components.drop-zone.file-progress' => 'jds::drop-zone.file-progress',
            'jds::components.drop-zone.file-progress-track' => 'jds::drop-zone.file-progress-track',
            'jds::components.drop-zone.file-progress-fill' => 'jds::drop-zone.file-progress-fill',
            'jds::components.drop-zone.file-retry-trigger' => 'jds::drop-zone.file-retry-trigger',
            'jds::components.drop-zone.file-remove-trigger' => 'jds::drop-zone.file-remove-trigger',
            'jds::components.drop-zone.glyph' => 'jds::drop-zone.glyph',
            ListView::class => 'jds::list-view',
            'jds::components.list-view.item' => 'jds::list-view.item',
            'jds::components.list-view.item-content' => 'jds::list-view.item-content',
            'jds::components.list-view.item-title' => 'jds::list-view.item-title',
            'jds::components.list-view.item-description' => 'jds::list-view.item-description',
            'jds::components.list-view.item-action' => 'jds::list-view.item-action',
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
            Segment::class => 'jds::segment',
            'jds::components.segment.item' => 'jds::segment.item',
            'jds::components.segment.separator' => 'jds::segment.separator',
            Drawer::class => 'jds::drawer',
            Modal::class => 'jds::modal',
            AlertDialog::class => 'jds::alert-dialog',
            Sheet::class => 'jds::sheet',
            'jds::components.popover.popover' => 'jds::popover',
            Breadcrumbs::class => 'jds::breadcrumbs',
            'jds::components.breadcrumbs.item' => 'jds::breadcrumbs.item',
            Spinner::class => 'jds::spinner',
            'jds::components.loader.loader' => 'jds::loader',
            'jds::components.loader.indicator' => 'jds::loader.indicator',
            'jds::components.loader.label' => 'jds::loader.label',
            'jds::components.code-block.code-block' => 'jds::code-block',
            'jds::components.code-block.header' => 'jds::code-block.header',
            'jds::components.code-block.code' => 'jds::code-block.code',
            'jds::components.code-block.copy-button' => 'jds::code-block.copy-button',
            'jds::components.empty-state.empty-state' => 'jds::empty-state',
            'jds::components.approval-card.approval-card' => 'jds::approval-card',
            'jds::components.chat-attachment.chat-attachment' => 'jds::chat-attachment',
            'jds::components.chat-attachment.group' => 'jds::chat-attachment-group',
            'jds::components.chat-attachment.icon' => 'jds::chat-attachment.icon',
            'jds::components.chat-attachment.input' => 'jds::chat-attachment-input',
            'jds::components.chat-attachment.trigger' => 'jds::chat-attachment-input.trigger',
            'jds::components.chat-attachment.dropzone' => 'jds::chat-attachment-input.dropzone',
            'jds::components.chat-attachment.list' => 'jds::chat-attachment-input.list',
            'jds::components.empty-state.header' => 'jds::empty-state.header',
            'jds::components.empty-state.media' => 'jds::empty-state.media',
            'jds::components.empty-state.title' => 'jds::empty-state.title',
            'jds::components.empty-state.description' => 'jds::empty-state.description',
            'jds::components.empty-state.content' => 'jds::empty-state.content',
            'jds::components.timeline.timeline' => 'jds::timeline',
            'jds::components.timeline.item' => 'jds::timeline.item',
            'jds::components.timeline.rail' => 'jds::timeline.rail',
            'jds::components.timeline.marker' => 'jds::timeline.marker',
            'jds::components.timeline.connector' => 'jds::timeline.connector',
            'jds::components.timeline.content' => 'jds::timeline.content',
            'jds::components.item-card.item-card' => 'jds::item-card',
            'jds::components.item-card-group.item-card-group' => 'jds::item-card-group',
            'jds::components.item-card-group.header' => 'jds::item-card-group.header',
            'jds::components.item-card-group.title' => 'jds::item-card-group.title',
            'jds::components.item-card-group.description' => 'jds::item-card-group.description',
            'jds::components.item-card.icon' => 'jds::item-card.icon',
            'jds::components.item-card.glyph' => 'jds::item-card.glyph',
            'jds::components.item-card.brand' => 'jds::item-card.brand',
            'jds::components.item-card.content' => 'jds::item-card.content',
            'jds::components.item-card.title' => 'jds::item-card.title',
            'jds::components.item-card.description' => 'jds::item-card.description',
            'jds::components.item-card.action' => 'jds::item-card.action',
            'jds::components.widget.widget' => 'jds::widget',
            'jds::components.widget.header' => 'jds::widget.header',
            'jds::components.widget.title' => 'jds::widget.title',
            'jds::components.widget.description' => 'jds::widget.description',
            'jds::components.widget.content' => 'jds::widget.content',
            'jds::components.widget.footer' => 'jds::widget.footer',
            'jds::components.widget.legend' => 'jds::widget.legend',
            'jds::components.widget.legend-item' => 'jds::widget.legend-item',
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

        $compiler->component('jds::components.action-bar.action-bar', 'jds::action-bar');
        $compiler->component(CellSelect::class, 'jds::cell-select');
        $compiler->component(CellSwitch::class, 'jds::cell-switch');
        $compiler->component(\Jetcar\Jds\Components\InlineSelect\InlineSelect::class, 'jds::inline-select');
        $compiler->component(\Jetcar\Jds\Components\ChoiceButtonGroup\CheckboxButtonGroup::class, 'jds::checkbox-button-group');
        $compiler->component(\Jetcar\Jds\Components\ChoiceButtonGroup\RadioButtonGroup::class, 'jds::radio-button-group');
        $compiler->component(\Jetcar\Jds\Components\NumberStepper\NumberStepper::class, 'jds::number-stepper');
        $compiler->component(\Jetcar\Jds\Components\CellSlider\CellSlider::class, 'jds::cell-slider');
        $compiler->component(\Jetcar\Jds\Components\Rating\Rating::class, 'jds::rating');
        $compiler->component('jds::components.resizable.resizable', 'jds::resizable');
        $compiler->component('jds::components.pressable-feedback.pressable-feedback', 'jds::pressable-feedback');
        foreach ([
            'resizable' => ['panel', 'handle', 'indicator'],
            'inline-select' => ['trigger', 'value', 'indicator', 'popover'],
            'number-stepper' => ['group', 'value', 'decrement-button', 'increment-button'],
            'cell-slider' => ['track', 'fill', 'thumb', 'label', 'output'],
            'rating' => ['item'],
            'pressable-feedback' => ['highlight', 'ripple', 'hold-confirm', 'progress-feedback'],
        ] as $name => $parts) {
            foreach ($parts as $part) {
                $compiler->component('jds::components.'.$name.'.'.$part, 'jds::'.$name.'.'.$part);
            }
        }
        foreach (['checkbox-button-group', 'radio-button-group'] as $name) {
            foreach (['item', 'item-content', 'item-icon', 'indicator'] as $part) {
                $compiler->component('jds::components.choice-button-group.'.$part, 'jds::'.$name.'.'.$part);
            }
        }
        foreach (['trigger', 'label', 'control'] as $part) {
            $compiler->component('jds::components.cell-switch.'.$part, 'jds::cell-switch.'.$part);
        }
        foreach (['trigger', 'label', 'value', 'indicator', 'popover'] as $part) {
            $compiler->component('jds::components.cell-select.'.$part, 'jds::cell-select.'.$part);
        }
        foreach (['prefix', 'content', 'suffix', 'close-button', 'selection-count'] as $part) {
            $compiler->component('jds::components.action-bar.'.$part, 'jds::action-bar.'.$part);
        }

        $compiler->component('jds::components.table.table', 'jds::table');
        $compiler->component(TableContent::class, 'jds::table.content');
        $compiler->component(TableRow::class, 'jds::table.row');
        foreach (['scroll-container', 'header', 'column', 'body', 'cell', 'footer', 'sortable-column-header',
            'resizable-container', 'column-resizer', 'load-more', 'load-more-content'] as $part) {
            $compiler->component('jds::components.table.'.$part, 'jds::table.'.$part);
        }

        foreach (['heading', 'trigger', 'indicator', 'panel', 'body'] as $part) {
            $compiler->component('jds::components.accordion.'.$part, 'jds::accordion.'.$part);
        }

        foreach (['trigger', 'content', 'arrow', 'dialog', 'heading'] as $part) {
            $compiler->component('jds::components.popover.'.$part, 'jds::popover.'.$part);
        }
        $compiler->component('jds::components.toast.toast', 'jds::toast');
        $compiler->component('jds::components.tooltip.tooltip', 'jds::tooltip');
        foreach (['trigger', 'content', 'arrow'] as $part) {
            $compiler->component('jds::components.tooltip.'.$part, 'jds::tooltip.'.$part);
        }
        foreach (['provider', 'content', 'indicator', 'title', 'description', 'action-button', 'close-button'] as $part) {
            $compiler->component('jds::components.toast.'.$part, 'jds::toast.'.$part);
        }
        $compiler->component(Sheet::class, 'jds::sheet.nested-root');
        foreach (['trigger', 'close', 'backdrop', 'content', 'dialog', 'header', 'heading', 'body', 'footer', 'handle', 'close-trigger'] as $part) {
            $compiler->component('jds::components.sheet.'.$part, 'jds::sheet.'.$part);
        }

        foreach (['heading', 'trigger', 'indicator', 'content', 'body'] as $part) {
            $compiler->component('jds::components.disclosure.'.$part, 'jds::disclosure.'.$part);
        }

        $compiler->component('jds::components.dropdown.dropdown', 'jds::dropdown');
        $compiler->component('jds::components.context-menu.context-menu', 'jds::context-menu');
        foreach (['trigger', 'separator'] as $part) {
            $compiler->component('jds::components.context-menu.'.$part, 'jds::context-menu.'.$part);
        }
        foreach (['popover', 'menu', 'item', 'item-indicator', 'section', 'section-header', 'submenu-trigger', 'submenu-indicator'] as $part) {
            $compiler->component('jds::components.dropdown.'.$part, 'jds::context-menu.'.$part);
        }
        foreach (['trigger', 'popover', 'menu', 'item', 'item-indicator', 'section', 'section-header', 'submenu-trigger', 'submenu-indicator'] as $part) {
            $compiler->component('jds::components.dropdown.'.$part, 'jds::dropdown.'.$part);
        }

        foreach (['summary', 'content', 'item', 'link', 'previous', 'previous-icon', 'next', 'next-icon', 'ellipsis'] as $part) {
            $compiler->component('jds::components.pagination.'.$part, 'jds::pagination.'.$part);
        }

        foreach (['step', 'indicator', 'content', 'title', 'description', 'icon', 'separator'] as $part) {
            $compiler->component('jds::components.stepper.'.$part, 'jds::stepper.'.$part);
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
        $compiler->component(SearchField::class, 'jds::search-field');
        $compiler->component(ScrollShadow::class, 'jds::scroll-shadow');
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
