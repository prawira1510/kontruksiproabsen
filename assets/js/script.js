let stream = null;
let fotoTersimpan = false;
let fotoDataURL = null;

// UPDATE JAM REAL TIME
function updateDateTime() {
    const now = new Date();
    const hari = now.toLocaleDateString('id-ID', { weekday: 'long' });
    const tanggal = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    const jam = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    
    const tanggalElement = document.getElementById("tanggalHari");
    const jamElement = document.getElementById("jamSekarang");
    
    if(tanggalElement) tanggalElement.innerHTML = `${hari}, ${tanggal}`;
    if(jamElement) jamElement.innerHTML = jam;
}

setInterval(updateDateTime, 1000);
updateDateTime();

// OPEN CAMERA
async function openCam() {
    try {
        if (stream) {
            closeCam();
        }
        
        const constraints = {
            video: {
                width: { ideal: 640 },
                height: { ideal: 480 },
                facingMode: "user"
            },
            audio: false
        };
        
        stream = await navigator.mediaDevices.getUserMedia(constraints);
        
        const video = document.getElementById('video');
        if (video) {
            video.srcObject = stream;
            video.style.display = 'block';
        }
        
        // Sembunyikan preview
        const fotoPreview = document.getElementById('fotoPreview');
        if(fotoPreview) fotoPreview.style.display = 'none';
        fotoTersimpan = false;
        fotoDataURL = null;
        
        showNotification("Kamera berhasil dibuka", "success");
        
    } catch(err) {
        if(err.name === 'NotAllowedError') {
            showNotification("Izin kamera ditolak! Silakan izinkan akses kamera.", "error");
        } else if(err.name === 'NotFoundError') {
            showNotification("Kamera tidak ditemukan!", "error");
        } else {
            showNotification("Gagal membuka kamera: " + err.message, "error");
        }
    }
}

// CLOSE CAMERA
function closeCam() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
        const video = document.getElementById('video');
        if(video) {
            video.srcObject = null;
            video.style.display = 'none';
        }
    }
}

// AMBIL FOTO
function ambilFoto() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    
    if (!video || !video.srcObject) {
        showNotification("Buka kamera terlebih dahulu!", "error");
        return;
    }
    
    if (video.videoWidth === 0 || video.videoHeight === 0) {
        showNotification("Video belum siap, tunggu sebentar...", "error");
        return;
    }
    
    const context = canvas.getContext('2d');
    
    // Set canvas size
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    // Draw video frame
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Add watermark with datetime
    const now = new Date();
    const hari = now.toLocaleDateString('id-ID', { weekday: 'long' });
    const tanggal = now.toLocaleDateString('id-ID');
    const waktu = now.toLocaleTimeString('id-ID');
    
    // Background for text
    context.fillStyle = "rgba(0,0,0,0.7)";
    context.fillRect(0, canvas.height - 80, canvas.width, 80);
    
    // Text styling
    context.fillStyle = "white";
    context.font = "bold 14px Arial";
    context.fillText(`${hari}, ${tanggal}`, 10, canvas.height - 55);
    context.font = "12px Arial";
    context.fillText(`Waktu: ${waktu}`, 10, canvas.height - 35);
    
    const lat = document.getElementById('latitude').value;
    const lng = document.getElementById('longitude').value;
    if(lat && lat !== '0') {
        context.fillText(`Lokasi: ${lat}, ${lng}`, 10, canvas.height - 15);
    }
    
    // Save foto
    fotoDataURL = canvas.toDataURL('image/png');
    fotoTersimpan = true;
    
    // Show preview
    const previewImg = document.getElementById('previewImg');
    const fotoPreview = document.getElementById('fotoPreview');
    if(previewImg && fotoPreview) {
        previewImg.src = fotoDataURL;
        fotoPreview.style.display = 'block';
    }
    
    // Hide video
    video.style.display = 'none';
    
    // Close camera
    closeCam();
    
    showNotification("✅ Foto berhasil diambil!", "success");
}

// REMOVE FOTO
function removeFoto() {
    fotoTersimpan = false;
    fotoDataURL = null;
    const fotoPreview = document.getElementById('fotoPreview');
    if(fotoPreview) fotoPreview.style.display = 'none';
    const video = document.getElementById('video');
    if(video) {
        video.style.display = 'block';
    }
    showNotification("Foto dihapus, silakan ambil foto baru", "info");
}

// GEOLOCATION
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        pos => {
            document.getElementById('latitude').value = pos.coords.latitude;
            document.getElementById('longitude').value = pos.coords.longitude;
        },
        err => {
            document.getElementById('latitude').value = '-6.200000';
            document.getElementById('longitude').value = '106.816666';
        }
    );
} else {
    document.getElementById('latitude').value = '-6.200000';
    document.getElementById('longitude').value = '106.816666';
}

// SIMPAN ABSEN
function simpanAbsen(type) {
    const nama = document.getElementById('nama').value.trim();
    const lokasi = document.getElementById('lokasi').value.trim();
    const keterangan = document.getElementById('keterangan').value;
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    
    // Validasi
    if (!nama) {
        showNotification("Nama lengkap harus diisi!", "error");
        return;
    }
    
    if (!lokasi) {
        showNotification("Lokasi harus diisi!", "error");
        return;
    }
    
    if (!fotoTersimpan || !fotoDataURL) {
        showNotification("Ambil foto terlebih dahulu!", "error");
        return;
    }
    
    // Tampilkan loading
    showNotification("Menyimpan data...", "info");
    
    const data = {
        nama: nama,
        lokasi: lokasi,
        keterangan: keterangan,
        latitude: latitude,
        longitude: longitude,
        foto: fotoDataURL,
        type: type
    };
    
    fetch('proses_absen.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(res => res.text())
    .then(res => {
        showNotification(res, "success");
        if(res.includes("berhasil")) {
            setTimeout(() => {
                location.reload();
            }, 2000);
        }
    })
    .catch(err => {
        showNotification("Error: " + err.message, "error");
    });
}

// NOTIFICATION FUNCTION
function showNotification(message, type) {
    const oldNotif = document.querySelector('.notification');
    if(oldNotif) oldNotif.remove();
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    
    let icon = 'fa-info-circle';
    let bgColor = '#2196f3';
    
    if(type === 'success') {
        icon = 'fa-check-circle';
        bgColor = '#4caf50';
    } else if(type === 'error') {
        icon = 'fa-exclamation-circle';
        bgColor = '#f44336';
    } else if(type === 'warning') {
        icon = 'fa-exclamation-triangle';
        bgColor = '#ff9800';
    }
    
    notification.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${bgColor};
        color: white;
        border-radius: 10px;
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideIn 0.3s ease;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        font-size: 14px;
        max-width: 350px;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            if(notification.parentNode) notification.remove();
        }, 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);