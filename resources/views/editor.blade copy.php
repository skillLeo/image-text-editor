<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PhoText Editor - Professional Text Editor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f1116;
            overflow: hidden;
            color: #fff;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1a1d26 0%, #0f1116 100%);
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            position: relative;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 11px 24px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Main Layout */
        .main-layout {
            display: flex;
            height: calc(100vh - 70px);
        }

        /* Canvas Section */
        .canvas-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #0f1116;
            position: relative;
            overflow: hidden;
        }

        .canvas-wrapper {
            position: relative;
            max-width: 100%;
            max-height: 100%;
            box-shadow: 0 20px 80px rgba(0, 0, 0, 0.8);
            border-radius: 12px;
            overflow: hidden;
        }

        #editorCanvas {
            display: block;
            max-width: calc(100vw - 480px);
            max-height: calc(100vh - 180px);
            width: auto;
            height: auto;
            cursor: crosshair;
        }

        .zoom-controls {
            position: absolute;
            bottom: 30px;
            right: 30px;
            display: flex;
            gap: 10px;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            padding: 8px;
            border-radius: 10px;
        }

        .zoom-btn {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .zoom-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Sidebar */
        .sidebar {
            width: 380px;
            background: #1a1d26;
            border-left: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(0, 0, 0, 0.3);
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .sidebar-content::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-content::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 3px;
        }

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
            border: 1px solid rgba(102, 126, 234, 0.3);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .info-title {
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-text {
            font-size: 13px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Text Blocks */
        .section-title {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .text-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 24px;
        }

        .text-item {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 12px 14px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .text-item:hover {
            background: rgba(102, 126, 234, 0.12);
            border-color: rgba(102, 126, 234, 0.4);
            transform: translateX(4px);
        }

        .text-item.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.25) 0%, rgba(118, 75, 162, 0.25) 100%);
            border-color: #667eea;
        }

        .text-item-content {
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            margin-bottom: 6px;
            word-break: break-word;
            line-height: 1.4;
        }

        .text-item-meta {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.4);
            display: flex;
            gap: 8px;
        }

        /* Editor Form */
        .editor-form {
            display: none;
        }

        .editor-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-value {
            color: #667eea;
            font-weight: 700;
            font-size: 13px;
        }

        textarea.input-field {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #fff;
            resize: vertical;
            min-height: 100px;
            line-height: 1.6;
            transition: all 0.3s ease;
        }

        textarea.input-field:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        /* Font Grid */
        .font-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .font-item {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s ease;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
        }

        .font-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .font-item.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.25) 0%, rgba(118, 75, 162, 0.25) 100%);
            border-color: #667eea;
            color: #fff;
        }

        /* Slider */
        input[type="range"] {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            outline: none;
            -webkit-appearance: none;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            cursor: pointer;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.5);
        }

        /* Color Picker */
        .color-row {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        input[type="color"] {
            width: 50px;
            height: 50px;
            border: 2px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            cursor: pointer;
            background: transparent;
        }

        .color-display {
            flex: 1;
            height: 50px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            color: #fff;
        }

        /* Apply Button */
        .btn-apply {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            letter-spacing: 0.5px;
            margin-top: 24px;
        }

        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.6);
        }

        /* Loading */
        .loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 17, 22, 0.98);
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .loading-overlay.hidden {
            display: none;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            margin-top: 24px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
        }

        .loading-subtext {
            margin-top: 8px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-left: none;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
                max-height: 50vh;
            }

            #editorCanvas {
                max-width: calc(100vw - 80px);
                max-height: 50vh;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <div class="logo-icon">📝</div>
            <span>PhoText Editor</span>
        </div>
        <div class="header-actions">
            <a href="{{ route('upload') }}" class="btn btn-secondary">← Back</a>
            <button id="downloadBtn" class="btn btn-primary" disabled>
                ⬇ Download
            </button>
        </div>
    </div>

    <div class="main-layout">
        <div class="canvas-section">
            <div class="loading-overlay" id="loadingOverlay">
                <div class="spinner"></div>
                <div class="loading-text">Analyzing your image...</div>
                <div class="loading-subtext">Detecting text using AI</div>
            </div>
            
            <div class="canvas-wrapper">
                <canvas id="editorCanvas"></canvas>
            </div>
        </div>

        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">Text Editor</div>
            </div>
            
            <div class="sidebar-content">
                <div class="info-box" id="infoBox">
                    <div class="info-title">💡 How to Edit</div>
                    <div class="info-text">
                        1. Click any text in the image<br>
                        2. Edit it in the form below<br>
                        3. Click "Apply" to update<br>
                        4. Download when finished
                    </div>
                </div>

                <div id="textBlocksSection" style="display: none;">
                    <div class="section-title">📝 Detected Text</div>
                    <div class="text-list" id="textBlocksList"></div>
                </div>

                <div class="editor-form" id="editorForm">
                    <div class="form-group">
                        <div class="form-label">Text Content</div>
                        <textarea id="textInput" class="input-field" placeholder="Enter your text..."></textarea>
                    </div>

                    <div class="form-group">
                        <div class="form-label">Font Family</div>
                        <div class="font-grid">
                            <div class="font-item active" data-font="Arial" style="font-family: Arial;">Arial</div>
                            <div class="font-item" data-font="Helvetica" style="font-family: Helvetica;">Helvetica</div>
                            <div class="font-item" data-font="Times New Roman" style="font-family: 'Times New Roman';">Times</div>
                            <div class="font-item" data-font="Courier New" style="font-family: 'Courier New';">Courier</div>
                            <div class="font-item" data-font="Georgia" style="font-family: Georgia;">Georgia</div>
                            <div class="font-item" data-font="Verdana" style="font-family: Verdana;">Verdana</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-label">
                            <span>Font Size</span>
                            <span class="form-value"><span id="sizeDisplay">16</span>px</span>
                        </div>
                        <input type="range" id="sizeSlider" min="8" max="120" value="16">
                    </div>

                    <div class="form-group">
                        <div class="form-label">Text Color</div>
                        <div class="color-row">
                            <input type="color" id="colorPicker" value="#000000">
                            <div class="color-display" id="colorDisplay">#000000</div>
                        </div>
                    </div>

                    <button id="applyBtn" class="btn-apply">✓ Apply Changes</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
        const IMAGE_URL = "{{ $imageUrl }}";
        const FILENAME = "{{ $filename }}";
        const DETECT_TEXT_URL = "{{ route('detect.text') }}";
        const DOWNLOAD_URL = "{{ route('download') }}";

        const canvas = document.getElementById('editorCanvas');
        const ctx = canvas.getContext('2d');
        
        let originalImage = null;
        let textBlocks = [];
        let editedBlocks = {}; // Store only edited texts
        let selectedBlockId = null;

        const loadingOverlay = document.getElementById('loadingOverlay');
        const downloadBtn = document.getElementById('downloadBtn');
        const infoBox = document.getElementById('infoBox');
        const textBlocksSection = document.getElementById('textBlocksSection');
        const textBlocksList = document.getElementById('textBlocksList');
        const editorForm = document.getElementById('editorForm');

        const textInput = document.getElementById('textInput');
        const sizeSlider = document.getElementById('sizeSlider');
        const sizeDisplay = document.getElementById('sizeDisplay');
        const colorPicker = document.getElementById('colorPicker');
        const colorDisplay = document.getElementById('colorDisplay');
        const applyBtn = document.getElementById('applyBtn');

        loadImage();

        function loadImage() {
            originalImage = new Image();
            originalImage.crossOrigin = "anonymous";
            
            originalImage.onload = () => {
                setupCanvas();
                detectText();
            };
            
            originalImage.onerror = () => {
                alert('Failed to load image.');
                loadingOverlay.classList.add('hidden');
            };
            
            originalImage.src = IMAGE_URL;
        }

        function setupCanvas() {
            canvas.width = originalImage.width;
            canvas.height = originalImage.height;
            drawCanvas();
        }

        function drawCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(originalImage, 0, 0);
            
            // Only draw EDITED text blocks, not all detected text
            Object.values(editedBlocks).forEach(block => {
                drawTextBlock(block);
            });
            
            // Draw selection indicator
            if (selectedBlockId && textBlocks.find(b => b.id === selectedBlockId)) {
                const block = textBlocks.find(b => b.id === selectedBlockId);
                ctx.save();
                ctx.strokeStyle = '#667eea';
                ctx.lineWidth = 3;
                ctx.setLineDash([8, 4]);
                ctx.strokeRect(block.x - 4, block.y - 4, block.width + 8, block.height + 8);
                ctx.restore();
            }
        }

        function drawTextBlock(block) {
            ctx.save();
            
            // Fill original background to cover original text
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(block.originalX, block.originalY, block.originalWidth + 4, block.originalHeight + 4);
            
            // Draw new text
            ctx.fillStyle = block.color;
            ctx.font = `${block.fontSize}px ${block.fontFamily}`;
            ctx.textBaseline = 'top';
            
            const lines = block.text.split('\n');
            const lineHeight = block.fontSize * 1.2;
            
            lines.forEach((line, i) => {
                ctx.fillText(line, block.x, block.y + (i * lineHeight));
            });
            
            ctx.restore();
        }

        async function detectText() {
            try {
                const response = await fetch(DETECT_TEXT_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({ filename: FILENAME })
                });

                const data = await response.json();
                
                if (!response.ok) throw new Error(data.error || 'Detection failed');

                textBlocks = (data.textBlocks || []).map(block => ({
                    ...block,
                    originalX: block.x,
                    originalY: block.y,
                    originalWidth: block.width,
                    originalHeight: block.height
                }));
                
                loadingOverlay.classList.add('hidden');
                downloadBtn.disabled = false;
                
                if (textBlocks.length > 0) {
                    infoBox.style.display = 'none';
                    textBlocksSection.style.display = 'block';
                    renderTextBlocks();
                } else {
                    alert('No text detected in image.');
                }
                
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to detect text: ' + error.message);
                loadingOverlay.classList.add('hidden');
                downloadBtn.disabled = false;
            }
        }

        function renderTextBlocks() {
            textBlocksList.innerHTML = '';
            
            textBlocks.forEach((block, i) => {
                const item = document.createElement('div');
                item.className = 'text-item';
                if (block.id === selectedBlockId) item.classList.add('active');
                
                const displayText = editedBlocks[block.id]?.text || block.text;
                
                item.innerHTML = `
                    <div class="text-item-content">${escapeHtml(displayText)}</div>
                    <div class="text-item-meta">
                        <span>#${i + 1}</span>
                        <span>•</span>
                        <span>${block.fontFamily} ${block.fontSize}px</span>
                    </div>
                `;
                
                item.onclick = () => selectBlock(block.id);
                textBlocksList.appendChild(item);
            });
        }

        canvas.addEventListener('click', (e) => {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            const x = (e.clientX - rect.left) * scaleX;
            const y = (e.clientY - rect.top) * scaleY;
            
            for (let i = textBlocks.length - 1; i >= 0; i--) {
                const block = textBlocks[i];
                if (x >= block.x && x <= block.x + block.width &&
                    y >= block.y && y <= block.y + block.height) {
                    selectBlock(block.id);
                    return;
                }
            }
            
            deselectBlock();
        });

        function selectBlock(id) {
            selectedBlockId = id;
            const block = textBlocks.find(b => b.id === id);
            const edited = editedBlocks[id] || block;
            
            if (block) {
                infoBox.style.display = 'none';
                editorForm.classList.add('active');
                
                textInput.value = edited.text;
                sizeSlider.value = edited.fontSize;
                sizeDisplay.textContent = edited.fontSize;
                colorPicker.value = edited.color;
                colorDisplay.textContent = edited.color;
                
                document.querySelectorAll('.font-item').forEach(item => {
                    item.classList.toggle('active', item.dataset.font === edited.fontFamily);
                });
                
                renderTextBlocks();
                drawCanvas();
            }
        }

        function deselectBlock() {
            selectedBlockId = null;
            editorForm.classList.remove('active');
            if (textBlocks.length === 0) infoBox.style.display = 'block';
            renderTextBlocks();
            drawCanvas();
        }

        document.querySelectorAll('.font-item').forEach(item => {
            item.onclick = function() {
                document.querySelectorAll('.font-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            };
        });

        sizeSlider.oninput = () => {
            sizeDisplay.textContent = sizeSlider.value;
        };

        colorPicker.oninput = () => {
            colorDisplay.textContent = colorPicker.value;
        };

        applyBtn.onclick = () => {
            if (!selectedBlockId) return;
            
            const block = textBlocks.find(b => b.id === selectedBlockId);
            if (!block) return;
            
            const activeFont = document.querySelector('.font-item.active');
            
            editedBlocks[selectedBlockId] = {
                ...block,
                text: textInput.value,
                fontFamily: activeFont ? activeFont.dataset.font : block.fontFamily,
                fontSize: parseInt(sizeSlider.value),
                color: colorPicker.value
            };
            
            const edited = editedBlocks[selectedBlockId];
            ctx.font = `${edited.fontSize}px ${edited.fontFamily}`;
            const metrics = ctx.measureText(edited.text);
            edited.width = metrics.width + 10;
            edited.height = edited.fontSize * 1.3;
            
            renderTextBlocks();
            drawCanvas();
        };

        downloadBtn.onclick = async () => {
            try {
                downloadBtn.disabled = true;
                downloadBtn.innerHTML = '⏳ Processing...';
                
                const imageData = canvas.toDataURL('image/png', 1.0);
                
                const response = await fetch(DOWNLOAD_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        image: imageData,
                        filename: FILENAME
                    })
                });

                if (!response.ok) throw new Error('Download failed');

                const blob = await response.blob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = FILENAME.replace(/\.[^/.]+$/, '') + '_edited.png';
                document.body.appendChild(a);
                a.click();
                URL.revokeObjectURL(url);
                a.remove();
                
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = '⬇ Download';
                
            } catch (error) {
                alert('Download failed. Please try again.');
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = '⬇ Download';
            }
        };

        window.addEventListener('resize', () => {
            if (originalImage) setupCanvas();
        });

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>