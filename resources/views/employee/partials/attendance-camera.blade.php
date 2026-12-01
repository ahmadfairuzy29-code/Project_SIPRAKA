@php
    $isCheckIn = ($mode === 'check-in');
    $titleText = $isCheckIn ? 'Absen Masuk' : 'Absen Pulang';
@endphp

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="/employee/home" class="btn btn-light border btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">{{ $titleText }}</h5>
</div>

<!-- Kartu Jam & Tanggal -->
<div class="emp-card p-3 mb-3 text-center">
    <div class="fw-bold" style="font-size:1.75rem;color:#2563EB;" id="attClock">--:--:--</div>
    <div class="small fw-medium text-dark" id="attDate">-</div>
    <div class="text-muted mt-1" style="font-size:0.78rem;" id="attRuleText">Memuat aturan jam kerja...</div>
</div>

<!-- Kartu Peta Lokasi & Validasi Radius GPS (3 State Sesuai Figma) -->
<div class="emp-card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-bold small"><i class="bi bi-geo-alt-fill text-primary me-1"></i>Peta Lokasi</span>
        <button type="button" class="btn btn-light border btn-sm py-0 px-2" style="font-size:0.74rem;" onclick="detectLocation()">
            <i class="bi bi-crosshair me-1"></i>Perbarui GPS
        </button>
    </div>

    <div id="gpsBox" class="p-3 rounded-3 bg-light small">
        <div class="d-flex justify-content-between align-items-center gap-2">
            <div>
                <div class="fw-semibold text-dark" id="gpsOfficeText">Memuat lokasi kantor...</div>
                <div class="text-muted" style="font-size:0.76rem;" id="gpsCoordText">Mengunci koordinat GPS perangkat...</div>
            </div>
            <span id="gpsStatusBadge" class="pill-badge pill-belum">Mencari...</span>
        </div>
    </div>

    <div id="gpsHelpBox" class="alert alert-warning small py-2 mt-2 mb-0 d-none">
        <strong><i class="bi bi-exclamation-triangle me-1"></i>Panduan GPS:</strong>
        <span id="gpsHelpMsg">Aktifkan layanan Lokasi (GPS) pada perangkat dan klik ikon gembok di bilah alamat browser untuk mengizinkan Lokasi.</span>
    </div>
</div>

<!-- Kartu Kamera Selfie HTML5 -->
<div class="emp-card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-bold small"><i class="bi bi-camera-fill text-primary me-1"></i>Kamera Selfie</span>
        <button type="button" id="btnRetake" class="btn btn-outline-secondary btn-sm py-0 px-2 d-none" style="font-size:0.74rem;" onclick="retakePhoto()">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Ulangi Foto
        </button>
    </div>

    <div id="cameraErrorBox" class="alert alert-danger small py-3 text-center d-none mb-0">
        <i class="bi bi-camera-video-off fs-3 d-block mb-1"></i>
        <div class="fw-bold mb-1">Akses Kamera Ditolak / Tidak Tersedia</div>
        <div id="cameraErrorMsg" class="mb-2">Izinkan akses kamera pada ikon gembok di bilah alamat browser Anda.</div>
        <button type="button" class="btn btn-danger btn-sm" onclick="startCamera()">Coba Aktifkan Kamera</button>
    </div>

    <div id="cameraWrapper" class="position-relative rounded-3 overflow-hidden bg-dark" style="aspect-ratio: 4/3;">
        <video id="cameraVideo" autoplay playsinline muted class="w-100 h-100 object-fit-cover" style="transform:scaleX(-1);"></video>
        <img id="photoPreview" src="" alt="Preview Selfie" class="w-100 h-100 object-fit-cover d-none">
        <div id="faceGuide" class="position-absolute top-50 start-50 translate-middle border border-2 border-white rounded-circle opacity-50" style="width:155px;height:185px;pointer-events:none;"></div>
        <canvas id="cameraCanvas" class="d-none"></canvas>
    </div>
    <div class="text-center text-muted mt-2" style="font-size:0.78rem;" id="cameraCaption">Posisikan wajah anda di dalam bingkai.</div>
</div>

<!-- Tombol Aksi -->
<div class="d-grid gap-2">
    <button type="button" id="btnCapture" class="btn btn-outline-primary py-2 fw-semibold" style="border-radius:0.65rem;" onclick="captureSelfie()" disabled>
        <i class="bi bi-camera me-1"></i>Ambil Foto Selfie
    </button>
    <button type="button" id="btnSubmitAttendance" class="btn btn-primary py-2" onclick="submitAttendance()" disabled>
        <i class="bi bi-check-circle me-1"></i>{{ $titleText }}
    </button>
