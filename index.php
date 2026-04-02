<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yelitaa Store - Sakura Edition</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-pink: #ffafcc;
            --soft-pink: #ffc8dd;
            --deep-pink: #ff4d6d;
            --light-purple: #cdb4db;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #ffafcc, #cdb4db, #bde0fe);
            background-attachment: fixed;
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; color: #4a4a4a; overflow-x: hidden; position: relative;
        }

        .sparkle {
            position: absolute; background: white; border-radius: 50%;
            opacity: 0.6; pointer-events: none;
            animation: twinkle var(--duration) infinite ease-in-out;
        }

        @keyframes twinkle {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.5); opacity: 1; }
        }

        .card {
            background: var(--glass-bg); width: 100%; max-width: 450px;
            padding: 40px 30px; border-radius: 30px;
            box-shadow: 0 15px 35px rgba(255, 77, 109, 0.2);
            position: relative; z-index: 10; border: 4px solid #ffffff;
            backdrop-filter: blur(10px);
        }

        h2 { 
            text-align: center; margin-bottom: 5px; font-weight: 700;
            font-size: 28px; color: var(--deep-pink); text-shadow: 2px 2px 0px #fff;
        }

        .subtitle { text-align: center; font-size: 14px; color: #888; margin-bottom: 30px; display: block; }
        .input-group { margin-bottom: 20px; }

        label { 
            font-size: 13px; text-transform: uppercase; margin-bottom: 8px; 
            display: block; font-weight: 700; color: #ff758f; letter-spacing: 1px; padding-left: 5px;
        }

        input, select {
            width: 100%; padding: 14px 18px; background: #fff5f7; border: 2px solid #ffdeeb;
            border-radius: 15px; font-size: 15px; color: #555;
            font-family: 'Quicksand', sans-serif; transition: all 0.3s ease; outline: none;
        }

        input:focus, select:focus {
            background: #ffffff; border-color: var(--deep-pink);
            box-shadow: 0 0 15px rgba(255, 77, 109, 0.2);
        }

        button {
            width: 100%; background: linear-gradient(45deg, #ff4d6d, #ff758f); color: white;
            padding: 16px; border: none; border-radius: 15px; font-size: 16px; 
            font-weight: 700; cursor: pointer; transition: all 0.3s ease;
            box-shadow: 0 8px 15px rgba(255, 77, 109, 0.3); margin-top: 10px;
        }

        button:hover { 
            transform: scale(1.03) rotate(-1deg);
            background: linear-gradient(45deg, #ff758f, #ff4d6d);
        }

        .hasil-container {
            display: none; margin-top: 30px; padding: 20px; background: #fff;
            border-radius: 20px; border: 2px dashed #ffafcc; position: relative;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            0% { opacity: 0; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 480px) { .card { margin: 15px; padding: 30px 20px; } }
    </style>
</head>
<body>

    <script>
        for (let i = 0; i < 30; i++) {
            let star = document.createElement('div');
            star.className = 'sparkle';
            let size = Math.random() * 5 + 2 + 'px';
            star.style.width = size;
            star.style.height = size;
            star.style.top = Math.random() * 100 + 'vh';
            star.style.left = Math.random() * 100 + 'vw';
            star.style.setProperty('--duration', Math.random() * 3 + 2 + 's');
            document.body.appendChild(star);
        }
    </script>

    <div class="card">
        <h2>Yelitaa Store</h2>
        <span class="subtitle">✨ Premium Shopping Experience ✨</span>
        
        <form id="formPembayaran">
            <div class="input-group">
                <label>Nominal Belanja (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" required min="1" placeholder="Contoh: 100000">
            </div>
            <div class="input-group">
                <label>Pilih Metode Pembayaran</label>
                <select id="metode" name="metode" required>
                    <option value="" disabled selected>-- Klik di sini --</option>
                    <option value="transfer">💖 Bank Transfer</option>
                    <option value="ewallet">🌸 Digital Wallet (OVO/Dana)</option>
                    <option value="qris">📸 QRIS Scan</option>
                    <option value="cod">🚚 Cash on Delivery</option>
                    <option value="va">🎀 Virtual Account</option>
                </select>
            </div>

            <button type="submit" id="btnProses">Konfirmasi Sekarang ✨</button>
        </form>

        <div id="tempatHasil" class="hasil-container"></div>
    </div>

    <script>
        document.getElementById('formPembayaran').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const jumlah = document.getElementById('jumlah').value;
            const metode = document.getElementById('metode').value;
            const tempatHasil = document.getElementById('tempatHasil');
            const btnProses = document.getElementById('btnProses');

            btnProses.style.opacity = "0.7";
            btnProses.textContent = "🍭 Menyiapkan Pesanan...";

            const formData = new FormData();
            formData.append('jumlah', jumlah);
            formData.append('metode', metode);

            fetch('proses.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                tempatHasil.innerHTML = data;
                tempatHasil.style.display = "block";
                btnProses.style.opacity = "1";
                btnProses.textContent = "Konfirmasi Sekarang ✨";
            })
            .catch(error => {
                tempatHasil.innerHTML = "<b>Oops!</b> Sesuatu salah, coba lagi ya sis! 💕";
                tempatHasil.style.display = "block";
                btnProses.textContent = "Konfirmasi Sekarang ✨";
            });
        });
    </script>
</body>
</html>