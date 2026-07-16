<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class LeaveOvertime extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Leave & Overtime';

    protected static ?string $slug = 'leave-overtime';
}
