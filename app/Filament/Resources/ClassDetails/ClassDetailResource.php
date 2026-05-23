<?php

namespace App\Filament\Resources\ClassDetails;

use App\Filament\Resources\ClassDetails\Pages\ListClassDetails;
use App\Filament\Resources\ClassDetails\Pages\ManageClassDetails;
use App\Models\ClassSchedule;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClassDetailResource extends Resource
{
    protected static ?string $model = ClassSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CalendarDays;

    protected static ?string $navigationLabel = 'Class Details';

    protected static ?string $modelLabel = 'Class Schedule';

    protected static ?string $pluralModelLabel = 'Class Schedules';

    protected static ?string $recordTitleAttribute = 'name';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Class Schedule')
                    ->description(function (ClassSchedule $record): string {
                        $dayName = $record->class_date
                            ? Carbon::parse($record->class_date)->locale('id')->isoFormat('dddd, D MMMM YYYY')
                            : '-';

                        return $dayName;
                    })
                    ->searchable(),
                TextColumn::make('time')
                    ->label('Time')
                    ->state(function (ClassSchedule $record): string {
                        $startRaw = $record->time_start ?? $record->classSession?->time_start;
                        $endRaw = $record->time_end ?? $record->classSession?->time_end;

                        $start = $startRaw ? Carbon::parse($startRaw)->format('H:i') : '--:--';
                        $end = $endRaw ? Carbon::parse($endRaw)->format('H:i') : '--:--';

                        return "{$start} - {$end}";
                    }),
                TextColumn::make('classDetails_count')
                    ->label('Participants')
                    ->counts('classDetails')
                    ->alignCenter(),
                TextColumn::make('capacity')
                    ->label('Capacity')
                    ->alignCenter(),
            ])
            ->defaultSort('time_start')
            ->recordUrl(fn (ClassSchedule $record): string => static::getUrl('details', ['record' => $record]))
            ->recordActions([
                Action::make('details')
                    ->label('View Details')
                    ->icon('heroicon-m-eye')
                    ->url(fn (ClassSchedule $record): string => static::getUrl('details', ['record' => $record])),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $instructorId = auth('instructor')->id();

        return parent::getEloquentQuery()
            ->whereDate('class_date', today())
            ->when(
                $instructorId,
                fn (Builder $query): Builder => $query->where('class_instructor_id', $instructorId),
                fn (Builder $query): Builder => $query->whereRaw('1 = 0'),
            );
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassDetails::route('/'),
            'details' => ManageClassDetails::route('/{record}/details'),
        ];
    }
}
