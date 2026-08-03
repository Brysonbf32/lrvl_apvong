@props([
    'leftLabel' => 'Signature et cachet du responsable',
    'leftName' => null,
    'rightLabel' => 'Signature et cachet du bénéficiaire',
    'rightName' => null,
])
<div class="signatures">
    <div class="sig-col">
        <div class="sig-space">{{ $leftLabel }}{!! $leftName ? ' — <b>' . e($leftName) . '</b>' : '' !!}</div>
    </div>
    <div class="sig-col" style="margin-left:10%;">
        <div class="sig-space">{{ $rightLabel }}{!! $rightName ? ' — <b>' . e($rightName) . '</b>' : '' !!}</div>
    </div>
</div>
