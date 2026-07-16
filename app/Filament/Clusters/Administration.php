<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Administration extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Administration';

    protected static ?string $slug = 'administration';
}
