<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Cyberpunk Interface</title>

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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: 'Rajdhani', sans-serif;
            overflow-x: hidden;
            position: relative;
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
            background-size: 30px 30px;
            z-index: -2;
        }

        /* Animated scanline effect */
        body::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to bottom, transparent, var(--neon-blue), transparent);
            box-shadow: 0 0 10px var(--neon-blue);
            animation: scanline 4s linear infinite;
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

        .container {
            width: 100%;
            max-width: 600px;
            background: var(--darker-bg);
            border-radius: 5px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--neon-pink);
            box-shadow:
                0 0 15px var(--neon-pink),
                inset 0 0 15px rgba(255, 0, 255, 0.1);
        }

        /* Corner accents */
        .container::before,
        .container::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid var(--neon-blue);
        }

        .container::before {
            top: 10px;
            left: 10px;
            border-right: none;
            border-bottom: none;
        }

        .container::after {
            bottom: 10px;
            right: 10px;
            border-left: none;
            border-top: none;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-family: 'Orbitron', sans-serif;
            font-size: 32px;
            font-weight: 900;
            
            letter-spacing: 3px;
            color: #fff;
            text-shadow:
                0 0 10px var(--neon-pink),
                0 0 20px var(--neon-pink),
                0 0 30px var(--neon-pink);
            position: relative;
            padding-bottom: 15px;
        }

        h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 25%;
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--neon-blue), transparent);
            box-shadow: 0 0 10px var(--neon-blue);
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

            25% {
                clip: rect(34px, 9999px, 55px, 0);
            }

            30% {
                clip: rect(86px, 9999px, 73px, 0);
            }

            35% {
                clip: rect(20px, 9999px, 20px, 0);
            }

            40% {
                clip: rect(26px, 9999px, 60px, 0);
            }

            45% {
                clip: rect(25px, 9999px, 66px, 0);
            }

            50% {
                clip: rect(57px, 9999px, 98px, 0);
            }

            55% {
                clip: rect(5px, 9999px, 46px, 0);
            }

            60% {
                clip: rect(82px, 9999px, 31px, 0);
            }

            65% {
                clip: rect(54px, 9999px, 27px, 0);
            }

            70% {
                clip: rect(28px, 9999px, 99px, 0);
            }

            75% {
                clip: rect(45px, 9999px, 69px, 0);
            }

            80% {
                clip: rect(23px, 9999px, 85px, 0);
            }

            85% {
                clip: rect(54px, 9999px, 84px, 0);
            }

            90% {
                clip: rect(45px, 9999px, 47px, 0);
            }

            95% {
                clip: rect(37px, 9999px, 20px, 0);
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

            25% {
                clip: rect(14px, 9999px, 79px, 0);
            }

            30% {
                clip: rect(1px, 9999px, 66px, 0);
            }

            35% {
                clip: rect(86px, 9999px, 30px, 0);
            }

            40% {
                clip: rect(23px, 9999px, 98px, 0);
            }

            45% {
                clip: rect(85px, 9999px, 72px, 0);
            }

            50% {
                clip: rect(71px, 9999px, 75px, 0);
            }

            55% {
                clip: rect(2px, 9999px, 48px, 0);
            }

            60% {
                clip: rect(30px, 9999px, 16px, 0);
            }

            65% {
                clip: rect(59px, 9999px, 50px, 0);
            }

            70% {
                clip: rect(41px, 9999px, 62px, 0);
            }

            75% {
                clip: rect(2px, 9999px, 82px, 0);
            }

            80% {
                clip: rect(47px, 9999px, 73px, 0);
            }

            85% {
                clip: rect(3px, 9999px, 27px, 0);
            }

            90% {
                clip: rect(26px, 9999px, 55px, 0);
            }

            95% {
                clip: rect(42px, 9999px, 97px, 0);
            }

            100% {
                clip: rect(38px, 9999px, 49px, 0);
            }
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 600;
            color: var(--neon-blue);
            
            letter-spacing: 1px;
        }

        .input-container {
            position: relative;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 15px 20px;
            background: rgba(10, 10, 20, 0.8);
            border: 1px solid var(--neon-purple);
            border-radius: 3px;
            color: #fff;
            font-size: 16px;
            font-family: 'Rajdhani', sans-serif;
            transition: all 0.3s ease;
            outline: none;
            
            letter-spacing: 1px;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2300ffff' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px;
            padding-right: 40px;
        }

        input[type="text"]:focus,
        select:focus {
            border-color: var(--neon-blue);
            box-shadow:
                0 0 15px var(--neon-blue),
                inset 0 0 10px rgba(0, 255, 255, 0.1);
            background: rgba(15, 15, 25, 0.9);
        }

        .input-container::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, var(--neon-pink), var(--neon-blue));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        input[type="text"]:focus+.input-container::after {
            transform: scaleX(1);
        }

        .submit-btn,
        .back-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(45deg, var(--neon-purple), var(--neon-pink));
            border: none;
            border-radius: 3px;
            color: white;
            font-size: 18px;
            font-weight: 700;
            font-family: 'Orbitron', sans-serif;
            
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 10px;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .back-btn {
            background: linear-gradient(45deg, var(--neon-green), var(--neon-blue));
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.5);
            margin-top: 15px;
        }

        .submit-btn:hover,
        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow:
                0 0 20px var(--neon-pink),
                0 5px 15px rgba(0, 0, 0, 0.5);
        }

        .submit-btn:hover {
            background: linear-gradient(45deg, var(--neon-pink), var(--neon-purple));
        }

        .back-btn:hover {
            background: linear-gradient(45deg, var(--neon-blue), var(--neon-green));
            box-shadow:
                0 0 20px var(--neon-blue),
                0 5px 15px rgba(0, 0, 0, 0.5);
        }

        .submit-btn:active,
        .back-btn:active {
            transform: translateY(1px);
        }

        .submit-btn::before,
        .back-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover::before,
        .back-btn:hover::before {
            left: 100%;
        }

        .terminal-text {
            color: var(--neon-green);
            font-family: 'Courier New', monospace;
            font-size: 14px;
            text-align: center;
            margin-top: 20px;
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

        /* Responsive adjustments */
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
                letter-spacing: 2px;
            }

            input[type="text"],
            select {
                padding: 12px 15px;
            }

            .submit-btn,
            .back-btn {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="glitch" data-text="FORM EDIT MAHASISWA">FORM EDIT MAHASISWA</h1>

        <form action="<?php echo site_url('mahasiswa/perbaharui/' . $mahasiswa->id_mahasiswa) ?>" method="post">
            <div class="form-group">
                <label for="nim">IDENTIFICATION NUMBER</label>
                <div class="input-container">
                    <input type="text" autocapitalize="off"
                        autocomplete="off"
                        name="nim" id="nim" value="<?php echo $mahasiswa->NIM ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="nama_mhs">STUDENT DESIGNATION</label>
                <div class="input-container">
                    <input type="text" autocapitalize="off"
                        autocomplete="off"
                        name="nama_mhs" id="nama_mhs" value="<?php echo $mahasiswa->nama_mhs ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="id_prodi">PROGRAM STUDI</label>
                <div class="input-container">
                    <select name="id_prodi" id="id_prodi" required>
                        <option value="">SELECT PROGRAM STUDI</option>
                        <?php foreach ($prodi as $p): ?>
                            <option value="<?php echo $p->id_prodi ?>"
                                <?php echo ($p->id_prodi == $mahasiswa->id_prodi) ? 'selected' : '' ?>>
                                <?php echo $p->nama_prodi ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="submit-btn">UPDATE RECORD</button>
        </form>

        <a href="<?php echo site_url('mahasiswa') ?>" class="back-btn">BACK TO DATABASE</a>

        <div class="terminal-text">SYSTEM READY FOR DATA MODIFICATION</div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>