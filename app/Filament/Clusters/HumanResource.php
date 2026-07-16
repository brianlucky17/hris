<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class HumanResource extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Human Resource';

    protected static ?string $slug = 'human-resource';
}
