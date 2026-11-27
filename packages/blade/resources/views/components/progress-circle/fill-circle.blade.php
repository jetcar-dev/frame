@use('Jetcar\Jds\Components\ProgressCircle\ProgressCircle')
@aware(['jdsProgressIndicator' => null])
@php($progress = $jdsProgressIndicator?->__invoke())

<circle {{ $attributes->class('jds-progress-circle__fill-circle')->merge([
    'data-slot' => 'progress-circle-fill-circle',
    'cx' => 18,
    'cy' => 18,
    'r' => 16,
    'stroke-width' => 4,
    'stroke-dasharray' => ProgressCircle::CIRCUMFERENCE,
    'stroke-dashoffset' => $progress instanceof ProgressCircle ? $progress->dashOffset() : ProgressCircle::CIRCUMFERENCE,
    'stroke-linecap' => 'round',
    'transform' => 'rotate(-90 18 18)',
]) }} />
