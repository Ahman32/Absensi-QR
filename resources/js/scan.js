import { Html5Qrcode } from 'html5-qrcode';

/**
 * Attendance QR scanner.
 *
 * The page has:
 *  - a <video> container #qr-reader
 *  - a start button #start-scan
 *  - an optional hidden manual token input form
 */
(function () {
    const readerId = 'qr-reader';
    const startBtn = document.getElementById('start-scan');
    const manualForm = document.getElementById('manual-token-form');
    const resultBox = document.getElementById('scan-result');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    let html5Qr = null;
    let processing = false;

    function showResult(html) {
        if (resultBox) {
            resultBox.innerHTML = html;
            resultBox.classList.remove('hidden');
        }
    }

    async function submitToken(token) {
        if (processing) return;
        processing = true;

        try {
            const res = await fetch('/scan', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ token }),
            });

            const data = await res.json();

            if (data.success) {
                const wa = data.wa_link;
                const waButton = wa
                    ? `<a href="${wa}" target="_blank" rel="noopener"
                            class="mt-4 inline-block rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">📱 Kirim Notifikasi WhatsApp ke Orang Tua</a>`
                    : '';

                showResult(`
                    <div class="rounded-lg bg-green-50 p-5 text-center ring-1 ring-green-200">
                        <p class="text-lg font-bold text-green-700">✅ ${data.message}</p>
                        <p class="mt-2 text-sm text-gray-600">Status: <strong>${data.record?.status}</strong></p>
                        <p class="text-sm text-gray-600">Kelas: ${data.record?.kelas} ${data.record?.mapel ? ' - ' + data.record?.mapel : ''}</p>
                        <p class="text-sm text-gray-600">Waktu: ${data.record?.scanned_at}</p>
                        ${waButton}
                    </div>
                `);
                stopScanner();
            } else {
                let box = 'ring-red-200 bg-red-50 text-red-700';
                showResult(`
                    <div class="rounded-lg ${box} p-5 text-center ring-1">
                        <p class="font-semibold">❌ ${data.message || 'Gagal melakukan absensi.'}</p>
                    </div>
                `);
            }
        } catch (e) {
            showResult(`
                <div class="rounded-lg bg-red-50 p-5 text-center ring-1 ring-red-200">
                    <p class="font-semibold text-red-700">Terjadi kesalahan. Silakan coba lagi.</p>
                </div>
            `);
        } finally {
            processing = false;
        }
    }

    function onScanSuccess(decodedText) {
        if (processing) return;

        // Extract token from URL (QR content is a URL like {APP_URL}/scan/{token})
        let token = decodedText.trim();

        // If it's a full URL, extract the {token} segment
        const match = token.match(/\/scan\/([A-Za-z0-9]+)\/?$/);
        if (match) {
            token = match[1];
        }

        submitToken(token);
    }

    function stopScanner() {
        if (html5Qr) {
            html5Qr.stop().then(() => {
                html5Qr.clear();
            }).catch(() => {});
            html5Qr = null;
        }
    }

    function startScanner() {
        if (!window.Html5Qrcode || typeof Html5Qrcode === 'undefined') {
            showResult(`
                <div class="rounded-lg bg-yellow-50 p-5 text-center ring-1 ring-yellow-200">
                    <p class="font-medium text-yellow-700">Kamera tidak tersedia. Gunakan form manual di bawah ini.</p>
                </div>
            `);
            return;
        }

        try {
            html5Qr = new Html5Qrcode(readerId);
            html5Qr.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                onScanSuccess,
                () => {}
            ).then(() => {
                if (startBtn) startBtn.classList.add('hidden');
            }).catch((err) => {
                showResult(`
                    <div class="rounded-lg bg-yellow-50 p-5 text-center ring-1 ring-yellow-200">
                        <p class="font-medium text-yellow-700">Tidak dapat mengakses kamera (${err}). Gunakan form manual di bawah.</p>
                    </div>
                `);
            });
        } catch (e) {
            showResult(`
                <div class="rounded-lg bg-yellow-50 p-5 text-center ring-1 ring-yellow-200">
                    <p class="font-medium text-yellow-700">Browser tidak mendukung pemindaian. Gunakan form manual di bawah.</p>
                </div>
            `);
        }
    }

    if (startBtn) {
        startBtn.addEventListener('click', startScanner);
    }

    if (manualForm) {
        manualForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const input = manualForm.querySelector('input[name="token"]');
            if (input && input.value.trim()) {
                submitToken(input.value.trim());
            }
        });
    }

    // Prefill manual token from the URL when provided
    const prefill = document.getElementById('manual-token');
    const urlToken = new URLSearchParams(window.location.search).get('token');

    // If a token is already known (direct /scan/{token} page), auto-submit it
    const autoToken = (prefill && prefill.value.trim()) ? prefill.value.trim() : urlToken;
    if (autoToken) {
        if (prefill) prefill.value = autoToken;
        submitToken(autoToken);
    }
})();
