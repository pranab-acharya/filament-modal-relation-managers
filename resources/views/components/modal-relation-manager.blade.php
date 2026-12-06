@props([
    'ownerRecord',
    'relationManager',
    'relationManagerProperties' => [],
    'shouldHideRelationManagerHeading' => true,
    'isCompact' => false,
    'pageClass'
])

<div @class([
    "[&_.fi-ta-ctn]:[box-shadow:none]!",
    "[&_.fi-ta-header-heading]:hidden" => $shouldHideRelationManagerHeading,
    '-mx-6 gu-compact' => $isCompact,
])>
    @livewire($relationManager, [...$relationManagerProperties, 'ownerRecord' => $ownerRecord, 'pageClass' => $pageClass])
</div>
