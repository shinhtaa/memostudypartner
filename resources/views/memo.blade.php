@extends('layouts.panel')

@section('isi_halaman')
    @php
        $daftarBabLulus = $daftarBabLulus ?? collect();
        $fokusBab = $fokusBab ?? 'all';
        $pesanList = $pesanList ?? [];
        $fotoMemo = asset('asset_dasbor/assets/img/karakterai.png');
    @endphp

    <style>
        .memo-chat-card {
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            background: #212529;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: calc(100vh - 152px);
            min-height: 400px;
        }
        .memo-fokus-bar {
            background-color: #212529;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 12px 18px;
            color: #ffffff;
            flex-shrink: 0;
        }
        .memo-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .memo-fokus-kiri {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            flex: 1;
            min-width: 0;
        }
        .btn-back-modul {
            flex-shrink: 0;
        }
        .memo-chat-body {
            padding: 18px 20px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: #212529;
        }
        .memo-session-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 14px 0;
            text-align: center;
        }
        .memo-session-divider span {
            font-size: 0.74rem;
            color: rgba(255, 255, 255, 0.65);
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 999px;
            padding: 4px 12px;
        }
        .bubble-row {
            display: flex;
            flex-direction: column;
            margin-bottom: 12px;
        }
        .bubble-row.is-siswa {
            align-items: flex-end;
        }
        .bubble-row.is-memo {
            align-items: flex-start;
        }
        .memo-message-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            max-width: 84%;
        }
        .memo-avatar-bulat {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
            margin-top: 2px;
            background-color: #2c3035;
        }
        .memo-bubble-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: auto;
        }
        .memo-sender-name {
            font-size: 0.78rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 4px;
            padding-left: 2px;
        }
        .bubble-box {
            max-width: 78%;
            height: auto;
            border-radius: 14px;
            padding: 10px 14px;
            font-size: 0.92rem;
            line-height: 1.55;
            white-space: pre-line;
            word-break: break-word;
        }
        .memo-message-group .bubble-box {
            max-width: 100%;
        }
        .bubble-row.is-siswa .bubble-box {
            background-color: #ffffff;
            color: #212529;
            border-bottom-right-radius: 4px;
            font-weight: 500;
        }
        .bubble-row.is-memo .bubble-box {
            background-color: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-bottom-left-radius: 4px;
        }
        .memo-typing-bubble {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
        }
        .memo-typing-dots {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            height: 16px;
        }
        .memo-typing-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #f8fafc;
            animation: memoBlinkDot 1.3s infinite ease-in-out;
        }
        .memo-typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }
        .memo-typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }
        @keyframes memoBlinkDot {
            0%, 80%, 100% {
                opacity: 0.25;
                transform: translateY(0);
            }
            40% {
                opacity: 1;
                transform: translateY(-2px);
            }
        }
        .bubble-meta {
            font-size: 0.73rem;
            color: rgba(255, 255, 255, 0.55);
            margin-top: 3px;
            padding: 0 4px;
        }
        .memo-input-area {
            background-color: #212529;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 12px 18px;
            flex-shrink: 0;
        }
        .memo-input-area .form-control {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }
        .memo-input-area .form-control::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }
        .memo-input-area .form-control:focus {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.3);
            color: #ffffff;
            box-shadow: none;
        }
        .btn-mic-stt {
            width: 42px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            flex-shrink: 0;
        }
        .btn-mic-stt:hover {
            background-color: rgba(255, 255, 255, 0.16);
            border-color: rgba(255, 255, 255, 0.3);
        }
        .btn-mic-stt.is-listening {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }
        .btn-kirim-pesan {
            width: 42px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (min-width: 992px) {
            body.memo-halaman-aktif {
                overflow: hidden;
            }
        }
        @media (max-width: 767.98px) {
            .memo-chat-card {
                height: calc(100vh - 120px);
                min-height: 380px;
            }
            .bubble-box {
                max-width: 88%;
            }
        }
    </style>

    <!-- Kartu Chat & Pilihan Bab Lulus -->
    <div class="memo-chat-card mt-4 mb-4">
        <div class="memo-fokus-bar">
            <div class="memo-top-row">
                <div class="memo-fokus-kiri">
                     <a href="{{ route('home') }}"
                       class="btn btn-sm btn-outline-light fw-semibold px-3 py-1 rounded-3 btn-back-modul"
                       title="Kembali ke Modul">
                        <i class="fas fa-arrow-left me-1"></i> Kembali Ke Dasbor
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <button type="button"
                            id="btnEndChatMemo"
                            data-end-chat-url="{{ Route::has('memo.end-chat') ? route('memo.end-chat') : url('/memo/end-chat') }}"
                            data-progress-url="{{ Route::has('memo.progress') ? route('memo.progress') : url('/progress-memo') }}"
                            class="btn btn-sm btn-warning text-dark fw-semibold px-3 py-1 rounded-3"
                            title="Akhiri sesi chat dan lihat learning progress">
                        <i class="fas fa-flag-checkered me-1"></i> End Chat
                    </button>
                </div>
            </div>
        </div>

        <div class="memo-chat-body" id="memoChatBody" data-foto-memo="{{ $fotoMemo }}">
            @foreach ($pesanList as $pesan)
                @php
                    $tipePengirim = $pesan['pengirim'] ?? '';
                @endphp

                @if ($tipePengirim === 'separator')
                    <div class="memo-session-divider">
                        <span>{{ trim($pesan['teks'] ?? 'Sesi baru dimulai') }}</span>
                    </div>
                @else
                    @php
                        $isSiswa = $tipePengirim === 'siswa';
                    @endphp
                    <div class="bubble-row {{ $isSiswa ? 'is-siswa' : 'is-memo' }}">
                        @if ($isSiswa)
                            <div class="bubble-box">{{ trim($pesan['teks'] ?? '') }}</div>
                            <div class="bubble-meta">
                                Kamu
                                @if (!empty($pesan['label_bab']))
                                    • {{ $pesan['label_bab'] }}
                                @endif
                                • {{ $pesan['waktu'] ?? '' }}
                            </div>
                        @else
                            <div class="memo-message-group">
                                <img src="{{ $fotoMemo }}" alt="Memo" class="memo-avatar-bulat">
                                <div class="memo-bubble-col">
                                    <div class="memo-sender-name">Memo</div>
                                    <div class="bubble-box">{{ trim($pesan['teks'] ?? '') }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>

        <div class="memo-input-area">
            <form action="{{ Route::has('memo.kirim') ? route('memo.kirim') : url('/memo/kirim') }}" method="POST" class="d-flex align-items-center gap-2" id="memoChatForm">
                @csrf
                <input type="hidden" name="fokus_bab" value="{{ $fokusBab }}">
                <input type="text"
                       name="pesan"
                       id="memoPesanInput"
                       class="form-control rounded-3"
                       placeholder="Ajari Memo atau diskusikan materi bab yang sudah lulus..."
                       required
                       autocomplete="off">

                <button type="button"
                        id="btnMicStt"
                        class="btn-mic-stt"
                        title="Klik untuk mulai/berhenti rekam suara"
                        aria-label="Dikte suara">
                    <i class="fas fa-microphone" id="iconMicStt"></i>
                </button>

                <button type="submit"
                        id="btnKirimPesan"
                        class="btn btn-light text-dark btn-kirim-pesan"
                        title="Kirim pesan"
                        aria-label="Kirim pesan">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hentikan Sesi -->
    <div class="modal fade" id="konfirmasiEndChatModal" tabindex="-1" aria-labelledby="konfirmasiEndChatLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiEndChatLabel">Konfirmasi Hentikan Sesi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin menghentikan sesi mengajar ini?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinEndChat" class="btn btn-dark rounded-3 px-4">Ya, Hentikan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Sesi Mengajar Berhasil Dihentikan -->
    <div class="modal fade" id="sesiDihentikanModal" tabindex="-1" aria-labelledby="sesiDihentikanLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="sesiDihentikanLabel">Informasi Sesi</h5>
                    <button type="button" class="btn-close" id="btnCloseSesiDihentikan" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center" id="teksSesiDihentikanModal">
                    Sesi mengajar berhasil dihentikan
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" id="btnOkSesiDihentikan" class="btn btn-dark rounded-3 px-4">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.body.classList.add('memo-halaman-aktif');

            const chatBody = document.getElementById('memoChatBody');
            const fotoMemo = chatBody ? (chatBody.dataset.fotoMemo || '') : '';

            function scrollChatKeBawah() {
                if (chatBody) {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            }

            scrollChatKeBawah();

            function buatBubblePesan(pesanObj) {
                const isSiswa = pesanObj.pengirim === 'siswa';
                const row = document.createElement('div');
                row.className = 'bubble-row ' + (isSiswa ? 'is-siswa' : 'is-memo');

                if (isSiswa) {
                    const box = document.createElement('div');
                    box.className = 'bubble-box';
                    box.textContent = (pesanObj.teks || '').trim();
                    row.appendChild(box);

                    const meta = document.createElement('div');
                    meta.className = 'bubble-meta';
                    const babPart = pesanObj.label_bab ? ` • ${pesanObj.label_bab}` : '';
                    const waktuPart = pesanObj.waktu ? ` • ${pesanObj.waktu}` : '';
                    meta.textContent = `Kamu${babPart}${waktuPart}`;
                    row.appendChild(meta);
                } else {
                    const group = document.createElement('div');
                    group.className = 'memo-message-group';

                    const img = document.createElement('img');
                    img.src = fotoMemo;
                    img.alt = 'Memo';
                    img.className = 'memo-avatar-bulat';

                    const col = document.createElement('div');
                    col.className = 'memo-bubble-col';

                    const sender = document.createElement('div');
                    sender.className = 'memo-sender-name';
                    sender.textContent = 'Memo';

                    const box = document.createElement('div');
                    box.className = 'bubble-box';
                    box.textContent = (pesanObj.teks || '').trim();

                    col.appendChild(sender);
                    col.appendChild(box);
                    group.appendChild(img);
                    group.appendChild(col);
                    row.appendChild(group);
                }

                return row;
            }

            function buatIndikatorMengetik() {
                const row = document.createElement('div');
                row.className = 'bubble-row is-memo';
                row.id = 'memoTypingIndicator';

                const group = document.createElement('div');
                group.className = 'memo-message-group';

                const img = document.createElement('img');
                img.src = fotoMemo;
                img.alt = 'Memo';
                img.className = 'memo-avatar-bulat';

                const col = document.createElement('div');
                col.className = 'memo-bubble-col';

                const sender = document.createElement('div');
                sender.className = 'memo-sender-name';
                sender.textContent = 'Memo';

                const box = document.createElement('div');
                box.className = 'bubble-box memo-typing-bubble';

                const dots = document.createElement('span');
                dots.className = 'memo-typing-dots';
                dots.setAttribute('aria-label', 'Memo sedang mengetik');

                for (let i = 0; i < 3; i++) {
                    const dot = document.createElement('span');
                    dot.className = 'memo-typing-dot';
                    dots.appendChild(dot);
                }

                box.appendChild(dots);
                col.appendChild(sender);
                col.appendChild(box);
                group.appendChild(img);
                group.appendChild(col);
                row.appendChild(group);

                return row;
            }

            const formChat = document.getElementById('memoChatForm');
            const btnKirim = document.getElementById('btnKirimPesan');
            const inputPesan = document.getElementById('memoPesanInput');

            if (formChat && inputPesan && chatBody) {
                let sedangMengirim = false;

                formChat.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    if (sedangMengirim) return;

                    const teks = inputPesan.value.trim();
                    if (!teks) {
                        inputPesan.focus();
                        return;
                    }

                    sedangMengirim = true;
                    inputPesan.disabled = true;
                    if (btnKirim) btnKirim.disabled = true;

                    const jamSekarang = new Date().toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    });

                    const bubbleSiswa = buatBubblePesan({
                        pengirim: 'siswa',
                        teks: teks,
                        label_bab: '',
                        waktu: jamSekarang
                    });
                    chatBody.appendChild(bubbleSiswa);

                    const typingRow = buatIndikatorMengetik();
                    chatBody.appendChild(typingRow);
                    scrollChatKeBawah();

                    inputPesan.value = '';

                    const formData = new FormData(formChat);
                    formData.set('pesan', teks);

                    try {
                        const response = await fetch(formChat.action, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        typingRow.remove();

                        if (response.ok) {
                            const data = await response.json();
                            if (data && data.memo) {
                                chatBody.appendChild(buatBubblePesan(data.memo));
                            } else {
                                chatBody.appendChild(buatBubblePesan({
                                    pengirim: 'memo',
                                    teks: 'Balasan Memo diterima, silakan lanjutkan diskusi.',
                                    label_bab: '',
                                    waktu: jamSekarang
                                }));
                            }
                        } else {
                            chatBody.appendChild(buatBubblePesan({
                                pengirim: 'memo',
                                teks: 'Memo sedang kesulitan memproses pesan saat ini. Coba kirim ulang ya.',
                                label_bab: '',
                                waktu: jamSekarang
                            }));
                        }
                    } catch (err) {
                        typingRow.remove();
                        chatBody.appendChild(buatBubblePesan({
                            pengirim: 'memo',
                            teks: 'Koneksi ke server terganggu saat mengirim pesan. Coba kirim ulang ya.',
                            label_bab: '',
                            waktu: jamSekarang
                        }));
                    } finally {
                        sedangMengirim = false;
                        inputPesan.disabled = false;
                        if (btnKirim) btnKirim.disabled = false;
                        inputPesan.focus();
                        scrollChatKeBawah();
                    }
                });
            }

            const btnEndChat = document.getElementById('btnEndChatMemo');
            const btnYakinEndChat = document.getElementById('btnYakinEndChat');
            const btnOkSesiDihentikan = document.getElementById('btnOkSesiDihentikan');
            const btnCloseSesiDihentikan = document.getElementById('btnCloseSesiDihentikan');
            const teksSesiDihentikanModal = document.getElementById('teksSesiDihentikanModal');
            const konfirmasiModalEl = document.getElementById('konfirmasiEndChatModal');
            const sesiDihentikanModalEl = document.getElementById('sesiDihentikanModal');
            const csrfToken = document.querySelector('#memoChatForm input[name="_token"]')?.value || '';

            const konfirmasiModal = (konfirmasiModalEl && typeof bootstrap !== 'undefined')
                ? bootstrap.Modal.getOrCreateInstance(konfirmasiModalEl)
                : null;
            const sesiDihentikanModal = (sesiDihentikanModalEl && typeof bootstrap !== 'undefined')
                ? bootstrap.Modal.getOrCreateInstance(sesiDihentikanModalEl)
                : null;

            if (btnEndChat && btnYakinEndChat) {
                const endChatUrl = btnEndChat.dataset.endChatUrl || '';
                const fallbackProgressUrl = btnEndChat.dataset.progressUrl || '';
                let sedangMengakhiri = false;
                let suksesDihentikan = false;
                let tujuanRedirect = fallbackProgressUrl;

                btnEndChat.addEventListener('click', function () {
                    if (sedangMengakhiri || !endChatUrl) return;
                    if (konfirmasiModal) {
                        konfirmasiModal.show();
                    }
                });

                btnYakinEndChat.addEventListener('click', async function () {
                    if (sedangMengakhiri || !endChatUrl) return;

                    sedangMengakhiri = true;
                    suksesDihentikan = false;
                    btnYakinEndChat.disabled = true;
                    btnEndChat.disabled = true;
                    if (inputPesan) inputPesan.disabled = true;
                    if (btnKirim) btnKirim.disabled = true;

                    if (konfirmasiModal) {
                        konfirmasiModal.hide();
                    }

                    const typingRow = buatIndikatorMengetik();
                    if (chatBody) {
                        chatBody.appendChild(typingRow);
                        scrollChatKeBawah();
                    }

                    try {
                        const response = await fetch(endChatUrl, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json().catch(function () { return {}; });
                        typingRow.remove();

                        if (response.ok && data && data.ok) {
                            suksesDihentikan = true;
                            tujuanRedirect = data.redirect_url || fallbackProgressUrl;
                            if (teksSesiDihentikanModal) {
                                teksSesiDihentikanModal.textContent = 'Sesi mengajar berhasil dihentikan';
                            }
                            if (sesiDihentikanModal) {
                                sesiDihentikanModal.show();
                                return;
                            }
                            if (tujuanRedirect) {
                                window.location.href = tujuanRedirect;
                                return;
                            }
                        } else if (data && data.message && teksSesiDihentikanModal && sesiDihentikanModal) {
                            teksSesiDihentikanModal.textContent = data.message;
                            sesiDihentikanModal.show();
                        }
                    } catch (err) {
                        typingRow.remove();
                        if (teksSesiDihentikanModal && sesiDihentikanModal) {
                            teksSesiDihentikanModal.textContent = 'Gagal menghentikan sesi. Coba klik End Chat sekali lagi ya.';
                            sesiDihentikanModal.show();
                        }
                    }

                    sedangMengakhiri = false;
                    btnYakinEndChat.disabled = false;
                    btnEndChat.disabled = false;
                    if (inputPesan) inputPesan.disabled = false;
                    if (btnKirim) btnKirim.disabled = false;
                });

                function tanganiTutupModalInfo() {
                    if (sesiDihentikanModal) {
                        sesiDihentikanModal.hide();
                    }
                    if (suksesDihentikan && tujuanRedirect) {
                        window.location.href = tujuanRedirect;
                    }
                }

                if (btnOkSesiDihentikan) {
                    btnOkSesiDihentikan.addEventListener('click', tanganiTutupModalInfo);
                }

                if (btnCloseSesiDihentikan) {
                    btnCloseSesiDihentikan.addEventListener('click', tanganiTutupModalInfo);
                }
            }

            const btnMic = document.getElementById('btnMicStt');
            const iconMic = document.getElementById('iconMicStt');

            if (!btnMic || !inputPesan) return;

            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const isSecureOrigin = window.isSecureContext ||
                ['localhost', '127.0.0.1'].includes(window.location.hostname);

            if (!SpeechRecognition || !isSecureOrigin) {
                btnMic.disabled = true;
                btnMic.title = 'Voice-to-text butuh browser pendukung & HTTPS/localhost';
                return;
            }

            const recognition = new SpeechRecognition();
            recognition.lang = 'id-ID';
            recognition.interimResults = true;
            recognition.continuous = false;
            recognition.maxAlternatives = 1;

            let micDiinginkanAktif = false;
            let sedangBerjalan = false;
            let teksAwal = '';
            let finalAccumulated = '';
            let restartTimer = null;
            let errorStreak = 0;

            function bersihkanTimer() {
                if (restartTimer) {
                    clearTimeout(restartTimer);
                    restartTimer = null;
                }
            }

            function renderTombolMic() {
                btnMic.classList.toggle('is-listening', micDiinginkanAktif);
                if (iconMic) {
                    iconMic.className = micDiinginkanAktif ? 'fas fa-stop' : 'fas fa-microphone';
                }
            }

            function matikanMicTotal() {
                micDiinginkanAktif = false;
                sedangBerjalan = false;
                bersihkanTimer();
                renderTombolMic();
                try {
                    recognition.abort();
                } catch (err) {}
            }

            function mulaiPutaranRecognition() {
                if (!micDiinginkanAktif || sedangBerjalan) return;
                bersihkanTimer();
                try {
                    recognition.start();
                } catch (err) {
                    restartTimer = setTimeout(function () {
                        if (micDiinginkanAktif && !sedangBerjalan) {
                            try { recognition.start(); } catch (e) {}
                        }
                    }, 400);
                }
            }

            btnMic.addEventListener('click', function () {
                if (micDiinginkanAktif) {
                    matikanMicTotal();
                    if (inputPesan.value.trim().length > 0) {
                        inputPesan.focus();
                    }
                    return;
                }

                errorStreak = 0;
                teksAwal = inputPesan.value.trim();
                finalAccumulated = '';
                micDiinginkanAktif = true;
                renderTombolMic();
                mulaiPutaranRecognition();
            });

            if (formChat) {
                formChat.addEventListener('submit', function () {
                    if (micDiinginkanAktif) {
                        matikanMicTotal();
                    }
                });
            }

            recognition.onstart = function () {
                sedangBerjalan = true;
                errorStreak = 0;
                renderTombolMic();
            };

            recognition.onresult = function (event) {
                let finalSegment = '';
                let interimSegment = '';

                for (let i = event.resultIndex; i < event.results.length; i++) {
                    const transcript = event.results[i][0].transcript;
                    if (event.results[i].isFinal) {
                        finalSegment += transcript + ' ';
                    } else {
                        interimSegment += transcript;
                    }
                }

                if (finalSegment.trim()) {
                    finalAccumulated = `${finalAccumulated} ${finalSegment.trim()}`.trim();
                }

                const gabungan = `${finalAccumulated} ${interimSegment}`.replace(/\s+/g, ' ').trim();
                if (gabungan) {
                    inputPesan.value = teksAwal ? `${teksAwal} ${gabungan}` : gabungan;
                }
            };

            recognition.onerror = function (event) {
                sedangBerjalan = false;
                const kode = event.error || '';

                if (kode === 'not-allowed' || kode === 'service-not-allowed' || kode === 'audio-capture') {
                    matikanMicTotal();
                    alert(kode === 'audio-capture'
                        ? 'Mikrofon tidak terdeteksi di perangkat.'
                        : 'Izin mikrofon diblokir di browser. Aktifkan izin mic di ikon gembok/alamat URL.');
                    return;
                }

                if (kode === 'network') {
                    errorStreak += 1;
                    if (errorStreak >= 2) {
                        matikanMicTotal();
                        alert('Layanan speech-to-text Chrome/Edge gagal terhubung ke jaringan. Pakai ketik/copy-paste dulu ya.');
                    }
                }
            };

            recognition.onend = function () {
                sedangBerjalan = false;
                if (!micDiinginkanAktif) {
                    renderTombolMic();
                    return;
                }

                restartTimer = setTimeout(function () {
                    mulaiPutaranRecognition();
                }, 250);
            };
        });
    </script>
@endsection