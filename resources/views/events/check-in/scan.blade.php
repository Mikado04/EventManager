@extends('layouts.app')

@section('title', 'Scanner les tickets')

@section('content')
<div class="container mx-auto px-4 mt-28">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-primaire-0 text-4xl font-bold text-center mb-2">Check-in</h1>
        <p class="text-center text-secondaire-0 mb-8">{{ $event->title }}</p>
        
        <!-- Statistiques -->
        <div class="bg-secondaire-0 p-6 rounded-lg shadow border-2 border-primaire-0 mb-8">
            <div class="grid grid-cols-3 gap-4 text-center">
                <div>
                    <div class="text-4xl font-bold text-primaire-0">{{ $totalParticipants }}</div>
                    <div class="text-pen-0 mt-2">Total inscrits</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-600" id="checkedInCount">{{ $checkedIn }}</div>
                    <div class="text-pen-0 mt-2">Présents</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-orange-600" id="remainingCount">{{ $totalParticipants - $checkedIn }}</div>
                    <div class="text-pen-0 mt-2">Restants</div>
                </div>
            </div>
        </div>
        
        <!-- Boutons de contrôle -->
        <div class="flex gap-4 justify-center mb-8">
            <button id="startScan" 
                class="inline-flex items-center text-white bg-cta-0 hover:bg-cta-600 box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base px-6 py-3 focus:outline-none text-lg">
                <i class="fa-solid fa-camera mr-2"></i>
                Démarrer le scan
            </button>
            <button id="stopScan" style="display: none;"
                class="inline-flex items-center text-white bg-red-600 hover:bg-red-700 box-border border border-transparent focus:ring-4 shadow-xs font-medium leading-5 rounded-base px-6 py-3 focus:outline-none text-lg">
                <i class="fa-solid fa-stop mr-2"></i>
                Arrêter le scan
            </button>
            <a href="{{ route('events.check-in.history', $event) }}" 
                class="inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 box-border border border-transparent focus:ring-4 shadow-xs font-medium leading-5 rounded-base px-6 py-3 focus:outline-none text-lg">
                <i class="fa-solid fa-history mr-2"></i>
                Historique
            </a>
        </div>
        
        <!-- Zone de scan -->
        <div id="reader" class="bg-secondaire-0 rounded-lg shadow border-2 border-primaire-0 overflow-hidden" style="display: none;"></div>
        
        <!-- Résultat du scan -->
        <div id="result" class="mt-6 p-6 rounded-lg shadow-lg" style="display: none;"></div>
    </div>
</div>

