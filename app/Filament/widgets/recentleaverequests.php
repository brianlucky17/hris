<?php

namespace App\Filament\Widgets;

use App\Enums\ApprovalStatus;
use App\Models\LeaveRequest;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentLeaveRequests extends TableWidget
{
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                LeaveRequest::query()
                    ->with(['employee', 'leaveType'])
                    ->where('status', ApprovalStatus::Pending)
                    ->latest()
            )
            ->columns([
                TextColumn::make('employee.first_name')
                    ->label('Employee')
                    ->formatStateUsing(fn ($record) => $record->employee?->full_name ?? '-')
                    ->searchable(),
                TextColumn::make('leaveType.name')
                    ->label('Type'),
                TextColumn::make('start_date')
                    ->date(),
                TextColumn::make('end_date')
                    ->date(),
                TextColumn::make('total_days')
                    ->label('Days')
                    ->numeric(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof ApprovalStatus ? $state->label() : ucfirst($state))
                    ->color(fn ($state) => $state instanceof ApprovalStatus ? $state->color() : 'gray'),
            ]);
    }
}
