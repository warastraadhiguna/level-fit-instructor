<?php

namespace App\Filament\Resources\ClassDetails\Pages;

use App\Filament\Resources\ClassDetails\ClassDetailResource;
use App\Filament\Resources\ClassDetails\Tables\ClassDetailsTable;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;

class ManageClassDetails extends ManageRelatedRecords
{
    protected static string $resource = ClassDetailResource::class;

    protected static string $relationship = 'classDetails';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Users;

    public function getTitle(): string|Htmlable
    {
        return $this->getRecord()->name;
    }

    public function getSubheading(): string|Htmlable|null
    {
        $record = $this->getRecord();
        $date = $record->class_date
            ? Carbon::parse($record->class_date)->locale('id')->isoFormat('dddd, D MMMM YYYY')
            : '-';

        $startRaw = $record->time_start ?? $record->classSession?->time_start;
        $endRaw = $record->time_end ?? $record->classSession?->time_end;

        $start = $startRaw ? Carbon::parse($startRaw)->format('H:i') : '--:--';
        $end = $endRaw ? Carbon::parse($endRaw)->format('H:i') : '--:--';

        return "{$date}, {$start} - {$end}";
    }

    public function table(Table $table): Table
    {
        return ClassDetailsTable::configure($table, showScheduleColumn: false);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('scanQrCheckIn')
                ->label('Scan QR Check In')
                ->icon('heroicon-m-qr-code')
                ->color('success')
                ->url(route('instructor.class-check-in', ['classSchedule' => $this->getRecord()])),
            Action::make('backToSchedules')
                ->label('Back to Schedules')
                ->icon('heroicon-m-arrow-left')
                ->url(ClassDetailResource::getUrl('index')),
        ];
    }
}
