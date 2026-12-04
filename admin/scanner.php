
<?php

require '../config.php';
require '../includes/functions.php';

$admin = require_admin($pdo);

$page_title = 'QR Attendance Scanner';
$asset_prefix = '../';
$nav_user = $admin;
$logout_link = '../logout.php';
$home_link = 'dashboard.php';

require '../includes/header.php';

?>

<div class="card">

    <h1>QR Attendance Scanner</h1>

    <div class="actions" style="margin-bottom:20px;">

        <a href="dashboard.php" class="btn secondary">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>

    </div>

    <p class="muted">
        Scan the student's personal QR code to record attendance.
    </p>

    <div id="reader"></div>

    <div id="scan-result" class="scan-result">
        Waiting for QR code scan...
    </div>

</div>

<!-- SUCCESS POPUP -->
<div id="successModal" class="success-modal">

    <div class="success-box">

        <button
            type="button"
            class="success-close"
            onclick="closeSuccessModal()"
        >
            &times;
        </button>

        <div class="success-icon">
            <svg viewBox="0 0 100 100">
                <circle
                    cx="50"
                    cy="50"
                    r="45"
                    fill="none"
                    stroke="#16a36a"
                    stroke-width="7"
                />

                <path
                    d="M28 51 L43 66 L73 35"
                    fill="none"
                    stroke="#16a36a"
                    stroke-width="8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="success-check"
                />
            </svg>
        </div>

        <h2>Attendance Successful!</h2>

        <p id="successMessage">
            Attendance recorded successfully.
        </p>

        <div class="success-details">

            <p>
                <strong>Student Name:</strong>
                <span id="successName">—</span>
            </p>

            <p>
                <strong>Student ID:</strong>
                <span id="successStudentId">—</span>
            </p>

            <p>
                <strong>Time In:</strong>
                <span id="successTime">—</span>
            </p>

            <p>
                <strong>Status:</strong>
                <span id="successStatus" class="success-status">
                    Present
                </span>
            </p>

        </div>

        <button
            type="button"
            class="success-button"
            onclick="closeSuccessModal()"
        >
            Continue Scanning
        </button>

    </div>

</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>

const resultBox = document.getElementById('scan-result');

let scanner = null;
let isProcessing = false;

async function onScanSuccess(decodedText) {

    if (isProcessing) {
        return;
    }

    isProcessing = true;

    resultBox.innerHTML = 'Processing attendance...';

    try {

        const response = await fetch('scan_attendance.php', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json'
            },

            body: JSON.stringify({
                qr: decodedText
            })

        });

        const data = await response.json();

        if (data.ok) {

            showSuccessPopup(data);

            resultBox.innerHTML =
                '<span style="color:green;">Attendance recorded successfully.</span>';

        } else {

            resultBox.innerHTML =
                '<span style="color:red;">' +
                escapeHtml(data.message || 'Attendance could not be recorded.') +
                '</span>';

            // Allow scanning again
            setTimeout(() => {
                isProcessing = false;
            }, 2000);

        }

    } catch (error) {

        resultBox.innerHTML =
            '<span style="color:red;">Unable to connect to the server.</span>';

        isProcessing = false;

    }

}

function escapeHtml(value) {

    const div = document.createElement('div');

    div.textContent = String(value ?? '');

    return div.innerHTML;

}

function showSuccessPopup(data) {

    document.getElementById('successName').textContent =
        data.student_name || 'Student';

    document.getElementById('successStudentId').textContent =
        data.student_id || '—';

    document.getElementById('successTime').textContent =
        data.time_in || new Date().toLocaleTimeString();

    document.getElementById('successStatus').textContent =
        data.status || 'Present';

    document.getElementById('successMessage').textContent =
        data.message || 'Attendance recorded successfully.';

    document.getElementById('successModal').classList.add('show');

}

function closeSuccessModal() {

    document.getElementById('successModal').classList.remove('show');

    isProcessing = false;

    resultBox.textContent = 'Ready for the next student...';

}

async function startScanner() {

    scanner = new Html5Qrcode('reader');

    try {

        await scanner.start(

            { facingMode: 'environment' },

            {
                fps: 10,
                qrbox: {
                    width: 230,
                    height: 230
                }
            },

            onScanSuccess

        );

    } catch (error) {

        resultBox.textContent =
            'Unable to access the camera. Please check camera permissions.';

    }

}

startScanner();

</script>

<?php require '../includes/footer.php'; ?>
