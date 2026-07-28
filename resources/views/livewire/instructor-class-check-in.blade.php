<main class="page">
    <div style="display:flex; justify-content:space-between; gap:16px; align-items:flex-start; margin-bottom:18px;">
        <div>
            <h1 style="margin:0 0 6px;">{{ $classSchedule->name }}</h1>
            <div class="muted">{{ $scheduleLabel }} · {{ $timeLabel }}</div>
        </div>
        <a class="btn" href="{{ \App\Filament\Resources\ClassDetails\ClassDetailResource::getUrl('details', ['record' => $classSchedule]) }}">Kembali</a>
    </div>

    <section class="card" style="padding:20px; margin-bottom:18px;">
        <form id="instructor-class-check-in-form" class="check-in-form" wire:submit="checkIn" style="display:grid; grid-template-columns:minmax(240px,1fr) auto auto; gap:12px; align-items:end;">
            <div>
                <label for="instructorCardNumber" style="display:block; font-size:13px; font-weight:700; margin-bottom:8px;">Card Number</label>
                <input id="instructorCardNumber" class="input" type="text" wire:model="cardNumber" autocomplete="off" autofocus>
            </div>
            <button class="btn btn-success" type="submit" wire:loading.attr="disabled">Check In</button>
            <button class="btn" id="open-instructor-qr-scanner" type="button">Scan QR</button>
        </form>

        @if($message)
            <div style="margin-top:14px; padding:12px 14px; border-radius:7px; font-weight:700;
                color:{{ $messageType === 'success' ? '#166534' : ($messageType === 'error' ? '#991b1b' : '#1f2937') }};
                background:{{ $messageType === 'success' ? '#dcfce7' : ($messageType === 'error' ? '#fee2e2' : '#f3f4f6') }};">
                {{ $message }}
            </div>
        @endif
    </section>

    <dialog id="instructor-qr-dialog" class="qr-dialog">
        <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:16px;">
            <div>
                <div style="font-size:20px; font-weight:800;">Scan QR Card Member</div>
                <div class="muted" style="font-size:13px;">Check in kehadiran untuk {{ $classSchedule->name }}</div>
            </div>
            <button id="close-instructor-qr-scanner" type="button" class="btn btn-danger btn-small">Tutup</button>
        </div>
        <div id="instructor-qr-reader" wire:ignore style="width:min(420px,82vw);"></div>
        <div id="instructor-qr-status" class="muted" style="margin-top:12px; text-align:center;">Tekan Mulai Scan untuk mengaktifkan kamera.</div>
        <div style="display:flex; justify-content:center; gap:8px; margin-top:14px;">
            <button id="start-instructor-qr-scanner" type="button" class="btn btn-success">Mulai Scan</button>
            <button id="stop-instructor-qr-scanner" type="button" class="btn" hidden>Hentikan Kamera</button>
        </div>
        <div style="margin-top:14px;">
            <label for="instructor-qr-image" class="muted" style="display:block; font-size:13px; margin-bottom:6px;">Atau pilih gambar QR</label>
            <input id="instructor-qr-image" class="input" type="file" accept="image/*">
        </div>
    </dialog>

    <section class="card" style="overflow:hidden;">
        <div style="padding:16px 18px; border-bottom:1px solid var(--border); font-weight:800;">Peserta Kelas</div>
        <div style="overflow:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:620px;">
                <thead>
                    <tr style="background:#f9fafb; text-align:left;">
                        <th style="padding:12px 16px;">Member</th>
                        <th style="padding:12px 16px;">Card Number</th>
                        <th style="padding:12px 16px;">Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                        <tr>
                            <td style="padding:12px 16px; border-top:1px solid var(--border);">{{ $participant->member?->full_name ?? $participant->name ?? '-' }}</td>
                            <td style="padding:12px 16px; border-top:1px solid var(--border);">{{ $participant->member?->card_number ?? '-' }}</td>
                            <td style="padding:12px 16px; border-top:1px solid var(--border); font-weight:700; color:{{ (int)$participant->status === 1 ? 'var(--success)' : 'var(--muted)' }};">
                                {{ (int)$participant->status === 1 ? 'Hadir' : 'Belum Hadir' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="muted" style="padding:20px; text-align:center;">Belum ada peserta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    function initializeInstructorQrScanner() {
        const dialog = document.getElementById('instructor-qr-dialog');
        if (!dialog || dialog.dataset.scannerInitialized === 'true') return;
        dialog.dataset.scannerInitialized = 'true';

        const scanner = new Html5Qrcode('instructor-qr-reader');
        const cardInput = document.getElementById('instructorCardNumber');
        const form = document.getElementById('instructor-class-check-in-form');
        const status = document.getElementById('instructor-qr-status');
        const startButton = document.getElementById('start-instructor-qr-scanner');
        const stopButton = document.getElementById('stop-instructor-qr-scanner');
        let isRunning = false;
        let isSubmitting = false;

        function submitCardNumber(decodedText) {
            const cardNumber = decodedText.trim();
            if (!cardNumber || isSubmitting) return;
            isSubmitting = true;
            cardInput.value = cardNumber;
            cardInput.dispatchEvent(new Event('input', { bubbles:true }));
            status.textContent = 'QR ditemukan. Memproses kehadiran...';
            const submit = function() { dialog.close(); form.requestSubmit(); };
            if (isRunning) scanner.stop().then(submit).catch(submit);
            else submit();
        }

        async function stopScanner() {
            if (isRunning) await scanner.stop().catch(function() {});
            isRunning = false;
            startButton.hidden = false;
            startButton.disabled = false;
            stopButton.hidden = true;
        }

        document.getElementById('open-instructor-qr-scanner').addEventListener('click', function() {
            isSubmitting = false;
            dialog.showModal();
        });
        document.getElementById('close-instructor-qr-scanner').addEventListener('click', async function() {
            await stopScanner();
            dialog.close();
        });
        startButton.addEventListener('click', async function() {
            startButton.disabled = true;
            status.textContent = 'Meminta izin kamera...';
            try {
                await scanner.start({ facingMode:'environment' }, { fps:10, qrbox:{ width:250, height:250 } }, submitCardNumber, function() {});
                isRunning = true;
                startButton.hidden = true;
                stopButton.hidden = false;
                status.textContent = 'Kamera aktif. Arahkan ke QR card member.';
            } catch (error) {
                startButton.disabled = false;
                status.textContent = 'Kamera tidak dapat dibuka. Periksa izin kamera atau pilih gambar QR.';
            }
        });
        stopButton.addEventListener('click', stopScanner);
        document.getElementById('instructor-qr-image').addEventListener('change', async function(event) {
            const file = event.target.files[0];
            if (!file) return;
            try {
                await stopScanner();
                submitCardNumber(await scanner.scanFile(file, true));
            } catch (error) {
                status.textContent = 'QR tidak ditemukan pada gambar.';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', initializeInstructorQrScanner);
    document.addEventListener('livewire:navigated', initializeInstructorQrScanner);
</script>
