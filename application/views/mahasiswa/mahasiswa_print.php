<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA MAHASISWA - CYBERPUNK DATABASE</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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
            background-color: white;
            color: #000;
            font-family: 'Rajdhani', sans-serif;
            padding: 20px;
            position: relative;
        }

        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }

            .no-print {
                display: none !important;
            }

            .print-container {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }

            table {
                border: 1px solid #000 !important;
            }

            th,
            td {
                border: 1px solid #000 !important;
                color: #000 !important;
                background: white !important;
            }
        }

        .print-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 5px;
            padding: 30px;
            position: relative;
            border: 2px solid var(--neon-pink);
            box-shadow: 0 0 20px rgba(255, 0, 255, 0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--neon-blue);
            position: relative;
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 28px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #000;
            margin-bottom: 10px;
            text-shadow: 0 0 10px rgba(255, 0, 255, 0.3);
        }

        .subtitle {
            font-size: 16px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .print-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 15px;
            background: linear-gradient(90deg, rgba(0, 255, 255, 0.1), rgba(255, 0, 255, 0.1));
            border-radius: 3px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        th {
            background: linear-gradient(45deg, var(--neon-purple), var(--neon-pink));
            color: white;
            padding: 15px 10px;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Orbitron', sans-serif;
            border: none;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
            background: rgba(10, 10, 20, 0.02);
        }

        tr:nth-child(even) td {
            background: rgba(0, 255, 255, 0.05);
        }

        tr:hover td {
            background: rgba(255, 0, 255, 0.05);
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid var(--neon-blue);
            text-align: center;
            color: #666;
            font-size: 12px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 30px 0;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 3px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-print {
            background: linear-gradient(45deg, var(--neon-purple), var(--neon-pink));
            color: white;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
        }

        .btn-back {
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            color: white;
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .timestamp {
            background: var(--neon-green);
            color: #000;
            padding: 5px 10px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }

        /* Corner accents */
        .print-container::before,
        .print-container::after {
            content: '';
            position: absolute;
            width: 15px;
            height: 15px;
            border: 2px solid var(--neon-blue);
        }

        .print-container::before {
            top: 10px;
            left: 10px;
            border-right: none;
            border-bottom: none;
        }

        .print-container::after {
            bottom: 10px;
            right: 10px;
            border-left: none;
            border-top: none;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .print-container {
                padding: 15px;
            }

            h1 {
                font-size: 22px;
            }

            th,
            td {
                padding: 8px 5px;
                font-size: 12px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 200px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 18px;
            }

            .print-info {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="print-container">
        <div class="header">
            <h1>CYBERPUNK STUDENT DATABASE</h1>
            <div class="subtitle">COMPLETE STUDENT RECORDS</div>
            <div class="timestamp">GENERATED: <?php echo date('Y-m-d H:i:s'); ?></div>
        </div>

        <div class="print-info">
            <div><strong>TOTAL RECORDS:</strong> <?php echo count($mahasiswa); ?> STUDENTS</div>
            <div><strong>DATABASE VERSION:</strong> CYBERPUNK v2.0</div>
            <div><strong>OPERATOR:</strong> Siti Fitri Maghfiroh 2310020076</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>IDENTIFICATION NUMBER</th>
                    <th>STUDENT DESIGNATION</th>
                    <th>PROGRAM STUDI</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $index => $mhs) : ?>
                    <tr>
                        <td><strong><?= $mhs->NIM ?></strong></td>
                        <td><?= $mhs->nama_mhs ?></td>
                        <td><?= $mhs->nama_prodi ?></td>
                        <td>
                            <span style="color: var(--neon-green); font-weight: bold;">ACTIVE</span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="footer">
            <div><strong>SYSTEM MESSAGE:</strong> DATA EXPORT COMPLETE - <?php echo date('Y-m-d H:i:s'); ?></div>
            <div style="margin-top: 5px; font-size: 10px; color: #999;">
                CYBERPUNK DATABASE SYSTEM © 2024 - SECURITY LEVEL: MAXIMUM
            </div>
        </div>

        <div class="action-buttons no-print">
            <button class="btn btn-print" onclick="window.print()">PRINT RECORDS</button>
            <a href="<?= site_url('mahasiswa') ?>" class="btn btn-back">BACK TO DATABASE</a>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        window.onload = function() {
            // Uncomment the line below if you want auto-print
            // window.print();
        };

        // Add keyboard shortcut for printing
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>

</html>