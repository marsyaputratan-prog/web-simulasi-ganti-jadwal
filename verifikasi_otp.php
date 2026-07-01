<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GantiJadwal — Verifikasi OTP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        } 
    </style>
</head>
<body class="bg-[#f0f4f9] min-h-screen flex justify-center items-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border border-slate-100">
        
        <div class="text-center mb-6">
            <div class="flex justify-center gap-1 items-center mb-2 text-[#1a56a3] font-bold text-xl">
                <span class="bg-[#1a56a3] text-white px-1.5 py-0.5 rounded text-xs">GJ</span> GantiJadwal
            </div>
            <h2 class="text-xl font-bold text-slate-800">Verifikasi Kode OTP</h2>
            <p class="text-xs text-slate-500 mt-1">Kami telah mengirimkan kode verifikasi 6 digit ke alamat email institusi Anda.</p>
        </div>

        <form action="#" method="POST" class="space-y-5">
            
            <div>
                <label class="block text-xs font-semibold text-slate-600 text-center mb-3">Masukkan 6 Digit Kode OTP</label>
                <div class="flex justify-between gap-2 max-w-xs mx-auto" id="otpInputs">
                    <input type="text" maxlength="1" class="w-12 h-12 text-center text-lg font-bold border border-slate-200 rounded-lg bg-[#f8fafc] focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                    <input type="text" maxlength="1" class="w-12 h-12 text-center text-lg font-bold border border-slate-200 rounded-lg bg-[#f8fafc] focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                    <input type="text" maxlength="1" class="w-12 h-12 text-center text-lg font-bold border border-slate-200 rounded-lg bg-[#f8fafc] focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                    <input type="text" maxlength="1" class="w-12 h-12 text-center text-lg font-bold border border-slate-200 rounded-lg bg-[#f8fafc] focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                    <input type="text" maxlength="1" class="w-12 h-12 text-center text-lg font-bold border border-slate-200 rounded-lg bg-[#f8fafc] focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                    <input type="text" maxlength="1" class="w-12 h-12 text-center text-lg font-bold border border-slate-200 rounded-lg bg-[#f8fafc] focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all" required>
                </div>
                <input type="hidden" name="otp_code" id="finalOtp">
            </div>

            <div class="text-center py-2">
                <p class="text-xs text-slate-500" id="timerContainer">
                    Kode aktif selama: <span id="countdown" class="font-bold text-red-500">05:00</span>
                </p>
                <button type="button" id="btnResend" class="hidden text-xs text-blue-600 hover:underline font-semibold transition bg-blue-50 px-3 py-1.5 rounded-full mx-auto">
                    🔄 Kirim Ulang Kode OTP Baru
                </button>
            </div>

            <button type="submit" id="btnVerify" class="w-full bg-[#1a56a3] hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm transition shadow-sm">
                Verifikasi Akun
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="login.php" class="text-xs text-slate-400 hover:text-slate-600 hover:underline">
                ← Kembali ke Halaman Login
            </a>
        </div>

    </div>

    <script>
        // 1. LOGIKA AUTO-TAB INPUT OTP (Pindah kotak otomatis saat diketik)
        const inputs = document.querySelectorAll('#otpInputs input');
        const finalOtpInput = document.getElementById('finalOtp');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length >= 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateFinalOtp();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
                    inputs[index - 1].focus();
                }
            });
        });

        function updateFinalOtp() {
            let code = "";
            inputs.forEach(input => code += input.value);
            finalOtpInput.value = code;
        }

        // 2. LOGIKA HITUNGAN MUNDUR (COUNTDOWN TIMER) 5 MENIT (300 DETIK)
        let timeLeft = 300; 
        const countdownElement = document.getElementById('countdown');
        const timerContainer = document.getElementById('timerContainer');
        const btnResend = document.getElementById('btnResend');
        const btnVerify = document.getElementById('btnVerify');

        const timer = setInterval(() => {
            if (timeLeft <= 0) {
                clearInterval(timer);
                
                // Waktu habis: Sembunyikan timer, tampilkan tombol Kirim Ulang
                countdownElement.textContent = "00:00";
                timerContainer.classList.add('hidden');
                btnResend.classList.remove('hidden'); 
                
                // Matikan fungsi tombol verifikasi karena kode sudah kedaluwarsa
                btnVerify.disabled = true;
                btnVerify.classList.add('opacity-50', 'cursor-not-allowed', 'bg-slate-400');
                btnVerify.classList.remove('hover:bg-blue-700', 'bg-[#1a56a3]');
                btnVerify.innerText = "Kode OTP Kedaluwarsa";
            } else {
                let minutes = Math.floor(timeLeft / 60);
                let seconds = timeLeft % 60;

                minutes = minutes < 10 ? '0' + minutes : minutes;
                seconds = seconds < 10 ? '0' + seconds : seconds;

                countdownElement.textContent = minutes + ':' + seconds;
            }
            timeLeft -= 1;
        }, 1000);

        // Aksi ketika klik tombol Kirim Ulang OTP Baru
        btnResend.addEventListener('click', () => {
            alert("Kode verifikasi OTP baru telah sukses dikirim ke email mahasiswa Anda!");
            window.location.reload(); // Muat ulang halaman untuk reset timer dari awal
        });
    </script>

</body>
</html>