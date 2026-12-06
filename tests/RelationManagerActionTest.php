<?php

use Filament\Actions\Action;
use Guava\FilamentModalRelationManagers\Actions\RelationManagerAction;
use Guava\FilamentModalRelationManagers\Tests\Fixtures\StubModel;
use Guava\FilamentModalRelationManagers\Tests\Fixtures\StubPage;
use Guava\FilamentModalRelationManagers\Tests\Fixtures\StubRelationManager;
use Illuminate\View\View;

it('has sensible defaults', function () {
    $action = RelationManagerAction::make()
        ->relationManager(StubRelationManager::class)
    ;

    expect($action)->toBeInstanceOf(Action::class)
        ->and(RelationManagerAction::getDefaultName())->toBe('modal-relation-manager')
        ->and($action->getName())->toBe('modal-relation-manager')
        ->and($action->getRelationManager())->toBe(StubRelationManager::class)
        ->and($action->shouldHideRelationManagerHeading())->toBeTrue()
        ->and($action->isCompact())->toBeFalse()
    ;
});

it('can be configured', function () {
    $action = RelationManagerAction::make()
        ->relationManager(StubRelationManager::make())
        ->hideRelationManagerHeading(false)
        ->compact()
    ;

    expect($action->shouldHideRelationManagerHeading())->toBeFalse()
        ->and($action->isCompact())->toBeTrue()
    ;
});

it('applies global Filament action configuration', function () {
    $reset = Action::configureUsing(fn (Action $action) => $action->modalHeading('Configured globally'));

    try {
        $action = RelationManagerAction::make();

        expect($action->getModalHeading())->toBe('Configured globally');
    } finally {
        $reset();
    }
});

it('hides the modal submit action', function () {
    $action = RelationManagerAction::make()
        ->relationManager(StubRelationManager::class)
    ;

    expect($action->getModalSubmitAction())->toBeNull();
});

it('builds the modal content from a relation manager class', function () {
    $record = new StubModel;

    $action = RelationManagerAction::make()
        ->relationManager(StubRelationManager::class)
        ->livewire(new StubPage)
        ->record($record)
    ;

    $content = $action->getModalContent();
    $data = $content->getData();

    expect($content)->toBeInstanceOf(View::class)
        ->and($content->name())->toBe('guava-modal-relation-managers::components.modal-relation-manager')
        ->and($data['relationManager'])->toBe(StubRelationManager::class)
        ->and($data['relationManagerProperties'])->toBe([])
        ->and($data['ownerRecord'])->toBe($record)
        ->and($data['isCompact'])->toBeFalse()
        ->and($data['shouldHideRelationManagerHeading'])->toBeTrue()
        ->and($data['pageClass'])->toBe(StubPage::class)
    ;
});

it('normalizes a relation manager configuration and forwards its properties', function () {
    $action = RelationManagerAction::make()
        ->relationManager(StubRelationManager::make(['lazy' => false]))
        ->livewire(new StubPage)
        ->record(new StubModel)
        ->compact()
    ;

    $data = $action->getModalContent()->getData();

    expect($data['relationManager'])->toBe(StubRelationManager::class)
        ->and($data['relationManagerProperties'])->toBe(['lazy' => false])
        ->and($data['isCompact'])->toBeTrue()
    ;
});

it('resolves the page class from a parent relation manager', function () {
    $parent = new StubRelationManager;
    $parent->pageClass = StubPage::class;

    $action = RelationManagerAction::make()
        ->relationManager(StubRelationManager::class)
        ->livewire($parent)
        ->record(new StubModel)
    ;

    expect($action->getModalContent()->getData()['pageClass'])->toBe(StubPage::class);
});