</div>

@push('scripts')
<script>
    const attMode = @json($mode);
    const isCheckIn = attMode === 'check-in';
    let officeSetting = null;
    let userCoords = null;
    let currentDistance = null;
    let capturedBlob = null;
    let mediaStream = null;
    let cameraReady = false;
    let gpsValid = false;

    function tickClock() {
        const now = new Date();
        document.getElementById('attClock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        document.getElementById('attDate').textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
    }
    setInterval(tickClock, 1000);
    tickClock();

    function haversineMeter(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const toRad = d => (d * Math.PI) / 180;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
        return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    }

    function updateButtonsState() {
        const online = navigator.onLine;
        document.getElementById('btnCapture').disabled = !(online && cameraReady && !capturedBlob);
        document.getElementById('btnSubmitAttendance').disabled = !(online && gpsValid && capturedBlob);
    }

    window.onNetworkStatusChange = () => updateButtonsState();

    function stopCamera() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(t => t.stop());
            mediaStream = null;
        }
    }
    window.addEventListener('beforeunload', stopCamera);

    async function startCamera() {
        stopCamera();
        cameraReady = false;
        document.getElementById('cameraErrorBox').classList.add('d-none');
        document.getElementById('cameraWrapper').classList.remove('d-none');
        try {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error('Browser tidak mendukung akses kamera HTML5.');
            }
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false
            });
            const video = document.getElementById('cameraVideo');
            video.srcObject = mediaStream;
            video.onloadedmetadata = () => {
                cameraReady = true;
                updateButtonsState();
            };
        } catch (err) {
            cameraReady = false;
            document.getElementById('cameraWrapper').classList.add('d-none');
            document.getElementById('cameraErrorBox').classList.remove('d-none');
            document.getElementById('cameraErrorMsg').textContent = err.name === 'NotAllowedError'
                ? 'Izin kamera ditolak. Klik ikon gembok di bilah alamat browser lalu pilih Izinkan Kamera.'
                : (err.message || 'Kamera tidak ditemukan atau sedang digunakan aplikasi lain.');
            updateButtonsState();
        }
    }

    function detectLocation() {
        gpsValid = false;
        userCoords = null;
        currentDistance = null;
        document.getElementById('gpsHelpBox').classList.add('d-none');
        document.getElementById('gpsStatusBadge').className = 'pill-badge pill-belum';
        document.getElementById('gpsStatusBadge').textContent = 'Mencari GPS...';
        updateButtonsState();

        if (!navigator.geolocation) {
            document.getElementById('gpsOfficeText').textContent = 'GPS tidak didukung';
            document.getElementById('gpsStatusBadge').className = 'pill-badge pill-alfa';
            document.getElementById('gpsStatusBadge').textContent = 'GPS tidak aktif';
            document.getElementById('gpsHelpBox').classList.remove('d-none');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                userCoords = {
                    lat: pos.coords.latitude,
                    lng: pos.coords.longitude
                };
                document.getElementById('gpsCoordText').textContent =
                    `${userCoords.lat.toFixed(6)}, ${userCoords.lng.toFixed(6)}`;

                if (officeSetting) {
                    const dist = haversineMeter(userCoords.lat, userCoords.lng, Number(officeSetting.latitude), Number(officeSetting.longitude));
                    currentDistance = dist;
                    const maxRad = Number(officeSetting.radius_meter);
                    document.getElementById('gpsOfficeText').textContent = `${officeSetting.nama_kantor} · Radius ${maxRad} m`;

                    if (dist <= maxRad) {
                        gpsValid = true;
                        document.getElementById('gpsStatusBadge').className = 'pill-badge pill-hadir';
                        document.getElementById('gpsStatusBadge').textContent = `Di dalam radius ${dist} m`;
                    } else {
                        gpsValid = false;
                        document.getElementById('gpsStatusBadge').className = 'pill-badge pill-alfa';
                        document.getElementById('gpsStatusBadge').textContent = `Di luar radius ${dist} m`;
                        document.getElementById('gpsHelpMsg').textContent =
                            `Jarak Anda ${dist} m dari ${officeSetting.nama_kantor} (maksimal ${maxRad} m). Mendekatlah ke area kantor lalu klik Perbarui GPS.`;
                        document.getElementById('gpsHelpBox').classList.remove('d-none');
                    }
                } else {
                    gpsValid = true;
                    document.getElementById('gpsStatusBadge').className = 'pill-badge pill-hadir';
                    document.getElementById('gpsStatusBadge').textContent = 'GPS Terkunci';
                }
                updateButtonsState();
            },
            (err) => {
                gpsValid = false;
                document.getElementById('gpsOfficeText').textContent = 'GPS belum aktif';
                document.getElementById('gpsStatusBadge').className = 'pill-badge pill-alfa';
                document.getElementById('gpsStatusBadge').textContent = err.code === 1 ? 'Izin ditolak' : 'GPS belum aktif';
                document.getElementById('gpsHelpMsg').textContent = err.code === 1
                    ? 'Izin lokasi ditolak di browser. Klik ikon gembok pada bilah alamat, izinkan Lokasi, lalu klik Perbarui GPS.'
                    : 'Sinyal GPS mati atau tidak tersedia. Aktifkan Layanan Lokasi (GPS) di pengaturan perangkat lalu coba lagi.';
                document.getElementById('gpsHelpBox').classList.remove('d-none');
                updateButtonsState();
            },
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 }
        );
    }

    function captureSelfie() {
        const video = document.getElementById('cameraVideo');
        const canvas = document.getElementById('cameraCanvas');
        if (!video.videoWidth) return;

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob((blob) => {
            if (!blob) return;
            capturedBlob = blob;
            const preview = document.getElementById('photoPreview');
            preview.src = URL.createObjectURL(blob);
            preview.classList.remove('d-none');
            video.classList.add('d-none');
            document.getElementById('faceGuide').classList.add('d-none');
            document.getElementById('btnRetake').classList.remove('d-none');
            document.getElementById('btnCapture').classList.add('d-none');
            document.getElementById('cameraCaption').textContent = 'Foto selfie siap dikirim.';
            updateButtonsState();
        }, 'image/jpeg', 0.85);
    }

    function retakePhoto() {
        capturedBlob = null;
        document.getElementById('photoPreview').classList.add('d-none');
        document.getElementById('cameraVideo').classList.remove('d-none');
        document.getElementById('faceGuide').classList.remove('d-none');
        document.getElementById('btnRetake').classList.add('d-none');
        document.getElementById('btnCapture').classList.remove('d-none');
        document.getElementById('cameraCaption').textContent = 'Posisikan wajah anda di dalam bingkai.';
        updateButtonsState();
    }

    async function submitAttendance() {
        if (!userCoords || !capturedBlob) return;
        const btn = document.getElementById('btnSubmitAttendance');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...';

        const fd = new FormData();
        const endpoint = isCheckIn ? '/api/attendance/check-in' : '/api/attendance/check-out';
        if (isCheckIn) {
            fd.append('lat_masuk', userCoords.lat.toFixed(8));
            fd.append('long_masuk', userCoords.lng.toFixed(8));
            fd.append('foto_masuk', capturedBlob, `selfie_masuk_${Date.now()}.jpg`);
        } else {
            fd.append('lat_pulang', userCoords.lat.toFixed(8));
            fd.append('long_pulang', userCoords.lng.toFixed(8));
            fd.append('foto_pulang', capturedBlob, `selfie_pulang_${Date.now()}.jpg`);
        }

        try {
            const res = await window.siprakaFetch(endpoint, { method: 'POST', body: fd });
            stopCamera();
            sessionStorage.setItem('sipraka_attendance_result', JSON.stringify({
                success: true,
                mode: attMode,
                message: res.message,
                attendance: res.data?.attendance || {},
                jarak_meter: res.data?.jarak_meter ?? currentDistance,
                nama_kantor: officeSetting?.nama_kantor || 'Kantor Pusat'
            }));
            window.location.href = '/employee/attendance-result';
        } catch (err) {
            stopCamera();
            sessionStorage.setItem('sipraka_attendance_result', JSON.stringify({
                success: false,
                mode: attMode,
                message: err.message,
                nama_kantor: officeSetting?.nama_kantor || 'Kantor Pusat'
            }));
            window.location.href = '/employee/attendance-result';
        }
    }

    window.initEmployeePage = async function() {
        try {
            const res = await window.siprakaFetch('/api/attendance/today');
            officeSetting = res?.data?.office_setting || null;
            if (officeSetting) {
                document.getElementById('attRuleText').textContent = isCheckIn
                    ? `Masuk ${formatTimeShort(officeSetting.jam_masuk)} · Batas terlambat ${formatTimeShort(officeSetting.batas_terlambat)}`
                    : `Jam pulang mulai ${formatTimeShort(officeSetting.jam_pulang)}`;
                document.getElementById('gpsOfficeText').textContent = `${officeSetting.nama_kantor} · Radius ${officeSetting.radius_meter} m`;
            }
        } catch (e) {}
        detectLocation();
        startCamera();
    };
</script>
@endpush