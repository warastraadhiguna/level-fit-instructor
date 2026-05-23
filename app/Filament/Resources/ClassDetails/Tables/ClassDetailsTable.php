<?php

namespace App\Filament\Resources\ClassDetails\Tables;

use Carbon\Carbon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ClassDetailsTable
{
    public static function configure(Table $table, bool $showScheduleColumn = true): Table
    {
        $columns = [
            TextColumn::make('display_name')
                ->label('Name')
                ->state(fn ($record) => $record->member_id
                    ? ($record->member?->full_name ?? '-')
                    : ($record->name ?? '-')
                )
                ->searchable(query: function ($query, string $search) {
                    $query->where(function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhereHas('member', fn ($q) => $q->where('full_name', 'like', "%{$search}%"));
                    });
                }),
            TextColumn::make('display_phone')
                ->label('Phone')
                ->state(fn ($record) => $record->member_id
                    ? ($record->member?->phone_number ?? '-')
                    : ($record->phone ?? '-')
                )
                ->searchable(query: function ($query, string $search) {
                    $query->where(function ($query) use ($search): void {
                        $query->where('phone', 'like', "%{$search}%")
                            ->orWhereHas('member', fn ($q) => $q->where('phone_number', 'like', "%{$search}%"));
                    });
                }),
            TextColumn::make('display_email')
                ->label('Email')
                ->state(fn ($record) => $record->member_id
                    ? ($record->member?->email ?? '-')
                    : ($record->email ?? '-')
                )
                ->searchable(query: function ($query, string $search) {
                    $query->where(function ($query) use ($search): void {
                        $query->where('email', 'like', "%{$search}%")
                            ->orWhereHas('member', fn ($q) => $q->where('email', 'like', "%{$search}%"));
                    });
                }),
            ToggleColumn::make('status')
                ->label('Attendance')
                ->onIcon('heroicon-m-check')
                ->offIcon('heroicon-m-x-mark')
                ->getStateUsing(fn ($record): bool => (int) $record->status === 1)
                ->updateStateUsing(function ($record, bool $state): void {
                    $record->update([
                        'status' => $state ? 1 : 0,
                    ]);
                }),
        ];

        if ($showScheduleColumn) {
            array_unshift(
                $columns,
                TextColumn::make('classSchedule.name')
                    ->label('Class Schedule')
                    ->formatStateUsing(function ($state, $record) {
                        $sc = $record->classSchedule;
                        if (! $sc) return '-';

                        // hari dari class_date (paling benar)
                        $dayName = $sc->class_date
                            ? Carbon::parse($sc->class_date)->locale('id')->isoFormat('dddd')
                            : '-';

                        // waktu: ambil dari schedule dulu, kalau kosong ambil dari classSession
                        $startRaw = $sc->time_start ?? $sc->classSession?->time_start;
                        $endRaw   = $sc->time_end   ?? $sc->classSession?->time_end;

                        $start = $startRaw ? Carbon::parse($startRaw)->format('H:i') : '--:--';
                        $end   = $endRaw   ? Carbon::parse($endRaw)->format('H:i') : '--:--';

                        return "{$sc->name} ({$dayName}, {$start}-{$end})";
                    })
                    ->searchable(),
            );
        }

        return $table
            ->columns($columns)
            ->filters([
                //
            ])
            ->recordActions([

            ])
            ->toolbarActions([

            ]);
    }
}