<!-- Script pour le scanner QR -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrCode;
    let isScanning = false;
    
    const startBtn = document.getElementById('startScan');
    const stopBtn = document.getElementById('stopScan');
    const readerDiv = document.getElementById('reader');
    const resultDiv = document.getElementById('result');
    
    startBtn.addEventListener('click', startScanning);
    stopBtn.addEventListener('click', stopScanning);
    
    function startScanning() {
        readerDiv.style.display = 'block';
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-flex';
        
        html5QrCode = new Html5Qrcode("reader");
        
        html5QrCode.start(
            { facingMode: "environment" }, // Caméra arrière
            {
                fps: 10,
                qrbox: { width: 300, height: 300 }
            },
            onScanSuccess,
            onScanError
        ).catch(err => {
            alert("Erreur d'accès à la caméra: " + err);
            stopScanning();
        });
        
        isScanning = true;
    }
    
    function stopScanning() {
        if (html5QrCode && isScanning) {
            html5QrCode.stop().then(() => {
                readerDiv.style.display = 'none';
                startBtn.style.display = 'inline-flex';
                stopBtn.style.display = 'none';
                isScanning = false;
            });
        }
    }
    
    function onScanSuccess(decodedText) {
        if (isScanning) {
            stopScanning();
            verifyTicket(decodedText);
        }
    }
    
    function onScanError(error) {
        // Ignore les erreurs de scan normales
    }
    
    function verifyTicket(qrCode) {
        fetch("{{ route('events.check-in.verify', $event) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ qr_code: qrCode })
        })
        .then(response => response.json())
        .then(data => {
            showResult(data);
            
            // Met à jour les stats si succès
            if (data.success && data.status === 'success') {
                updateStats();
            }
            
            // Redémarre le scan après 4 secondes
            setTimeout(() => {
                startScanning();
            }, 4000);
        })
        .catch(error => {
            showResult({
                success: false,
                message: 'Erreur de connexion au serveur',
                status: 'error'
            });
            
            setTimeout(() => {
                startScanning();
            }, 4000);
        });
    }
    
    function showResult(data) {
        resultDiv.style.display = 'block';
        resultDiv.className = 'mt-6 p-6 rounded-lg shadow-lg border-2';
        
        // Couleurs selon le statut
        if (data.status === 'success') {
            resultDiv.classList.add('bg-green-100', 'border-green-500');
            resultDiv.innerHTML = `
                <div class="text-center">
                    <i class="fa-solid fa-circle-check text-6xl text-green-600 mb-4"></i>
                    <h2 class="text-2xl font-bold text-green-800 mb-2">${data.message}</h2>
                    ${data.participant ? `
                        <div class="text-left mt-4 text-green-900">
                            <p class="mb-1"><strong>Nom :</strong> ${data.participant.name}</p>
                            <p class="mb-1"><strong>Email :</strong> ${data.participant.email}</p>
                            <p><strong>Type :</strong> ${data.participant.ticket_type}</p>
                        </div>
                    ` : ''}
                </div>
            `;
        } else if (data.status === 'already_checked') {
            resultDiv.classList.add('bg-orange-100', 'border-orange-500');
            resultDiv.innerHTML = `
                <div class="text-center">
                    <i class="fa-solid fa-triangle-exclamation text-6xl text-orange-600 mb-4"></i>
                    <h2 class="text-2xl font-bold text-orange-800 mb-2">${data.message}</h2>
                    ${data.participant ? `
                        <div class="text-left mt-4 text-orange-900">
                            <p class="mb-1"><strong>Nom :</strong> ${data.participant.name}</p>
                            <p class="mb-1"><strong>Email :</strong> ${data.participant.email}</p>
                            <p class="mb-1"><strong>Type :</strong> ${data.participant.ticket_type}</p>
                            <p><strong>Scanné le :</strong> ${data.checked_in_at}</p>
                        </div>
                    ` : ''}
                </div>
            `;
        } else if (data.status === 'not_confirmed') {
            resultDiv.classList.add('bg-yellow-100', 'border-yellow-500');
            resultDiv.innerHTML = `
                <div class="text-center">
                    <i class="fa-solid fa-clock text-6xl text-yellow-600 mb-4"></i>
                    <h2 class="text-2xl font-bold text-yellow-800 mb-2">${data.message}</h2>
                    ${data.participant ? `
                        <div class="text-left mt-4 text-yellow-900">
                            <p class="mb-1"><strong>Nom :</strong> ${data.participant.name}</p>
                            <p class="mb-1"><strong>Email :</strong> ${data.participant.email}</p>
                            <p><strong>Type :</strong> ${data.participant.ticket_type}</p>
                        </div>
                    ` : ''}
                </div>
            `;
        } else {
            resultDiv.classList.add('bg-red-100', 'border-red-500');
            resultDiv.innerHTML = `
                <div class="text-center">
                    <i class="fa-solid fa-circle-xmark text-6xl text-red-600 mb-4"></i>
                    <h2 class="text-2xl font-bold text-red-800">${data.message}</h2>
                </div>
            `;
        }
        
        // Masque le résultat après 4 secondes
        setTimeout(() => {
            resultDiv.style.display = 'none';
        }, 4000);
    }
    
    function updateStats() {
        let checkedIn = parseInt(document.getElementById('checkedInCount').textContent);
        let remaining = parseInt(document.getElementById('remainingCount').textContent);
        
        document.getElementById('checkedInCount').textContent = checkedIn + 1;
        document.getElementById('remainingCount').textContent = remaining - 1;
    }
</script>
@endsection