<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Online - Mend Wellness Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        
        .barcode-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 500px;
            width: 100%;
            position: relative;
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .clinic-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: #4CAF50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
        }
        
        .clinic-name {
            color: #2E7D32;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1rem;
        }
        
        .barcode-image {
            width: 250px;
            height: 250px;
            margin: 20px auto;
            border: 3px solid #4CAF50;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            position: relative;
            overflow: hidden;
        }
        
        .barcode-placeholder {
            width: 200px;
            height: 200px;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiBmaWxsPSJ3aGl0ZSIvPgo8cmVjdCB4PSIyMCIgeT0iMjAiIHdpZHRoPSIxNjAiIGhlaWdodD0iMTYwIiBzdHJva2U9IiM0Q0FGNTASCZ0aWxsPSJub25lIiBzdHJva2Utd2lkdGg9IjMiLz4KPHJlY3QgeD0iNDAiIHk9IjQwIiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIGZpbGw9IiM0Q0FGNTASCZ8KPHJlY3QgeD0iODAiIHk9IjQwIiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIGZpbGw9IiM0Q0FGNTASCZ8KPHJlY3QgeD0iMTIwIiB5PSI0MCIgd2lkdGg9IjIwIiBoZWlnaHQ9IjIwIiBmaWxsPSIjNENBRjUwIi8+CjxyZWN0IHg9IjE2MCIgeT0iNDAiIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0iIzRDQUY1MCIvPgo8cmVjdCB4PSI0MCIgeT0iODAiIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0iIzRDQUY1MCIvPgo8cmVjdCB4PSIxMjAiIHk9IjgwIiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIGZpbGw9IiM0Q0FGNTASCZ8KPHJlY3QgeD0iMTYwIiB5PSI4MCIgd2lkdGg9IjIwIiBoZWlnaHQ9IjIwIiBmaWxsPSIjNENBRjUwIi8+CjxyZWN0IHg9IjQwIiB5PSIxMjAiIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0iIzRDQUY1MCIvPgo8cmVjdCB4PSI4MCIgeT0iMTIwIiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIGZpbGw9IiM0Q0FGNTASCZ8KPHJlY3QgeD0iMTYwIiB5PSIxMjAiIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0iIzRDQUY1MCIvPgo8cmVjdCB4PSI0MCIgeT0iMTYwIiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIGZpbGw9IiM0Q0FGNTASCZ8KPHJlY3QgeD0iODAiIHk9IjE2MCIgd2lkdGg9IjIwIiBoZWlnaHQ9IjIwIiBmaWxsPSIjNENBRjUwIi8+CjxyZWN0IHg9IjEyMCIgeT0iMTYwIiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIGZpbGw9IiM0Q0FGNTASCZ8KPHJlY3QgeD0iMTYwIiB5PSIxNjAiIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0iIzRDQUY1MCIvPgo8L3N2Zz4K') center/contain no-repeat;
        }
        
        .instructions {
            color: #2E7D32;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-top: 25px;
        }
        
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4CAF50;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .back-button:hover {
            background: white;
            color: #2E7D32;
            transform: scale(1.1);
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        /* WhatsApp Floating Button */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            z-index: 1000;
        }

        .whatsapp-button {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #25D366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            animation: whatsappPulse 2s infinite;
        }

        .whatsapp-button:hover {
            background-color: #128C7E;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
        }

        @keyframes whatsappPulse {
            0% {
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            }
            50% {
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.7), 0 0 0 10px rgba(37, 211, 102, 0.1);
            }
            100% {
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            }
        }
        
        /* Upload Photo Styles */
        .upload-section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 15px;
            border: 2px dashed #4CAF50;
        }
        
        .upload-title {
            color: #2E7D32;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .upload-subtitle {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        
        .upload-area {
            background: white;
            border: 2px dashed #4CAF50;
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .upload-area:hover {
            background: #f0f8f0;
            border-color: #2E7D32;
        }
        
        .upload-icon {
            font-size: 2.5rem;
            color: #4CAF50;
            margin-bottom: 10px;
        }
        
        .upload-text {
            color: #2E7D32;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .upload-hint {
            color: #666;
            font-size: 0.8rem;
        }
        
        .preview-area {
            margin-top: 20px;
            text-align: center;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        
        .preview-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        
        .btn {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-success {
            background: #4CAF50;
            border: none;
        }
        
        .btn-success:hover {
            background: #388E3C;
        }
        
        .btn-outline-secondary {
            border-color: #6c757d;
            color: #6c757d;
        }
        
        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
        }
        
        @media (max-width: 768px) {
            .barcode-container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            .barcode-image {
                width: 200px;
                height: 200px;
            }
            
            .barcode-placeholder {
                width: 160px;
                height: 160px;
            }
            
            .clinic-name {
                font-size: 1.3rem;
            }
            
            .upload-section {
                margin: 20px 0;
                padding: 15px;
            }
            
            .upload-area {
                padding: 20px 15px;
            }
            
            .upload-icon {
                font-size: 2rem;
            }
            
            .preview-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .whatsapp-float {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
            }
            
            .whatsapp-button {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <a href="{{ route('home') }}" class="back-button" title="Kembali ke Beranda">
        <i class="bi bi-arrow-left"></i>
    </a>
    
    <div class="barcode-container">
        <div class="clinic-logo">
            <i class="bi bi-heart-pulse"></i>
        </div>
        
        <div class="clinic-name">Mend Wellness Clinic</div>
        <div class="subtitle">Reservasi Online</div>
        
        <div class="barcode-image pulse-animation">
            <img src="/assets/qr-code-reservasi.png" alt="QR Code Reservasi" class="qr-code-image">
        </div>
        
        <div class="instructions">
            <strong>Cara Menggunakan:</strong><br>
            1. Buka aplikasi reservasi Mend Wellness Clinic<br>
            2. Scan QR Code di atas<br>
            3. Isi data reservasi Anda<br>
            4. Tunggu konfirmasi dari kami
        </div>
    </div>

    <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <a href="https://wa.me/628976623156?text=Halo%20Mend%20Wellness%20Clinic,%20saya%20ingin%20bertanya%20tentang%20layanan%20klinik." 
           target="_blank" 
           class="whatsapp-button"
           title="Chat dengan kami di WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('uploadArea');
            const photoInput = document.getElementById('photoInput');
            const previewArea = document.getElementById('previewArea');
            const previewImage = document.getElementById('previewImage');
            const savePhotoBtn = document.getElementById('savePhoto');
            const retakePhotoBtn = document.getElementById('retakePhoto');

            // Click upload area to trigger file input
            uploadArea.addEventListener('click', function() {
                photoInput.click();
            });

            // Handle file selection
            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        uploadArea.style.display = 'none';
                        previewArea.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Retake photo
            retakePhotoBtn.addEventListener('click', function() {
                photoInput.value = '';
                previewArea.style.display = 'none';
                uploadArea.style.display = 'block';
            });

            // Save photo
            savePhotoBtn.addEventListener('click', function() {
                const file = photoInput.files[0];
                if (file) {
                    // Create FormData for upload
                    const formData = new FormData();
                    formData.append('photo', file);
                    formData.append('_token', document.querySelector('input[name="_token"]').value);

                    // Show loading state
                    savePhotoBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Menyimpan...';
                    savePhotoBtn.disabled = true;

                    // Upload to server
                    fetch('{{ route("reservasi.upload.barcode") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Success feedback
                            savePhotoBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Tersimpan!';
                            savePhotoBtn.classList.remove('btn-success');
                            savePhotoBtn.classList.add('btn-outline-success');
                            
                            // Show success message
                            showNotification(data.message, 'success');
                            
                            // Reset after 2 seconds
                            setTimeout(function() {
                                savePhotoBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Simpan';
                                savePhotoBtn.classList.remove('btn-outline-success');
                                savePhotoBtn.classList.add('btn-success');
                                savePhotoBtn.disabled = false;
                            }, 2000);
                        } else {
                            throw new Error(data.message || 'Upload gagal');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        savePhotoBtn.innerHTML = '<i class="bi bi-x-lg me-1"></i>Gagal';
                        savePhotoBtn.classList.remove('btn-success');
                        savePhotoBtn.classList.add('btn-danger');
                        
                        showNotification('Gagal menyimpan foto: ' + error.message, 'danger');
                        
                        // Reset after 3 seconds
                        setTimeout(function() {
                            savePhotoBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Simpan';
                            savePhotoBtn.classList.remove('btn-danger');
                            savePhotoBtn.classList.add('btn-success');
                            savePhotoBtn.disabled = false;
                        }, 3000);
                    });
                }
            });

            // Notification function
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `alert alert-${type} notification-toast`;
                notification.innerHTML = `
                    <i class="bi bi-check-circle-fill me-2"></i>
                    ${message}
                `;
                
                // Add notification styles
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    z-index: 9999;
                    min-width: 300px;
                    border-radius: 10px;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                    animation: slideInRight 0.3s ease-out;
                `;
                
                document.body.appendChild(notification);
                
                // Remove after 3 seconds
                setTimeout(function() {
                    notification.style.animation = 'slideOutRight 0.3s ease-in';
                    setTimeout(function() {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }

            // Add animation styles
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>