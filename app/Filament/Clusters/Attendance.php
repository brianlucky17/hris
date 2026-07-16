<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class Attendance extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Attendance';

    protected static ?string $slug = 'attendance';
}
