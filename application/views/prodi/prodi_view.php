<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Program Studi - Ruli Kurniawan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --neon-pink: #ff00ff;
            --neon-blue: #00ffff;
            --neon-purple: #9d00ff;
            --neon-green: #00ff00;
            --dark-bg: #0a0a12;
            --darker-bg: #050508;
            --grid-color: rgba(0, 255, 255, 0.1);
        }

        body {
            background: #000000;
            color: #e0e0ff;
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 0.5px;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Background grid effect */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -2;
        }

        /* Animated scanline effect */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(to bottom, transparent, var(--neon-blue), transparent);
            box-shadow: 0 0 15px var(--neon-blue);
            animation: scanline 3s linear infinite;
            z-index: -1;
        }

        @keyframes scanline {
            0% {
                top: 0;
            }

            100% {
                top: 100%;
            }
        }

        h1,
        h2,
        h5 {
            font-family: 'Orbitron', sans-serif;
            text-shadow: 0 0 10px var(--neon-pink), 0 0 20px var(--neon-blue);
        }

        .glitch {
            position: relative;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            left: 2px;
            text-shadow: -2px 0 var(--neon-green);
            clip: rect(44px, 450px, 56px, 0);
            animation: glitch-anim 5s infinite linear alternate-reverse;
        }

        .glitch::after {
            left: -2px;
            text-shadow: -2px 0 var(--neon-pink);
            clip: rect(44px, 450px, 56px, 0);
            animation: glitch-anim2 5s infinite linear alternate-reverse;
        }

        @keyframes glitch-anim {
            0% {
                clip: rect(42px, 9999px, 44px, 0);
            }

            5% {
                clip: rect(12px, 9999px, 59px, 0);
            }

            10% {
                clip: rect(48px, 9999px, 29px, 0);
            }

            15% {
                clip: rect(42px, 9999px, 73px, 0);
            }

            20% {
                clip: rect(63px, 9999px, 27px, 0);
            }

            100% {
                clip: rect(4px, 9999px, 91px, 0);
            }
        }

        @keyframes glitch-anim2 {
            0% {
                clip: rect(65px, 9999px, 100px, 0);
            }

            5% {
                clip: rect(52px, 9999px, 74px, 0);
            }

            10% {
                clip: rect(79px, 9999px, 85px, 0);
            }

            15% {
                clip: rect(75px, 9999px, 5px, 0);
            }

            20% {
                clip: rect(67px, 9999px, 61px, 0);
            }

            100% {
                clip: rect(38px, 9999px, 49px, 0);
            }
        }

        .card {
            background: #000000;
            border: 1px solid var(--neon-pink);
            border-radius: 5px;
            box-shadow:
                0 0 20px var(--neon-pink),
                inset 0 0 20px rgba(255, 0, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Corner accents */
        .card::before,
        .card::after {
            content: '';
            position: absolute;
            width: 15px;
            height: 15px;
            border: 2px solid var(--neon-blue);
            z-index: 1;
        }

        .card::before {
            top: 10px;
            left: 10px;
            border-right: none;
            border-bottom: none;
        }

        .card::after {
            bottom: 10px;
            right: 10px;
            border-left: none;
            border-top: none;
        }

        .card-header {
            background: linear-gradient(90deg, var(--neon-purple), var(--neon-pink));
            border-bottom: 1px solid var(--neon-blue);
            color: #000;
            font-weight: 700;
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), transparent);
            box-shadow: 0 0 10px var(--neon-blue);
        }

        .table {
            color: #fff;
            margin-bottom: 0;
            background: #000000 !important;
        }

        .table-bordered {
            border: 1px solid var(--neon-blue) !important;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid rgba(0, 255, 255, 0.3) !important;
        }

        thead {
            background: linear-gradient(90deg, var(--neon-purple), var(--neon-pink));
            color: #000;
            text-transform: uppercase;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        thead th {
            border-bottom: 2px solid var(--neon-blue) !important;
            padding: 15px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--neon-purple), var(--neon-pink)) !important;
        }

        tbody tr {
            background-color: rgba(0, 0, 0, 0.9) !important;
            transition: all 0.3s ease-in-out;
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
        }

        tbody tr:hover {
            background-color: rgba(0, 255, 255, 0.15) !important;
            box-shadow: 0 0 15px var(--neon-blue);
            transform: translateX(5px);
        }

        tbody td {
            padding: 15px;
            border-color: rgba(0, 255, 255, 0.1) !important;
            font-weight: 500;
            position: relative;
            background: #000000 !important;
        }

        /* Data stream effect on hover */
        tbody tr:hover td::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.2), transparent);
            animation: data-stream 1.5s ease;
        }

        @keyframes data-stream {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        footer {
            margin-top: 40px;
            text-shadow: 0 0 10px var(--neon-blue);
            font-size: 14px;
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        .terminal-text {
            color: var(--neon-green);
            font-family: 'Courier New', monospace;
            font-size: 12px;
            text-align: center;
            margin-top: 10px;
            opacity: 0.7;
            text-shadow: 0 0 5px var(--neon-green);
            animation: blink 1s step-end infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 0.7;
            }

            50% {
                opacity: 0.3;
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 255, 255, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(0, 255, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(0, 255, 255, 0);
            }
        }

        .data-count {
            background: linear-gradient(45deg, var(--neon-purple), var(--neon-pink));
            color: #000;
            padding: 5px 15px;
            border-radius: 20px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 15px;
            box-shadow: 0 0 10px var(--neon-pink);
        }

        /* Custom button styles */
        .btn-cyber {
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            border: none;
            border-radius: 3px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .btn-cyber-add {
            background: linear-gradient(45deg, var(--neon-green), #00cc00);
            color: #000;
            box-shadow: 0 0 10px var(--neon-green);
            padding: 12px 25px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .btn-cyber-add:hover {
            background: linear-gradient(45deg, #00ff00, var(--neon-green));
            box-shadow: 0 0 20px var(--neon-green);
            transform: translateY(-3px);
        }

        .btn-cyber-edit {
            background: linear-gradient(45deg, var(--neon-blue), #0080ff);
            color: #000;
            box-shadow: 0 0 10px var(--neon-blue);
        }

        .btn-cyber-edit:hover {
            background: linear-gradient(45deg, #00ccff, var(--neon-blue));
            box-shadow: 0 0 20px var(--neon-blue);
            transform: translateY(-2px);
        }

        .btn-cyber-delete {
            background: linear-gradient(45deg, #ff0066, var(--neon-pink));
            color: #000;
            box-shadow: 0 0 10px var(--neon-pink);
        }

        .btn-cyber-delete:hover {
            background: linear-gradient(45deg, var(--neon-pink), #ff0066);
            box-shadow: 0 0 20px var(--neon-pink);
            transform: translateY(-2px);
        }

        /* Button shine effect */
        .btn-cyber::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-cyber:hover::before {
            left: 100%;
        }

        /* Custom modal styles for cyberpunk theme */
        .modal-cyber {
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
        }

        .modal-cyber .modal-content {
            background: #000;
            border: 1px solid var(--neon-blue);
            border-radius: 5px;
            box-shadow: 0 0 30px var(--neon-blue);
            color: #fff;
        }

        .modal-cyber .modal-header {
            background: linear-gradient(90deg, var(--neon-purple), var(--neon-pink));
            border-bottom: 1px solid var(--neon-blue);
            color: #000;
            font-family: 'Orbitron', sans-serif;
        }

        .modal-cyber .modal-footer {
            border-top: 1px solid var(--neon-blue);
        }

        /* Alert styles */
        .alert-success {
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid var(--neon-green);
            color: #99ff99;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 500;
            border-radius: 3px;
            box-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        }

        .alert-danger {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff0066;
            color: #ff99cc;
            font-family: 'Rajdhani', sans-serif;
            font-weight: 500;
            border-radius: 3px;
            box-shadow: 0 0 10px rgba(255, 0, 102, 0.5);
        }

        /* Custom text colors */
        .text-info {
            color: var(--neon-blue) !important;
            text-shadow: 0 0 5px var(--neon-blue);
        }

        .text-warning {
            color: var(--neon-green) !important;
            text-shadow: 0 0 5px var(--neon-green);
        }

        .fw-bold {
            color: #ffffff !important;
            text-shadow: 0 0 5px #ffffff;
        }

        /* Header section with button - IMPROVED */
        .header-section {
            position: relative;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-text {
            flex: 1;
            min-width: 300px;
        }

        .add-btn-container {
            flex-shrink: 0;
        }

        /* Responsive adjustments - IMPROVED */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            h1 {
                font-size: 24px;
            }

            thead th,
            tbody td {
                padding: 10px 5px;
                font-size: 14px;
            }

            .btn-cyber {
                font-size: 12px;
                padding: 5px 10px;
            }

            .btn-cyber-add {
                padding: 10px 20px;
                font-size: 14px;
                margin-bottom: 0;
                width: 100%;
                max-width: 250px;
            }

            .header-section {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .add-btn-container {
                width: 100%;
                display: flex;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .header-section {
                margin-bottom: 20px;
            }

            .btn-cyber-add {
                font-size: 13px;
                padding: 8px 16px;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="header-section">
            <div class="header-text text-center text-md-start">
                <h1 class="fw-bold glitch" data-text="DATA PROGRAM STUDI">DATA PROGRAM STUDI</h1>
                <h5 class="mt-3">Ruli Kurniawan - 2310020097</h5>
                <div class="terminal-text mt-2">SYSTEM STATUS: ONLINE | DATA STREAM ACTIVE</div>
            </div>

            <!-- Tombol Tambah Data - IMPROVED -->
            <div class="add-btn-container">
                <a href="<?= site_url('prodi/tambah') ?>" class="btn btn-cyber btn-cyber-add">
                    ➕ TAMBAH PROGRAM STUDI
                </a>
            </div>
        </div>

        <!-- Flash Message -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success text-center"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger text-center"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <div class="card pulse">
            <div class="card-header text-center">
                <h5 class="mb-0">📡 DATA STREAM: PROGRAM STUDI</h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <span class="data-count">TOTAL RECORDS: <?php echo count($prodi); ?></span>
                </div>
                <table class="table table-bordered align-middle text-center">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>IDENTIFICATION CODE</th>
                            <th>PROGRAM DESIGNATION</th>
                            <th>OPERATIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prodi as $p): ?>
                            <tr>
                                <td class="fw-bold"><?= $p->id_prodi ?></td>
                                <td class="text-info"><?= $p->kode_prodi ?></td>
                                <td class="text-warning"><?= $p->nama_prodi ?></td>
                                <td>
                                    <a href="<?= site_url('prodi/edit/' . $p->id_prodi) ?>" class="btn btn-cyber btn-cyber-edit btn-sm">EDIT</a>
                                    <button class="btn btn-cyber btn-cyber-delete btn-sm" onclick="confirmDelete('<?= site_url('prodi/hapus/' . $p->id_prodi) ?>', '<?= $p->nama_prodi ?>')">DELETE</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="text-center mt-5">
            <small>© 2025 Ruli Kurniawan | CYBERPUNK DATA INTERFACE ⚙</small>
            <div class="terminal-text mt-2">CONNECTION SECURE | ALL SYSTEMS NOMINAL</div>
        </footer>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade modal-cyber" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">⚠ CONFIRM DELETION PROTOCOL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-center mb-3">ARE YOU SURE YOU WANT TO DELETE THIS PROGRAM?</p>
                    <p class="text-center text-warning fw-bold" id="programName"></p>
                    <p class="text-center terminal-text mt-3">WARNING: THIS ACTION CANNOT BE UNDONE</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cyber btn-cyber-edit" data-bs-dismiss="modal">CANCEL</button>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-cyber btn-cyber-delete">CONFIRM DELETE</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(8px) scale(1.01)';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0) scale(1)';
                });
            });

            // Add data loading animation
            const tableBody = document.querySelector('tbody');
            if (tableBody) {
                tableBody.style.opacity = '0';
                setTimeout(() => {
                    tableBody.style.transition = 'opacity 1s ease';
                    tableBody.style.opacity = '1';
                }, 500);
            }

            // Auto-hide flash messages
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 500);
                }, 5000);
            });
        });

        // Delete confirmation function
        function confirmDelete(deleteUrl, programName) {
            // Set the program name in the modal
            document.getElementById('programName').textContent = programName;

            // Set the delete URL for the confirm button
            document.getElementById('confirmDeleteBtn').href = deleteUrl;

            // Show the modal
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }

        // Add sound effects (optional)
        function playButtonSound() {
            // You can add sound effects here if desired
            console.log('Button clicked - sound effect triggered');
        }
    </script>
</body>

</html>