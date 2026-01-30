<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PhoText - Professional Image Text Editor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-info {
            color: #666;
            font-size: 14px;
        }

        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .upload-container {
            max-width: 700px;
            width: 100%;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome-title {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 12px;
        }

        .welcome-subtitle {
            font-size: 18px;
            color: #666;
            line-height: 1.6;
        }

        .upload-card {
            background: white;
            border-radius: 16px;
            padding: 50px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e5e5;
        }

        .upload-area {
            border: 2px dashed #d0d0d0;
            border-radius: 12px;
            padding: 60px 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            background: #fafafa;
        }

        .upload-area:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .upload-area.dragover {
            border-color: #667eea;
            background: #f0f3ff;
            border-style: solid;
        }

        .upload-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .upload-text {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .upload-hint {
            color: #999;
            font-size: 14px;
            line-height: 1.6;
        }

        .upload-hint-specs {
            margin-top: 12px;
            display: flex;
            gap: 24px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #666;
            font-size: 13px;
        }

        .spec-icon {
            color: #667eea;
            font-size: 16px;
        }

        #fileInput {
            display: none;
        }

        .preview-section {
            display: none;
        }

        .preview-section.active {
            display: block;
        }

        .preview-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .preview-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .preview-subtitle {
            color: #666;
            font-size: 14px;
        }

        .preview-wrapper {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: #f5f5f5;
            margin-bottom: 24px;
        }

        .preview-image {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            display: block;
        }

        .image-info {
            background: #f8f9fa;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-around;
            text-align: center;
        }

        .info-item {
            flex: 1;
        }

        .info-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            padding: 16px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #666;
            border: 2px solid #e5e5e5;
        }

        .btn-secondary:hover {
            background: #f8f9fa;
            border-color: #d0d0d0;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        .loading-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255,255,255,0.95);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f0f0f0;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            margin-top: 20px;
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .loading-subtext {
            margin-top: 8px;
            font-size: 14px;
            color: #666;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 40px;
        }

        .feature-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
        }

        .feature-icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .feature-title {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .feature-desc {
            font-size: 12px;
            color: #999;
            line-height: 1.5;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
            }

            .logo {
                font-size: 20px;
            }

            .header-info {
                display: none;
            }

            .welcome-title {
                font-size: 28px;
            }

            .welcome-subtitle {
                font-size: 16px;
            }

            .upload-card {
                padding: 30px 20px;
            }

            .upload-area {
                padding: 40px 20px;
            }

            .features-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .image-info {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📝 PhoText</div>
        <div class="header-info">Professional Image Text Editor</div>
    </div>

    <div class="main-content">
        <div class="upload-container">
            @if(session('error'))
                <div class="alert alert-error">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <div class="welcome-section" id="welcomeSection">
                <h1 class="welcome-title">Edit Text in Images Professionally</h1>
                <p class="welcome-subtitle">Upload your image and edit any text with our AI-powered editor</p>
            </div>

            <form id="uploadForm" action="{{ route('image.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="upload-card" id="uploadSection">
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">📸</div>
                        <div class="upload-text">Click to upload or drag and drop</div>
                        <div class="upload-hint">
                            Select an image with text to start editing
                            <div class="upload-hint-specs">
                                <div class="spec-item">
                                    <span class="spec-icon">✓</span>
                                    <span>JPG, PNG, GIF</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-icon">✓</span>
                                    <span>Max 10MB</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-icon">✓</span>
                                    <span>Any size</span>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="fileInput" name="image" accept="image/*" required>
                    </div>
                </div>

                <div class="upload-card preview-section" id="previewSection">
                    <div class="preview-header">
                        <div class="preview-title">Image Preview</div>
                        <div class="preview-subtitle">Review your image before editing</div>
                    </div>

                    <div class="preview-wrapper">
                        <img id="previewImage" class="preview-image" alt="Preview">
                    </div>

                    <div class="image-info" id="imageInfo">
                        <div class="info-item">
                            <div class="info-label">Format</div>
                            <div class="info-value" id="imageFormat">-</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Size</div>
                            <div class="info-value" id="imageSize">-</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Dimensions</div>
                            <div class="info-value" id="imageDimensions">-</div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button type="button" class="btn btn-secondary" onclick="resetUpload()">
                            ← Change Image
                        </button>
                        <button type="submit" class="btn btn-primary" id="uploadBtn">
                            Continue to Editor →
                        </button>
                    </div>
                </div>
            </form>

            <div class="features-grid" id="featuresSection">
                <div class="feature-card">
                    <div class="feature-icon">🤖</div>
                    <div class="feature-title">AI-Powered</div>
                    <div class="feature-desc">Automatically detects all text in your image</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✏️</div>
                    <div class="feature-title">Easy Editing</div>
                    <div class="feature-desc">Click any text to edit in real-time</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⬇️</div>
                    <div class="feature-title">High Quality</div>
                    <div class="feature-desc">Download edited images in original quality</div>
                </div>
            </div>
        </div>
    </div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <div class="loading-text">Processing your image...</div>
        <div class="loading-subtext">Detecting text with AI</div>
    </div>

    <script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const uploadSection = document.getElementById('uploadSection');
        const previewSection = document.getElementById('previewSection');
        const previewImage = document.getElementById('previewImage');
        const uploadForm = document.getElementById('uploadForm');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const uploadBtn = document.getElementById('uploadBtn');
        const welcomeSection = document.getElementById('welcomeSection');
        const featuresSection = document.getElementById('featuresSection');

        const imageFormat = document.getElementById('imageFormat');
        const imageSize = document.getElementById('imageSize');
        const imageDimensions = document.getElementById('imageDimensions');

        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', handleFileSelect);

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelect();
            }
        });

        function handleFileSelect() {
            const file = fileInput.files[0];
            
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('⚠️ Please select an image file');
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                alert('⚠️ File size must be less than 10MB');
                return;
            }

            // Show image info
            imageFormat.textContent = file.type.split('/')[1].toUpperCase();
            imageSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                
                // Get image dimensions
                const img = new Image();
                img.onload = function() {
                    imageDimensions.textContent = this.width + ' × ' + this.height;
                };
                img.src = e.target.result;
                
                // Switch to preview
                uploadSection.style.display = 'none';
                previewSection.classList.add('active');
                welcomeSection.style.display = 'none';
                featuresSection.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        function resetUpload() {
            fileInput.value = '';
            uploadSection.style.display = 'block';
            previewSection.classList.remove('active');
            welcomeSection.style.display = 'block';
            featuresSection.style.display = 'grid';
        }

        uploadForm.addEventListener('submit', (e) => {
            uploadBtn.disabled = true;
            loadingOverlay.classList.add('active');
        });
    </script>
</body>
</html>