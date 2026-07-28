<?php

namespace App\Livewire;

use App\Models\ClassDetail;
use App\Models\ClassSchedule;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.instructor-check-in')]
class InstructorClassCheckIn extends Component
{
    #[Locked]
    public ClassSchedule $classSchedule;

    public string $cardNumber = '';

    public ?string $message = null;

    public string $messageType = 'info';

    public function mount(ClassSchedule $classSchedule): void
    {
        $this->classSchedule = $classSchedule;
        $this->authorizeScheduleAccess();
    }

    public function checkIn(): void
    {
        $this->authorizeScheduleAccess();

        $cardNumber = trim($this->cardNumber);

        if ($cardNumber === '') {
            $this->setMessage('Card number wajib diisi.', 'error');
            return;
        }

        $member = Member::where('card_number', $cardNumber)->first();
        if (! $member) {
            $this->setMessage('Member tidak ditemukan untuk card number ini.', 'error');
            $this->reset('cardNumber');
            return;
        }

        $booking = ClassDetail::query()
            ->where('class_schedule_id', $this->classSchedule->id)
            ->where('member_id', $member->id)
            ->whereNull('canceled_at')
            ->first();

        if (! $booking) {
            $this->setMessage("{$member->full_name} tidak terdaftar pada kelas ini.", 'error');
            $this->reset('cardNumber');
            return;
        }

        if ((int) $booking->status === 1) {
            $this->setMessage("{$member->full_name} sudah check in pada kelas ini.", 'info');
            $this->reset('cardNumber');
            return;
        }

        $classEnd = Carbon::parse(
            $this->classSchedule->class_date . ' ' . $this->classSchedule->time_end
        );

        if (now()->gte($classEnd)) {
            $this->setMessage('Kelas sudah berakhir dan tidak dapat menerima check-in.', 'error');
            $this->reset('cardNumber');
            return;
        }

        $booking->update(['status' => 1]);
        $this->setMessage("Check in berhasil untuk {$member->full_name}.", 'success');
        $this->reset('cardNumber');
    }

    public function getParticipantsProperty(): Collection
    {
        return ClassDetail::query()
            ->with('member')
            ->where('class_schedule_id', $this->classSchedule->id)
            ->whereNull('canceled_at')
            ->orderBy('status')
            ->orderBy('id')
            ->get();
    }

    public function render()
    {
        $schedule = $this->classSchedule;

        return view('livewire.instructor-class-check-in', [
            'participants' => $this->participants,
            'scheduleLabel' => Carbon::parse($schedule->class_date)
                ->locale('id')
                ->isoFormat('dddd, D MMMM Y'),
            'timeLabel' => Carbon::parse($schedule->time_start)->format('H:i')
                . ' - '
                . Carbon::parse($schedule->time_end)->format('H:i'),
        ])->title('Check In ' . $schedule->name);
    }

    private function setMessage(string $message, string $type): void
    {
        $this->message = $message;
        $this->messageType = $type;
    }

    private function authorizeScheduleAccess(): void
    {
        abort_unless(
            (int) $this->classSchedule->class_instructor_id === (int) auth('instructor')->id()
            && Carbon::parse($this->classSchedule->class_date)->isToday(),
            403
        );
    }
}
