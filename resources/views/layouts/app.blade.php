<!DOCTYPE html>
<html>
<head>
    <title>Kedai Buah Mbak Okta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* --- Tema Gradasi Pink Soft --- */

        /* 1. Definisikan Palet Warna */
        :root {
            --pink-tua: #D96C98;       /* Pink tua (header) */
            --pink-medium: #E895B2;    /* Pink medium (untuk tombol) */
            --pink-soft: #FFC0CB;      /* Pink soft (gradasi) */
            --pink-bg: #FADADD;        /* Latar belakang sangat pucat */
            --teks-pink: #9F5777;      /* Warna teks (pink tua) */
            --pink-muted: #E6B3C0;     /* Pink muted (baris tabel) */
        }

        /* 2. Latar Belakang Gradasi (Elemen Hiasan) */
        body {
            background: linear-gradient(135deg, var(--pink-bg) 0%, var(--pink-soft) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            
            /* Beri padding agar kotak tidak menempel di tepi */
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        /* 3. Judul (Daftar Nama Buah) */
        h2.text-center {
            color: var(--teks-pink);
            font-weight: 600;
        }

        /* 4. Elemen Kecil (Emoji Daun) */
        h2.text-center::before {
            content: '🌸'; /* Ganti jadi bunga */
            margin-right: 10px;
            font-size: 0.9em;
        }

        /* 5. Konten Card (Tetap transparan) */
        .card {
            background-color: transparent;
            border: none;
            box-shadow: none;
            margin-top: 20px;
        }

        /* 6. Header Tabel */
        .table-dark {
            --bs-table-bg: var(--pink-tua);
            --bs-table-border-color: var(--pink-tua);
            color: #FFFFFF;
        }

        /* 7. Tombol "+ Tambah Buah" */
        .btn-primary {
            background-color: var(--pink-medium);
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: var(--pink-tua);
        }

        /* 8. Tombol Aksi (Edit) */
        .btn-warning {
            background-color: var(--pink-tua); /* Ganti pakai variabel */
            border: none;
            color: #FFFFFF;
            border-radius: 8px;
        }
        .btn-warning:hover {
            background-color: var(--pink-medium);
        }

        /* 9. Tombol Hapus */
        .btn-danger {
            border-radius: 8px;
        }

        /* 10. KOTAK KONTEN UTAMA */
        .main-content-box {
            background-color: rgba(250, 218, 221, 0.85); /* var(--pink-bg) transparan */
            backdrop-filter: blur(5px); 
            border-radius: 16px; 
            padding: 25px; 
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 192, 203, 0.2); /* Border dari var(--pink-soft) */
        }


        /* --- MODIFIKASI TABEL KEKINIAN (GAYA KARTU) --- */
        
        .table {
            border-collapse: separate; 
            border-spacing: 0 10px;
            background-color: transparent;
            box-shadow: none;
            border-radius: 0; 
            overflow: visible; 
            color: var(--teks-pink); 
            --bs-table-border-color: transparent;
        }

        /* Atur Header Tabel (Solid di Atas) */
        .table thead th {
            background-color: var(--pink-tua); 
            color: #FFFFFF;
            border: none;
            padding: 1rem;
            vertical-align: middle;
        }
        .table thead th:first-child {
            border-top-left-radius: 12px;
        }
        .table thead th:last-child {
            border-top-right-radius: 12px;
        }

        /* Atur Baris Data (Menjadi Kartu) */
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border: none;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.07);
        }
        
        /* BARIS PRODUK 1 (GANJIL) - Pink Muted */
        .table tbody tr:nth-of-type(odd) td {
            background-color: var(--pink-muted);
        }
        
        /* BARIS PRODUK 2 (GENAP) - Pink BG */
        .table tbody tr:nth-of-type(even) td {
            background-color: var(--pink-bg);
        }

        /* Beri Sudut Tumpul pada Kartu Baris */
        .table tbody td:first-child {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }
        .table tbody td:last-child {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        
        /* Efek hover pada baris */
        .table tbody tr:hover td {
             background-color: var(--pink-soft); 
             color: var(--teks-pink);
             cursor: pointer;
        }

        /* Kosongkan style 'striped' bawaan */
        .table-striped tbody tr:nth-of-type(odd) {
           background-color: transparent;
           --bs-table-striped-bg: transparent;
        }

        /* --- ANIMASI HUJAN (Diganti pink) --- */
        .rain-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden; 
        }

        .raindrop {
            position: absolute;
            top: -30px;
            color: var(--pink-medium); /* Ganti warna tetesan */
            animation: fall linear infinite;
        }

        @keyframes fall {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            100% {
                transform: translateY(105vh) rotate(360deg);
            }
        }

    </style>
    </head>
<body class="bg-light">

    <div class="rain-container"></div>

    <div class="container mt-4 main-content-box">
        <h2 class="text-center mb-4">Kedai Buah Mbak Okta</h2>
        
        @if(session('success'))
        <div id="alertMessage" class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
        @endif
        
        @yield('content')
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
    
        // --- Skrip Alert ---
        setTimeout(() => {
            const alertBox = document.getElementById('alertMessage');
            if (alertBox) {
                alertBox.classList.remove('show');
                alertBox.classList.add('fade');
                setTimeout(() => alertBox.remove(), 500);
            }
        }, 3000);

        // --- Skrip Animasi Hujan (MODIFIKASI) ---
        const container = document.querySelector('.rain-container');
        if (container) {
            
            // Ganti array emoji ke tema pink/merah/bunga
            const fruits = ['🍓', '🌸', '🍒', '🍎', '🍉', '🍇', '🍑', '💖', '🌷'];
            const numDrops = 40; 
            for (let i = 0; i < numDrops; i++) {
                const drop = document.createElement('span');
                drop.classList.add('raindrop');
                drop.textContent = fruits[Math.floor(Math.random() * fruits.length)];
                drop.style.left = `${Math.random() * 100}vw`;
                const duration = Math.random() * 5 + 7;
                const delay = Math.random() * 7; 
                drop.style.animationDuration = `${duration}s`;
                drop.style.animationDelay = `${delay}s`;
                drop.style.fontSize = `${Math.random() * 0.5 + 0.7}em`;
                drop.style.opacity = Math.random() * 0.3 + 0.3;
                container.appendChild(drop);
            }
        }
    });
    </script>
</body>
</html>