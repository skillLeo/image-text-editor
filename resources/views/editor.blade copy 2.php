<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PhoText Editor - Professional Text Editor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#0f1116; overflow:hidden; color:#fff; }

        .header{
            background:linear-gradient(135deg,#1a1d26 0%,#0f1116 100%);
            padding:16px 30px;
            display:flex; justify-content:space-between; align-items:center;
            border-bottom:1px solid rgba(255,255,255,.08);
            box-shadow:0 4px 20px rgba(0,0,0,.5);
            z-index:100;
        }
        .logo{display:flex;align-items:center;gap:12px;font-size:20px;font-weight:700;color:#fff;}
        .logo-icon{width:36px;height:36px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;}
        .header-actions{display:flex;gap:12px;align-items:center;}

        .btn{
            padding:11px 24px;border:none;border-radius:10px;font-size:14px;font-weight:600;
            cursor:pointer;transition:all .3s ease;font-family:'Inter',sans-serif;
            display:inline-flex;align-items:center;gap:8px;text-decoration:none;
        }
        .btn-primary{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;box-shadow:0 4px 15px rgba(102,126,234,.4);}
        .btn-primary:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 25px rgba(102,126,234,.6);}
        .btn-secondary{background:rgba(255,255,255,.06);color:#fff;border:1px solid rgba(255,255,255,.12);}
        .btn-secondary:hover{background:rgba(255,255,255,.1);}
        .btn:disabled{opacity:.5;cursor:not-allowed;}

        .main-layout{display:flex;height:calc(100vh - 70px);}

        .canvas-section{
            flex:1;display:flex;align-items:center;justify-content:center;
            padding:40px;background:#0f1116;position:relative;overflow:hidden;
        }
        .canvas-wrapper{
            position:relative;box-shadow:0 20px 80px rgba(0,0,0,.8);
            border-radius:12px;overflow:hidden;
        }
        #editorCanvas{
            display:block;
            max-width:calc(100vw - 480px);
            max-height:calc(100vh - 180px);
            width:auto;height:auto;
            cursor:default;
        }

        .sidebar{
            width:400px;background:#1a1d26;border-left:1px solid rgba(255,255,255,.08);
            display:flex;flex-direction:column;overflow:hidden;
        }
        .sidebar-header{padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.08);background:rgba(0,0,0,.3);}
        .sidebar-title{font-size:16px;font-weight:700;color:#fff;}
        .sidebar-content{flex:1;overflow-y:auto;padding:20px;}
        .sidebar-content::-webkit-scrollbar{width:6px;}
        .sidebar-content::-webkit-scrollbar-thumb{background:rgba(255,255,255,.15);border-radius:3px;}

        .info-box{
            background:linear-gradient(135deg,rgba(102,126,234,.15) 0%,rgba(118,75,162,.15) 100%);
            border:1px solid rgba(102,126,234,.3);
            border-radius:12px;padding:18px;margin-bottom:20px;
        }
        .info-title{font-size:14px;font-weight:600;color:#667eea;margin-bottom:10px;}
        .info-text{font-size:13px;line-height:1.6;color:rgba(255,255,255,.7);}

        .section-title{
            font-size:12px;font-weight:600;color:rgba(255,255,255,.4);
            text-transform:uppercase;letter-spacing:1.2px;margin-bottom:12px;
        }
        .text-list{display:flex;flex-direction:column;gap:8px;margin-bottom:24px;}
        .text-item{
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.08);
            border-radius:10px;padding:12px 14px;cursor:pointer;
            transition:all .25s ease;position:relative;
        }
        .text-item:hover{background:rgba(102,126,234,.12);border-color:rgba(102,126,234,.4);transform:translateX(4px);}
        .text-item.active{background:linear-gradient(135deg,rgba(102,126,234,.25) 0%,rgba(118,75,162,.25) 100%);border-color:#667eea;}
        .text-item-content{font-size:14px;font-weight:500;color:#fff;margin-bottom:6px;word-break:break-word;line-height:1.4;}
        .text-item-meta{font-size:11px;color:rgba(255,255,255,.4);display:flex;gap:8px;align-items:center;}
        .badge-edited{
            font-size:10px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;
            padding:2px 6px;border-radius:999px;
            background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);
            color:rgba(255,255,255,.75);
        }

        .text-item-delete{
            position:absolute;top:8px;right:8px;width:24px;height:24px;
            background:rgba(255,59,48,.2);border:1px solid rgba(255,59,48,.4);
            border-radius:6px;display:none;align-items:center;justify-content:center;
            color:#ff3b30;font-size:14px;cursor:pointer;transition:all .2s ease;
        }
        .text-item:hover .text-item-delete{display:flex;}
        .text-item-delete:hover{background:rgba(255,59,48,.3);}

        .editor-form{display:none;}
        .editor-form.active{display:block;}

        .form-group{margin-bottom:20px;}
        .form-label{
            font-size:12px;font-weight:600;color:rgba(255,255,255,.5);
            text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;
            display:flex;justify-content:space-between;align-items:center;
        }
        .form-value{color:#667eea;font-weight:700;font-size:13px;}

        textarea.input-field, input.input-field{
            width:100%;padding:14px;background:rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.12);border-radius:10px;
            font-size:14px;font-family:'Inter',sans-serif;color:#fff;transition:all .3s ease;
        }
        textarea.input-field{resize:vertical;min-height:100px;line-height:1.6;}
        textarea.input-field:focus, input.input-field:focus{
            outline:none;background:rgba(255,255,255,.08);border-color:#667eea;
            box-shadow:0 0 0 3px rgba(102,126,234,.15);
        }

        .font-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;}
        .font-item{
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
            border-radius:8px;padding:10px;text-align:center;cursor:pointer;
            transition:all .25s ease;font-size:13px;color:rgba(255,255,255,.7);
        }
        .font-item:hover{background:rgba(255,255,255,.1);}
        .font-item.active{
            background:linear-gradient(135deg,rgba(102,126,234,.25) 0%,rgba(118,75,162,.25) 100%);
            border-color:#667eea;color:#fff;
        }

        .style-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
        .style-btn{
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
            border-radius:8px;padding:10px;text-align:center;cursor:pointer;
            transition:all .25s ease;font-size:13px;color:rgba(255,255,255,.7);font-weight:600;
        }
        .style-btn:hover{background:rgba(255,255,255,.1);}
        .style-btn.active{
            background:linear-gradient(135deg,rgba(102,126,234,.25) 0%,rgba(118,75,162,.25) 100%);
            border-color:#667eea;color:#fff;
        }

        .align-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
        .align-btn{
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
            border-radius:8px;padding:10px;cursor:pointer;transition:all .25s ease;
            display:flex;align-items:center;justify-content:center;font-size:16px;
        }
        .align-btn:hover{background:rgba(255,255,255,.1);}
        .align-btn.active{
            background:linear-gradient(135deg,rgba(102,126,234,.25) 0%,rgba(118,75,162,.25) 100%);
            border-color:#667eea;
        }

        .position-controls{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;}
        .position-btn{
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
            border-radius:8px;padding:12px;cursor:pointer;transition:all .2s ease;
            display:flex;align-items:center;justify-content:center;font-size:16px;color:rgba(255,255,255,.7);
        }
        .position-btn:hover{background:rgba(255,255,255,.1);color:#fff;}
        .position-btn:active{transform:scale(.95);}

        input[type="range"]{
            width:100%;height:6px;background:rgba(255,255,255,.1);
            border-radius:3px;outline:none;-webkit-appearance:none;
        }
        input[type="range"]::-webkit-slider-thumb{
            -webkit-appearance:none;width:18px;height:18px;
            background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
            cursor:pointer;border-radius:50%;
            box-shadow:0 2px 8px rgba(102,126,234,.5);
        }

        .color-row{display:flex;gap:12px;align-items:center;}
        input[type="color"]{
            width:50px;height:50px;border:2px solid rgba(255,255,255,.12);
            border-radius:10px;cursor:pointer;background:transparent;
        }
        .color-display{
            flex:1;height:50px;background:rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.12);border-radius:10px;
            display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;
            font-family:'Courier New', monospace;color:#fff;
        }

        .btn-group{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:24px;}
        .btn-apply{
            padding:16px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);
            color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;
            cursor:pointer;transition:all .3s ease;box-shadow:0 4px 20px rgba(102,126,234,.4);
        }
        .btn-apply:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(102,126,234,.6);}
        .btn-delete{
            padding:16px;background:rgba(255,59,48,.15);color:#ff3b30;
            border:1px solid rgba(255,59,48,.3);border-radius:12px;font-size:15px;font-weight:700;
            cursor:pointer;transition:all .3s ease;
        }
        .btn-delete:hover{background:rgba(255,59,48,.25);transform:translateY(-2px);}

        .loading-overlay{
            position:absolute;inset:0;background:rgba(15,17,22,.98);backdrop-filter:blur(10px);
            display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:1000;
        }
        .loading-overlay.hidden{display:none;}
        .spinner{
            width:60px;height:60px;border:4px solid rgba(255,255,255,.1);
            border-top:4px solid #667eea;border-radius:50%;animation:spin 1s linear infinite;
        }
        @keyframes spin{0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}
        .loading-text{margin-top:24px;font-size:16px;font-weight:600;color:#fff;}
        .loading-subtext{margin-top:8px;font-size:13px;color:rgba(255,255,255,.5);}

        .hint-badge{
            position:fixed;bottom:30px;left:50%;transform:translateX(-50%);
            background:rgba(0,0,0,.9);backdrop-filter:blur(10px);
            padding:12px 24px;border-radius:30px;font-size:13px;color:#fff;
            box-shadow:0 8px 20px rgba(0,0,0,.5);z-index:50;display:none;
            animation:fadeIn .3s ease;
        }
        .hint-badge.show{display:block;}
        @keyframes fadeIn{from{opacity:0;transform:translateX(-50%) translateY(10px);}to{opacity:1;transform:translateX(-50%) translateY(0);}}

        @media (max-width:1024px){
            .main-layout{flex-direction:column;}
            .sidebar{width:100%;border-left:none;border-top:1px solid rgba(255,255,255,.08);max-height:50vh;}
            #editorCanvas{max-width:calc(100vw - 80px);max-height:50vh;}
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
        <button id="undoBtn" class="btn btn-secondary" disabled>↩ Undo</button>
        <button id="redoBtn" class="btn btn-secondary" disabled>↪ Redo</button>
        <button id="downloadBtn" class="btn btn-primary" disabled>⬇ Download</button>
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
            <div class="sidebar-title">Professional Text Editor</div>
        </div>

        <div class="sidebar-content">
            <div class="info-box" id="infoBox">
                <div class="info-title">💡 How to Use</div>
                <div class="info-text">
                    • Click any text to select<br>
                    • Drag selected text to move<br>
                    • Apply to commit changes<br>
                    • Undo/Redo supported<br>
                    • Download when finished
                </div>
            </div>

            <div id="textBlocksSection" style="display:none;">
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
                        <div class="font-item" data-font="Times New Roman" style="font-family:'Times New Roman';">Times</div>
                        <div class="font-item" data-font="Courier New" style="font-family:'Courier New';">Courier</div>
                        <div class="font-item" data-font="Georgia" style="font-family: Georgia;">Georgia</div>
                        <div class="font-item" data-font="Verdana" style="font-family: Verdana;">Verdana</div>
                        <div class="font-item" data-font="Inter" style="font-family: Inter;">Inter</div>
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
                    <div class="form-label">Text Style</div>
                    <div class="style-grid">
                        <div class="style-btn" id="boldBtn" data-style="bold" style="font-weight:700;">B</div>
                        <div class="style-btn" id="italicBtn" data-style="italic" style="font-style:italic;">I</div>
                        <div class="style-btn" id="underlineBtn" data-style="underline" style="text-decoration:underline;">U</div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-label">Text Alignment</div>
                    <div class="align-grid">
                        <div class="align-btn active" data-align="left">⬅</div>
                        <div class="align-btn" data-align="center">↕</div>
                        <div class="align-btn" data-align="right">➡</div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-label">Move Position (Arrow Keys)</div>
                    <div class="position-controls">
                        <div></div><div class="position-btn" data-dir="up">↑</div><div></div>
                        <div class="position-btn" data-dir="left">←</div><div></div><div class="position-btn" data-dir="right">→</div>
                        <div></div><div class="position-btn" data-dir="down">↓</div><div></div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-label">Text Color</div>
                    <div class="color-row">
                        <input type="color" id="colorPicker" value="#000000">
                        <div class="color-display" id="colorDisplay">#000000</div>
                    </div>
                </div>

                <div class="btn-group">
                    <button id="applyBtn" class="btn-apply">✓ Apply</button>
                    <button id="deleteBtn" class="btn-delete">🗑 Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="hint-badge" id="hintBadge"></div>

<script>
(() => {
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    const IMAGE_URL = "{{ $imageUrl }}";
    const FILENAME = "{{ $filename }}";
    const DETECT_TEXT_URL = "{{ route('detect.text') }}";
    const DOWNLOAD_URL = "{{ route('download') }}";

    const canvas = document.getElementById('editorCanvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    const loadingOverlay = document.getElementById('loadingOverlay');
    const downloadBtn = document.getElementById('downloadBtn');
    const undoBtn = document.getElementById('undoBtn');
    const redoBtn = document.getElementById('redoBtn');

    const infoBox = document.getElementById('infoBox');
    const textBlocksSection = document.getElementById('textBlocksSection');
    const textBlocksList = document.getElementById('textBlocksList');
    const editorForm = document.getElementById('editorForm');
    const hintBadge = document.getElementById('hintBadge');

    const textInput = document.getElementById('textInput');
    const sizeSlider = document.getElementById('sizeSlider');
    const sizeDisplay = document.getElementById('sizeDisplay');
    const colorPicker = document.getElementById('colorPicker');
    const colorDisplay = document.getElementById('colorDisplay');

    const applyBtn = document.getElementById('applyBtn');
    const deleteBtn = document.getElementById('deleteBtn');
    const boldBtn = document.getElementById('boldBtn');
    const italicBtn = document.getElementById('italicBtn');
    const underlineBtn = document.getElementById('underlineBtn');

    let originalImage = null;

    // Offscreen source canvas for pixel sampling (color detection + inpaint patch)
    const srcCanvas = document.createElement('canvas');
    const srcCtx = srcCanvas.getContext('2d', { willReadFrequently: true });

    // ====== STATE ======
    const state = {
        blocks: [],      // all blocks (including deleted)
        order: [],       // draw order of ids (top = end)
        selectedId: null,
        drag: { on:false, id:null, startX:0, startY:0, offsetX:0, offsetY:0 },
        patchCache: new Map(),  // id -> {x,y,w,h, canvas}
    };

    // ====== HISTORY (UNDO/REDO) ======
    const history = {
        past: [],
        future: [],
        max: 80,
    };

    function deepClone(obj) {
        // blocks are plain objects so JSON clone is OK here
        return JSON.parse(JSON.stringify(obj));
    }

    function snapshot() {
        return {
            blocks: deepClone(state.blocks),
            order: deepClone(state.order),
            selectedId: state.selectedId,
        };
    }

    function restoreSnap(snap) {
        state.blocks = deepClone(snap.blocks);
        state.order  = deepClone(snap.order);
        state.selectedId = snap.selectedId;
        state.patchCache.clear(); // patches depend on original rects; rebuild lazily
        renderTextList();
        syncEditorForm();
        draw();
        updateUndoRedoButtons();
    }

    function pushHistory(reason = '') {
        const s = snapshot();
        history.past.push(s);
        if (history.past.length > history.max) history.past.shift();
        history.future = [];
        updateUndoRedoButtons();
    }

    function canUndo() { return history.past.length > 1; }
    function canRedo() { return history.future.length > 0; }

    function undo() {
        if (!canUndo()) return;
        const current = history.past.pop();
        history.future.push(current);
        const prev = history.past[history.past.length - 1];
        restoreSnap(prev);
        showHint('↩ Undo');
    }

    function redo() {
        if (!canRedo()) return;
        const next = history.future.pop();
        history.past.push(next);
        restoreSnap(next);
        showHint('↪ Redo');
    }

    function updateUndoRedoButtons() {
        undoBtn.disabled = !canUndo();
        redoBtn.disabled = !canRedo();
    }

    // ====== UTIL ======
    function clamp(v, a, b){ return Math.max(a, Math.min(b, v)); }

    function hexToRgb(hex) {
        const h = (hex || '#000000').replace('#','').trim();
        const full = h.length === 3 ? h.split('').map(c=>c+c).join('') : h;
        const n = parseInt(full, 16);
        return { r:(n>>16)&255, g:(n>>8)&255, b:n&255 };
    }

    function rgbToHex(r,g,b) {
        const to = (x)=>x.toString(16).padStart(2,'0');
        return '#' + to(r) + to(g) + to(b);
    }

    function luminance(r,g,b){
        return 0.2126*r + 0.7152*g + 0.0722*b;
    }

    function colorDist(a,b){
        const dr=a.r-b.r, dg=a.g-b.g, db=a.b-b.b;
        return Math.sqrt(dr*dr+dg*dg+db*db);
    }

    function isTextInputFocused() {
        const t = document.activeElement?.tagName;
        return t === 'TEXTAREA' || t === 'INPUT';
    }

    function padRect(rect, pad){
        const x = clamp(Math.floor(rect.x - pad), 0, canvas.width-1);
        const y = clamp(Math.floor(rect.y - pad), 0, canvas.height-1);
        const w = clamp(Math.ceil(rect.width + pad*2), 1, canvas.width - x);
        const h = clamp(Math.ceil(rect.height + pad*2), 1, canvas.height - y);
        return { x,y,width:w,height:h };
    }

    function getBlockById(id){
        return state.blocks.find(b => b.id === id) || null;
    }

    function getVisibleRect(block){
        // If edited/moved/deleted we use current rect for hit-test.
        // If untouched, we still use original OCR rect.
        if (block.dirty) return { x:block.x, y:block.y, width:block.width, height:block.height };
        return { x:block.original.x, y:block.original.y, width:block.original.width, height:block.original.height };
    }

    function bringToFront(id){
        const idx = state.order.indexOf(id);
        if (idx >= 0) state.order.splice(idx, 1);
        state.order.push(id);
    }

    // ====== IMAGE LOAD + DETECT ======
    loadImage();

    function loadImage() {
        originalImage = new Image();
        originalImage.crossOrigin = 'anonymous';

        originalImage.onload = () => {
            canvas.width = originalImage.width;
            canvas.height = originalImage.height;

            srcCanvas.width = originalImage.width;
            srcCanvas.height = originalImage.height;
            srcCtx.drawImage(originalImage, 0, 0);

            draw();
            detectText();
        };

        originalImage.onerror = () => {
            alert('Failed to load image.');
            loadingOverlay.classList.add('hidden');
        };

        originalImage.src = IMAGE_URL;
    }

    async function detectText() {
        try {
            const res = await fetch(DETECT_TEXT_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ filename: FILENAME })
            });

            const data = await res.json();
            if (!res.ok) throw new Error(data.error || 'Detection failed');

            const raw = Array.isArray(data.textBlocks) ? data.textBlocks : [];
            state.blocks = raw.map((b, i) => {
                const id = (b.id != null ? String(b.id) : String(i+1));
                const x = Number(b.x ?? 0);
                const y = Number(b.y ?? 0);
                const w = Math.max(1, Number(b.width ?? 50));
                const h = Math.max(1, Number(b.height ?? 20));

                // Guess initial font size if backend doesn’t provide.
                const guessedSize = b.fontSize ? Number(b.fontSize) : Math.max(10, Math.round(h * 0.80));

                return {
                    id,
                    text: String(b.text ?? ''),
                    x, y, width:w, height:h,
                    original: { x, y, width:w, height:h },

                    fontFamily: String(b.fontFamily ?? 'Arial'),
                    fontSize: guessedSize,
                    color: b.color ? String(b.color) : null,

                    bold: !!b.bold,
                    italic: !!b.italic,
                    underline: !!b.underline,
                    align: String(b.align ?? 'left'),

                    dirty: false,
                    deleted: false,
                };
            });

            state.order = state.blocks.map(b => b.id);

            // Auto detect color for each block (so not only black)
            // Do it in small chunks to avoid UI freeze.
            autoDetectColorsInChunks();

            loadingOverlay.classList.add('hidden');
            downloadBtn.disabled = false;

            if (state.blocks.length > 0) {
                infoBox.style.display = 'none';
                textBlocksSection.style.display = 'block';
                renderTextList();
                pushHistory('init');
                showHint('✨ Click a text to edit. Drag to move. Undo/Redo supported.');
            } else {
                alert('No text detected in image.');
            }

            draw();
            updateUndoRedoButtons();
        } catch (e) {
            console.error(e);
            alert('Failed to detect text: ' + e.message);
            loadingOverlay.classList.add('hidden');
            downloadBtn.disabled = false;
        }
    }

    // ====== COLOR DETECTION (fix “only black color works”) ======
    function estimateBackgroundFromBorder(imgData) {
        const { width:w, height:h, data } = imgData;

        // sample border pixels
        const samples = [];
        const step = Math.max(1, Math.floor(Math.min(w,h) / 20));

        function pushPixel(px, py){
            const i = (py*w + px) * 4;
            samples.push({ r:data[i], g:data[i+1], b:data[i+2] });
        }

        for (let x=0; x<w; x+=step) { pushPixel(x,0); pushPixel(x,h-1); }
        for (let y=0; y<h; y+=step) { pushPixel(0,y); pushPixel(w-1,y); }

        const mean = { r:0,g:0,b:0 };
        for (const s of samples){ mean.r+=s.r; mean.g+=s.g; mean.b+=s.b; }
        mean.r/=samples.length; mean.g/=samples.length; mean.b/=samples.length;

        let varSum = 0;
        for (const s of samples){
            const d = colorDist(s, mean);
            varSum += d*d;
        }
        const variance = varSum / samples.length;

        return { mean, variance };
    }

    function estimateTextColor(block) {
        const rect = padRect(block.original, 2);
        const img = srcCtx.getImageData(rect.x, rect.y, rect.width, rect.height);
        const bg = estimateBackgroundFromBorder(img);
        const bgLum = luminance(bg.mean.r, bg.mean.g, bg.mean.b);

        const { width:w, height:h, data } = img;
        const candidates = [];

        // Decide if text is darker than bg or lighter than bg
        // sample a few pixels inside to check spread
        // We pick pixels that are far from background color.
        const threshold = Math.max(18, Math.sqrt(bg.variance) * 1.2);

        for (let y=1; y<h-1; y++) {
            for (let x=1; x<w-1; x++) {
                const i = (y*w + x) * 4;
                const px = { r:data[i], g:data[i+1], b:data[i+2] };
                const dist = colorDist(px, bg.mean);
                if (dist > threshold) {
                    candidates.push(px);
                }
            }
        }

        if (candidates.length < 20) {
            // fallback: choose contrasting color (black/white) based on bg
            return bgLum > 140 ? '#111111' : '#ffffff';
        }

        // Use median of candidates (robust)
        const rs = candidates.map(p=>p.r).sort((a,b)=>a-b);
        const gs = candidates.map(p=>p.g).sort((a,b)=>a-b);
        const bs = candidates.map(p=>p.b).sort((a,b)=>a-b);
        const mid = Math.floor(candidates.length/2);

        return rgbToHex(rs[mid], gs[mid], bs[mid]);
    }

    function autoDetectColorsInChunks() {
        let i = 0;
        const blocks = state.blocks;

        function step() {
            const start = performance.now();
            while (i < blocks.length && (performance.now() - start) < 12) {
                const b = blocks[i];
                if (!b.color) b.color = estimateTextColor(b);
                i++;
            }
            draw();
            renderTextList();
            if (i < blocks.length) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    }

    // ====== INPAINT PATCH (fix “background block becomes dominant”) ======
    function buildTextMask(imgData, bgMean) {
        const { width:w, height:h, data } = imgData;
        const mask = new Uint8Array(w*h);

        // threshold based on distance from bg
        // slightly more aggressive to catch antialias edges
        let thr = 24;

        for (let y=0; y<h; y++) {
            for (let x=0; x<w; x++) {
                const i = (y*w + x) * 4;
                const px = { r:data[i], g:data[i+1], b:data[i+2] };
                const d = colorDist(px, bgMean);
                if (d > thr) mask[y*w + x] = 1;
            }
        }

        // simple dilation to cover edges (1px)
        const out = new Uint8Array(w*h);
        out.set(mask);
        for (let y=1; y<h-1; y++) {
            for (let x=1; x<w-1; x++) {
                const idx = y*w + x;
                if (mask[idx]) continue;
                if (
                    mask[idx-1] || mask[idx+1] ||
                    mask[idx-w] || mask[idx+w] ||
                    mask[idx-w-1] || mask[idx-w+1] ||
                    mask[idx+w-1] || mask[idx+w+1]
                ) out[idx] = 1;
            }
        }

        return out;
    }

    function inpaintDiffusion(imgData, mask, bgMean, iterations = 35) {
        const w = imgData.width, h = imgData.height;
        const src = new Uint8ClampedArray(imgData.data); // working buffer
        const dst = new Uint8ClampedArray(src.length);

        // init masked pixels to background mean
        for (let y=0; y<h; y++){
            for (let x=0; x<w; x++){
                const m = mask[y*w + x];
                if (!m) continue;
                const i = (y*w + x) * 4;
                src[i]   = bgMean.r;
                src[i+1] = bgMean.g;
                src[i+2] = bgMean.b;
                src[i+3] = 255;
            }
        }

        const neighbors = [
            [-1,0],[1,0],[0,-1],[0,1],
            [-1,-1],[1,-1],[-1,1],[1,1],
        ];

        for (let it=0; it<iterations; it++){
            dst.set(src);
            for (let y=1; y<h-1; y++){
                for (let x=1; x<w-1; x++){
                    const idx = y*w + x;
                    if (!mask[idx]) continue;

                    let sr=0, sg=0, sb=0, c=0;
                    for (const [dx,dy] of neighbors){
                        const nx = x+dx, ny = y+dy;
                        const nidx = ny*w + nx;
                        if (mask[nidx]) continue;
                        const ni = nidx * 4;
                        sr += src[ni];
                        sg += src[ni+1];
                        sb += src[ni+2];
                        c++;
                    }
                    if (c > 0) {
                        const i = idx * 4;
                        dst[i]   = Math.round(sr/c);
                        dst[i+1] = Math.round(sg/c);
                        dst[i+2] = Math.round(sb/c);
                        dst[i+3] = 255;
                    }
                }
            }
            src.set(dst);
        }

        imgData.data.set(src);
        return imgData;
    }

    function getErasePatchCanvas(block) {
        // patch is based on ORIGINAL rect only (we remove original text from original position)
        // cache it
        if (state.patchCache.has(block.id)) return state.patchCache.get(block.id);

        const rect = padRect(block.original, 3);
        const img = srcCtx.getImageData(rect.x, rect.y, rect.width, rect.height);
        const bg = estimateBackgroundFromBorder(img);
        const mask = buildTextMask(img, bg.mean);
        const cleaned = inpaintDiffusion(img, mask, bg.mean, 35);

        const pc = document.createElement('canvas');
        pc.width = rect.width;
        pc.height = rect.height;
        const pctx = pc.getContext('2d', { willReadFrequently:true });
        pctx.putImageData(cleaned, 0, 0);

        const entry = { x:rect.x, y:rect.y, w:rect.width, h:rect.height, canvas:pc };
        state.patchCache.set(block.id, entry);
        return entry;
    }

    // ====== DRAW ======
    function draw() {
        if (!originalImage) return;

        ctx.clearRect(0,0,canvas.width,canvas.height);
        ctx.drawImage(originalImage, 0, 0);

        // 1) erase original text only for blocks that are dirty or deleted (so untouched blocks stay 100% original)
        for (const b of state.blocks) {
            if (b.deleted || b.dirty) {
                const patch = getErasePatchCanvas(b);
                ctx.drawImage(patch.canvas, patch.x, patch.y);
            }
        }

        // 2) draw edited text overlays in correct layer order
        for (const id of state.order) {
            const b = getBlockById(id);
            if (!b || b.deleted) continue;
            if (!b.dirty) continue; // untouched: keep original pixels
            drawTextBlock(b);
        }

        // 3) selection outline (always on top)
        if (state.selectedId) {
            const b = getBlockById(state.selectedId);
            if (b && !b.deleted) {
                const r = getVisibleRect(b);
                ctx.save();
                ctx.strokeStyle = '#667eea';
                ctx.lineWidth = 3;
                ctx.setLineDash([8,4]);
                ctx.strokeRect(r.x - 4, r.y - 4, r.width + 8, r.height + 8);
                ctx.restore();
            }
        }
    }

    function drawTextBlock(b) {
        ctx.save();

        const weight = b.bold ? '700' : '400';
        const style  = b.italic ? 'italic' : 'normal';

        ctx.fillStyle = b.color || '#111111';
        ctx.font = `${style} ${weight} ${b.fontSize}px ${b.fontFamily}`;
        ctx.textBaseline = 'top';
        ctx.textAlign = b.align || 'left';

        const lines = String(b.text || '').split('\n');
        const lineHeight = Math.max(1, b.fontSize * 1.2);

        // x/y always store bounding-box top-left
        let xPos = b.x;
        if (b.align === 'center') xPos = b.x + (b.width / 2);
        else if (b.align === 'right') xPos = b.x + b.width;

        for (let i=0; i<lines.length; i++){
            const line = lines[i];
            const yPos = b.y + (i * lineHeight);
            ctx.fillText(line, xPos, yPos);

            if (b.underline) {
                const metrics = ctx.measureText(line);
                let ux = xPos;
                if (b.align === 'center') ux -= metrics.width / 2;
                else if (b.align === 'right') ux -= metrics.width;

                ctx.beginPath();
                ctx.moveTo(ux, yPos + b.fontSize + 1);
                ctx.lineTo(ux + metrics.width, yPos + b.fontSize + 1);
                ctx.strokeStyle = b.color || '#111111';
                ctx.lineWidth = Math.max(1, b.fontSize / 18);
                ctx.stroke();
            }
        }

        ctx.restore();
    }

    function recalcBlockBox(b) {
        // keep box consistent with text (multi-line aware)
        ctx.save();
        const weight = b.bold ? '700' : '400';
        const style  = b.italic ? 'italic' : 'normal';
        ctx.font = `${style} ${weight} ${b.fontSize}px ${b.fontFamily}`;

        const lines = String(b.text || '').split('\n');
        let maxW = 0;
        for (const line of lines) {
            const w = ctx.measureText(line).width;
            if (w > maxW) maxW = w;
        }
        const pad = 6; // small, not a background rectangle
        const lineHeight = Math.max(1, b.fontSize * 1.2);

        b.width  = Math.max(10, Math.ceil(maxW + pad));
        b.height = Math.max(10, Math.ceil(lines.length * lineHeight));

        ctx.restore();
    }

    // ====== UI LIST ======
    function escapeHtml(text){
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function renderTextList() {
        textBlocksList.innerHTML = '';

        const visibleBlocks = state.blocks.filter(b => !b.deleted);
        // keep list stable in original detection order, not draw order
        visibleBlocks.forEach((b, idx) => {
            const item = document.createElement('div');
            item.className = 'text-item' + (b.id === state.selectedId ? ' active' : '');

            const editedBadge = b.dirty ? `<span class="badge-edited">edited</span>` : ``;

            item.innerHTML = `
                <div class="text-item-content">${escapeHtml((b.text || '').slice(0,120))}</div>
                <div class="text-item-meta">
                    <span>#${idx+1}</span>
                    <span>•</span>
                    <span>${escapeHtml(b.fontFamily)} ${b.fontSize}px</span>
                    ${editedBadge ? `<span style="margin-left:auto;">${editedBadge}</span>` : ``}
                </div>
                <div class="text-item-delete" data-id="${b.id}">×</div>
            `;

            item.onclick = (e) => {
                if (!e.target.classList.contains('text-item-delete')) selectBlock(b.id, true);
            };

            item.querySelector('.text-item-delete').onclick = (e) => {
                e.stopPropagation();
                deleteBlock(b.id);
            };

            textBlocksList.appendChild(item);
        });
    }

    // ====== SELECTION / EDIT FORM ======
    function selectBlock(id, bringFront = false) {
        const b = getBlockById(id);
        if (!b || b.deleted) return;

        if (bringFront) {
            // selection should always be top layer (your issue #1)
            // only push history if ordering changes
            const before = state.order.join('|');
            bringToFront(id);
            const after = state.order.join('|');
            if (before !== after) pushHistory('bring-front');
        }

        state.selectedId = id;
        editorForm.classList.add('active');
        infoBox.style.display = 'none';

        syncEditorForm();
        renderTextList();
        draw();
    }

    function deselect() {
        state.selectedId = null;
        editorForm.classList.remove('active');
        if (state.blocks.filter(b=>!b.deleted).length === 0) infoBox.style.display = 'block';
        renderTextList();
        draw();
    }

    function syncEditorForm() {
        if (!state.selectedId) return;
        const b = getBlockById(state.selectedId);
        if (!b || b.deleted) return;

        textInput.value = b.text;
        sizeSlider.value = b.fontSize;
        sizeDisplay.textContent = b.fontSize;

        const col = b.color || '#111111';
        colorPicker.value = col;
        colorDisplay.textContent = col;

        boldBtn.classList.toggle('active', !!b.bold);
        italicBtn.classList.toggle('active', !!b.italic);
        underlineBtn.classList.toggle('active', !!b.underline);

        document.querySelectorAll('.font-item').forEach(item => {
            item.classList.toggle('active', item.dataset.font === b.fontFamily);
        });

        document.querySelectorAll('.align-btn').forEach(item => {
            item.classList.toggle('active', item.dataset.align === (b.align || 'left'));
        });
    }

    // ====== APPLY / DELETE ======
    applyBtn.onclick = () => {
        if (!state.selectedId) return;
        const b = getBlockById(state.selectedId);
        if (!b || b.deleted) return;

        pushHistory('apply');

        const activeFont = document.querySelector('.font-item.active');
        const activeAlign = document.querySelector('.align-btn.active');

        b.text = textInput.value;
        b.fontFamily = activeFont ? activeFont.dataset.font : b.fontFamily;
        b.fontSize = parseInt(sizeSlider.value, 10) || b.fontSize;
        b.color = colorPicker.value || b.color;

        b.bold = boldBtn.classList.contains('active');
        b.italic = italicBtn.classList.contains('active');
        b.underline = underlineBtn.classList.contains('active');
        b.align = activeAlign ? activeAlign.dataset.align : (b.align || 'left');

        // mark edited
        b.dirty = true;

        recalcBlockBox(b);

        // ensure selected stays on top
        bringToFront(b.id);

        renderTextList();
        draw();
        updateUndoRedoButtons();
        showHint('✓ Applied (background preserved, no blocks)');
    };

    function deleteBlock(id) {
        const b = getBlockById(id);
        if (!b || b.deleted) return;

        pushHistory('delete');
        b.deleted = true;
        b.dirty = true; // ensures original pixels will be removed via patch
        if (state.selectedId === id) state.selectedId = null;

        editorForm.classList.remove('active');

        renderTextList();
        draw();
        updateUndoRedoButtons();
        showHint('🗑 Deleted (original text removed)');
    }

    deleteBtn.onclick = () => {
        if (!state.selectedId) return;
        deleteBlock(state.selectedId);
    };

    // ====== CONTROLS ======
    sizeSlider.oninput = () => { sizeDisplay.textContent = sizeSlider.value; };
    colorPicker.oninput = () => { colorDisplay.textContent = colorPicker.value; };

    document.querySelectorAll('.font-item').forEach(item => {
        item.onclick = () => {
            document.querySelectorAll('.font-item').forEach(i => i.classList.remove('active'));
            item.classList.add('active');
        };
    });

    document.querySelectorAll('.style-btn').forEach(btn => {
        btn.onclick = () => btn.classList.toggle('active');
    });

    document.querySelectorAll('.align-btn').forEach(btn => {
        btn.onclick = () => {
            document.querySelectorAll('.align-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        };
    });

    document.querySelectorAll('.position-btn').forEach(btn => {
        btn.onclick = () => moveSelected(btn.dataset.dir);
    });

    function moveSelected(dir) {
        if (!state.selectedId) return;
        const b = getBlockById(state.selectedId);
        if (!b || b.deleted) return;

        pushHistory('move');
        b.dirty = true;
        const step = 5;
        if (dir === 'up') b.y -= step;
        if (dir === 'down') b.y += step;
        if (dir === 'left') b.x -= step;
        if (dir === 'right') b.x += step;

        b.x = clamp(b.x, 0, canvas.width - 1);
        b.y = clamp(b.y, 0, canvas.height - 1);

        bringToFront(b.id);
        renderTextList();
        draw();
        updateUndoRedoButtons();
    }

    // ====== CANVAS HIT TEST + DRAG ======
    function getCanvasXY(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;
        return {
            x: (e.clientX - rect.left) * scaleX,
            y: (e.clientY - rect.top) * scaleY
        };
    }

    function hitTest(x, y) {
        // topmost first = reverse draw order
        for (let i = state.order.length - 1; i >= 0; i--) {
            const id = state.order[i];
            const b = getBlockById(id);
            if (!b || b.deleted) continue;
            const r = getVisibleRect(b);
            if (x >= r.x && x <= r.x + r.width && y >= r.y && y <= r.y + r.height) {
                return b;
            }
        }
        // also allow selecting untouched blocks by their original rect
        // (already covered because getVisibleRect uses original when not dirty)
        return null;
    }

    canvas.addEventListener('mousedown', (e) => {
        const { x, y } = getCanvasXY(e);
        const hit = hitTest(x, y);

        if (!hit) {
            deselect();
            return;
        }

        // select and bring to front (your issue #1)
        selectBlock(hit.id, true);

        // start drag
        pushHistory('drag-start');
        state.drag.on = true;
        state.drag.id = hit.id;

        const b = getBlockById(hit.id);
        // when dragging, we convert to "dirty" so original text gets removed and overlay is used
        if (!b.dirty) {
            b.dirty = true;
            recalcBlockBox(b);
        }

        const r = getVisibleRect(b);
        state.drag.offsetX = x - r.x;
        state.drag.offsetY = y - r.y;

        canvas.style.cursor = 'grabbing';
    });

    canvas.addEventListener('mousemove', (e) => {
        if (!state.drag.on || !state.drag.id) return;
        const b = getBlockById(state.drag.id);
        if (!b || b.deleted) return;

        const { x, y } = getCanvasXY(e);

        b.x = clamp(x - state.drag.offsetX, 0, canvas.width - b.width);
        b.y = clamp(y - state.drag.offsetY, 0, canvas.height - b.height);

        bringToFront(b.id);
        draw();
    });

    function endDrag() {
        if (!state.drag.on) return;
        state.drag.on = false;
        state.drag.id = null;
        canvas.style.cursor = 'default';
        renderTextList();
        draw();
        updateUndoRedoButtons();
    }

    canvas.addEventListener('mouseup', endDrag);
    canvas.addEventListener('mouseleave', endDrag);

    // ====== KEYBOARD (move + undo/redo shortcuts) ======
    document.addEventListener('keydown', (e) => {
        const isMac = navigator.platform.toUpperCase().includes('MAC');
        const ctrlOrCmd = isMac ? e.metaKey : e.ctrlKey;

        // Undo / Redo
        if (ctrlOrCmd && !isTextInputFocused()) {
            if (e.key.toLowerCase() === 'z' && !e.shiftKey) {
                e.preventDefault();
                undo();
                return;
            }
            if ((e.key.toLowerCase() === 'y') || (e.key.toLowerCase() === 'z' && e.shiftKey)) {
                e.preventDefault();
                redo();
                return;
            }
        }

        // Arrow move (only when not typing)
        if (!state.selectedId) return;
        if (isTextInputFocused()) return;

        if (['ArrowUp','ArrowDown','ArrowLeft','ArrowRight'].includes(e.key)) {
            e.preventDefault();
            const dir = e.key.replace('Arrow','').toLowerCase();
            moveSelected(dir);
        }

        if (e.key === 'Escape') deselect();
    });

    undoBtn.onclick = undo;
    redoBtn.onclick = redo;

    // ====== DOWNLOAD ======
    downloadBtn.onclick = async () => {
        try {
            downloadBtn.disabled = true;
            downloadBtn.innerHTML = '⏳ Processing...';

            // ensure latest draw is rendered
            draw();

            const imageData = canvas.toDataURL('image/png', 1.0);

            const res = await fetch(DOWNLOAD_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ image: imageData, filename: FILENAME })
            });

            if (!res.ok) throw new Error('Download failed');

            const blob = await res.blob();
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
            showHint('✅ Downloaded');
        } catch (e) {
            alert('Download failed. Please try again.');
            downloadBtn.disabled = false;
            downloadBtn.innerHTML = '⬇ Download';
        }
    };

    // ====== HINT ======
    function showHint(msg){
        hintBadge.textContent = msg;
        hintBadge.classList.add('show');
        setTimeout(()=>hintBadge.classList.remove('show'), 2500);
    }

})();
</script>
</body>
</html>
