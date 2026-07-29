<!DOCTYPE html>
<html>
<head>
    <title>Scan Tiket Event</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">
    <div class="bg-white p-6 rounded-xl shadow-lg max-w-md w-full">
        <h1 class="text-xl font-bold mb-4 text-center">QR Code Scanner</h1>
        
        <div id="reader" class="w-full"></div>

        <div id="result" class="mt-4 text-center font-bold hidden"></div>

        <button onclick="location.reload()" class="mt-4 w-full bg-red-500 text-white py-2 rounded hover:bg-red-600 transition">Reset Scanner</button>
        
        {{-- Tambahan fitur Upload QR Code --}}
        <div class="mt-4 text-center border-t pt-4">
            <label class="block text-sm font-bold text-slate-700 mb-2">Atau upload gambar QR Code:</label>
            <input type="file" id="qr-file-input" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
        </div>
    </div>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            // Matikan kamera setelah scan sukses
            html5QrcodeScanner.clear();
            
            const resultBox = document.getElementById('result');
            resultBox.classList.remove('hidden');

            // Kirim data QR ke backend Laravel
            fetch("{{ route('checkin.validate') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ code: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    resultBox.className = "mt-4 text-center font-bold p-2 bg-green-500 text-white rounded";
                    resultBox.innerHTML = "✅ " + data.message;
                } else {
                    resultBox.className = "mt-4 text-center font-bold p-2 bg-red-500 text-white rounded";
                    resultBox.innerHTML = "❌ " + data.message;
                }
            })
            .catch(err => {
                resultBox.className = "mt-4 text-center font-bold p-2 bg-red-500 text-white rounded";
                resultBox.innerHTML = "❌ Gagal menghubungi server.";
            });
        }

        function onScanFailure(error) {
            // Abaikan error scanning berulang
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);

        // Fitur Upload Gambar QR
        document.getElementById('qr-file-input').addEventListener('change', function(e) {
            if (e.target.files.length === 0) return;
            const file = e.target.files[0];
            
            // Hentikan kamera jika sedang berjalan
            if(typeof html5QrcodeScanner !== 'undefined') {
                html5QrcodeScanner.clear();
            }

            // Scan dari file
            const scanner = new Html5Qrcode('reader');
            scanner.scanFile(file, true)
                .then(result => {
                    // Proses hasil scan (sama seperti onScanSuccess)
                    onScanSuccess(result, null);
                })
                .catch(err => {
                    document.getElementById('result').classList.remove('hidden');
                    document.getElementById('result').className = "mt-4 text-center font-bold p-2 bg-red-500 text-white rounded";
                    document.getElementById('result').innerHTML = "❌ Gagal membaca QR dari gambar.";
                });
        });
    </script>
</body>
</html>