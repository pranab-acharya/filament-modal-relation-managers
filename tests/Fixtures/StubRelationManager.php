<?php

namespace Guava\FilamentModalRelationManagers\Tests\Fixtures;

use Filament\Resources\RelationManagers\RelationManager;

class StubRelationManager extends RelationManager
{
    protected static string $relationship = 'stubs';
}
