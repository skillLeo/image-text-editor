<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PhoText Editor - Professional Text Editor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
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

        .header {
            background: linear-gradient(135deg, #1a1d26 0%, #0f1116 100%);
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, .5);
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
            align-items: center;
        }

        .btn {
            padding: 11px 24px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .3s ease;
            font-family: 'Inter', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            box-shadow: 0 4px 15px rgba(102, 126, 234, .4);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, .6);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, .06);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .12);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, .1);
        }

        .btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .main-layout {
            display: flex;
            height: calc(100vh - 70px);
        }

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
            box-shadow: 0 20px 80px rgba(0, 0, 0, .8);
            border-radius: 12px;
            overflow: hidden;
        }

        #editorCanvas {
            display: block;
            max-width: calc(100vw - 480px);
            max-height: calc(100vh - 180px);
            width: auto;
            height: auto;
            cursor: default;
        }

        .sidebar {
            width: 400px;
            background: #1a1d26;
            border-left: 1px solid rgba(255, 255, 255, .08);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-header {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            background: rgba(0, 0, 0, .3);
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .sidebar-content::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .15);
            border-radius: 3px;
        }

        .info-box {
            background: linear-gradient(135deg, rgba(102, 126, 234, .15) 0%, rgba(118, 75, 162, .15) 100%);
            border: 1px solid rgba(102, 126, 234, .3);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .info-title {
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 10px;
        }

        .info-text {
            font-size: 13px;
            line-height: 1.6;
            color: rgba(255, 255, 255, .7);
        }

        .section-title {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, .4);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 12px;
        }

        .text-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 24px;
        }

        .text-item {
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 10px;
            padding: 12px 14px;
            cursor: pointer;
            transition: all .25s ease;
            position: relative;
        }

        .text-item:hover {
            background: rgba(102, 126, 234, .12);
            border-color: rgba(102, 126, 234, .4);
            transform: translateX(4px);
        }

        .text-item.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, .25) 0%, rgba(118, 75, 162, .25) 100%);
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
            color: rgba(255, 255, 255, .4);
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .badge-edited {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 2px 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
            color: rgba(255, 255, 255, .75);
        }

        .text-item-delete {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 24px;
            height: 24px;
            background: rgba(255, 59, 48, .2);
            border: 1px solid rgba(255, 59, 48, .4);
            border-radius: 6px;
            display: none;
            align-items: center;
            justify-content: center;
            color: #ff3b30;
            font-size: 14px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .text-item:hover .text-item-delete {
            display: flex;
        }

        .text-item-delete:hover {
            background: rgba(255, 59, 48, .3);
        }

        .editor-form {
            display: none;
        }

        .editor-form.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, .5);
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

        textarea.input-field,
        input.input-field {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #fff;
            transition: all .3s ease;
        }

        textarea.input-field {
            resize: vertical;
            min-height: 100px;
            line-height: 1.6;
        }

        textarea.input-field:focus,
        input.input-field:focus {
            outline: none;
            background: rgba(255, 255, 255, .08);
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, .15);
        }

        .font-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .font-item {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all .25s ease;
            font-size: 13px;
            color: rgba(255, 255, 255, .7);
        }

        .font-item:hover {
            background: rgba(255, 255, 255, .1);
        }

        .font-item.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, .25) 0%, rgba(118, 75, 162, .25) 100%);
            border-color: #667eea;
            color: #fff;
        }

        .style-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .style-btn {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all .25s ease;
            font-size: 13px;
            color: rgba(255, 255, 255, .7);
            font-weight: 600;
        }

        .style-btn:hover {
            background: rgba(255, 255, 255, .1);
        }

        .style-btn.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, .25) 0%, rgba(118, 75, 162, .25) 100%);
            border-color: #667eea;
            color: #fff;
        }

        .align-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .align-btn {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            padding: 10px;
            cursor: pointer;
            transition: all .25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .align-btn:hover {
            background: rgba(255, 255, 255, .1);
        }

        .align-btn.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, .25) 0%, rgba(118, 75, 162, .25) 100%);
            border-color: #667eea;
        }

        .position-controls {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .position-btn {
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            transition: all .2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: rgba(255, 255, 255, .7);
        }

        .position-btn:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .position-btn:active {
            transform: scale(.95);
        }

        input[type="range"] {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, .1);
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
            box-shadow: 0 2px 8px rgba(102, 126, 234, .5);
        }

        .color-row {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        input[type="color"] {
            width: 50px;
            height: 50px;
            border: 2px solid rgba(255, 255, 255, .12);
            border-radius: 10px;
            cursor: pointer;
            background: transparent;
        }

        .color-display {
            flex: 1;
            height: 50px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            color: #fff;
            transition: all .3s ease;
        }

        .btn-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-apply {
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .3s ease;
            box-shadow: 0 4px 20px rgba(102, 126, 234, .4);
        }

        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, .6);
        }

        .btn-delete {
            padding: 16px;
            background: rgba(255, 59, 48, .15);
            color: #ff3b30;
            border: 1px solid rgba(255, 59, 48, .3);
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .3s ease;
        }

        .btn-delete:hover {
            background: rgba(255, 59, 48, .25);
            transform: translateY(-2px);
        }

        .loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 17, 22, .98);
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
            border: 4px solid rgba(255, 255, 255, .1);
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
            color: rgba(255, 255, 255, .5);
        }

        .hint-badge {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, .9);
            backdrop-filter: blur(10px);
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 13px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .5);
            z-index: 50;
            display: none;
            animation: fadeIn .3s ease;
        }

        .hint-badge.show {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        @media (max-width:1024px) {
            .main-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-left: none;
                border-top: 1px solid rgba(255, 255, 255, .08);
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
                <div class="loading-subtext">Detecting text with 100% accurate colors & sizes</div>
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
                        • Edit from right panel (live)<br>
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
                            <div class="font-item" data-font="Arial" style="font-family: Arial;">Arial</div>
                            <div class="font-item" data-font="Helvetica" style="font-family: Helvetica;">Helvetica</div>
                            <div class="font-item" data-font="Times New Roman" style="font-family:'Times New Roman';">
                                Times</div>
                            <div class="font-item" data-font="Courier New" style="font-family:'Courier New';">Courier
                            </div>
                            <div class="font-item" data-font="Georgia" style="font-family: Georgia;">Georgia</div>
                            <div class="font-item" data-font="Verdana" style="font-family: Verdana;">Verdana</div>
                            <div class="font-item" data-font="Inter" style="font-family: Inter;">Inter</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-label">
                            <span>Font Size (Original)</span>
                            <span class="form-value"><span id="sizeDisplay">16</span>px</span>
                        </div>
                        <input type="range" id="sizeSlider" min="8" max="120" value="16">
                    </div>

                    <div class="form-group">
                        <div class="form-label">Text Style</div>
                        <div class="style-grid">
                            <div class="style-btn" id="boldBtn" data-style="bold" style="font-weight:700;">B</div>
                            <div class="style-btn" id="italicBtn" data-style="italic" style="font-style:italic;">I</div>
                            <div class="style-btn" id="underlineBtn" data-style="underline"
                                style="text-decoration:underline;">U</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-label">Text Alignment</div>
                        <div class="align-grid">
                            <div class="align-btn" data-align="left">⬅</div>
                            <div class="align-btn" data-align="center">↕</div>
                            <div class="align-btn" data-align="right">➡</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-label">Move Position (Arrow Keys)</div>
                        <div class="position-controls">
                            <div></div>
                            <div class="position-btn" data-dir="up">↑</div>
                            <div></div>
                            <div class="position-btn" data-dir="left">←</div>
                            <div></div>
                            <div class="position-btn" data-dir="right">→</div>
                            <div></div>
                            <div class="position-btn" data-dir="down">↓</div>
                            <div></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-label">
                            <span>Text Color (Original)</span>
                            <span class="form-value" id="colorLabel">#000000</span>
                        </div>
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
  const colorLabel = document.getElementById('colorLabel');

  const applyBtn = document.getElementById('applyBtn');
  const deleteBtn = document.getElementById('deleteBtn');
  const boldBtn = document.getElementById('boldBtn');
  const italicBtn = document.getElementById('italicBtn');
  const underlineBtn = document.getElementById('underlineBtn');

  let originalImage = null;

  // Offscreen source canvas for pixel sampling
  const srcCanvas = document.createElement('canvas');
  const srcCtx = srcCanvas.getContext('2d', { willReadFrequently: true });

  // ===== IMPORTANT FIX (YOUR ISSUE) =====
  // 1) NEVER apply font-family / bold / italic / underline from API automatically.
  // 2) NEVER auto-activate font/style buttons in sidebar unless USER clicked them.
  // 3) When user edits text/size/color/move, keep ORIGINAL style (auto-detected font family) until user explicitly changes from sidebar.
  const FONT_CANDIDATES_BASE = [
    'Arial', 'Helvetica', 'Times New Roman', 'Courier New', 'Georgia', 'Verdana',
    'Tahoma', 'Trebuchet MS', 'Calibri', 'Segoe UI', 'Inter'
  ];

  // ====== STATE ======
  const state = {
    blocks: [],
    order: [],
    selectedId: null,
    drag: { on: false, id: null, offsetX: 0, offsetY: 0 },
    patchCache: new Map(),
  };

  let pendingDrag = null;
  const DRAG_THRESHOLD = 3;

  const editSession = { active: false, id: null };

  // ====== HISTORY ======
  const history = { past: [], future: [], max: 80 };

  function deepClone(obj) { return JSON.parse(JSON.stringify(obj)); }

  function snapshot() {
    return { blocks: deepClone(state.blocks), order: deepClone(state.order), selectedId: state.selectedId };
  }

  function restoreSnap(snap) {
    state.blocks = deepClone(snap.blocks);
    state.order = deepClone(snap.order);
    state.selectedId = snap.selectedId;
    state.patchCache.clear();
    editSession.active = false;
    editSession.id = null;
    renderTextList();
    syncEditorForm();
    requestDraw();
    updateUndoRedoButtons();
  }

  function pushHistory() {
    history.past.push(snapshot());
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
    restoreSnap(history.past[history.past.length - 1]);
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

  // ====== RAF DRAW/LIST ======
  let rafDraw = 0;
  function requestDraw() {
    if (rafDraw) return;
    rafDraw = requestAnimationFrame(() => { rafDraw = 0; draw(); });
  }

  let rafList = 0;
  function requestList() {
    if (rafList) return;
    rafList = requestAnimationFrame(() => { rafList = 0; renderTextList(); });
  }

  // ====== UTIL ======
  function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

  function luminance(r, g, b) { return 0.2126 * r + 0.7152 * g + 0.0722 * b; }

  function colorDist(a, b) {
    const dr = a.r - b.r, dg = a.g - b.g, db = a.b - b.b;
    return Math.sqrt(dr * dr + dg * dg + db * db);
  }

  function rgbToHex(r, g, b) {
    const to = (x) => Math.round(x).toString(16).padStart(2, '0');
    return '#' + to(r) + to(g) + to(b);
  }

  function hexToRgb(hex) {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? {
      r: parseInt(result[1], 16),
      g: parseInt(result[2], 16),
      b: parseInt(result[3], 16)
    } : null;
  }

  function isTextInputFocused() {
    const t = document.activeElement?.tagName;
    return t === 'TEXTAREA' || t === 'INPUT';
  }

  function padRect(rect, pad) {
    const x = clamp(Math.floor(rect.x - pad), 0, canvas.width - 1);
    const y = clamp(Math.floor(rect.y - pad), 0, canvas.height - 1);
    const w = clamp(Math.ceil(rect.width + pad * 2), 1, canvas.width - x);
    const h = clamp(Math.ceil(rect.height + pad * 2), 1, canvas.height - y);
    return { x, y, width: w, height: h };
  }

  function getBlockById(id) { return state.blocks.find(b => b.id === id) || null; }

  function getVisibleRect(b) {
    if (b.dirty) return { x: b.x, y: b.y, width: b.width, height: b.height };
    return { x: b.original.x, y: b.original.y, width: b.original.width, height: b.original.height };
  }

  function bringToFront(id) {
    const idx = state.order.indexOf(id);
    if (idx >= 0) state.order.splice(idx, 1);
    state.order.push(id);
  }

  // ====== ACCURATE COLOR / SIZE DETECTION ======
  function estimateBackgroundFromBorder(imgData) {
    const { width: w, height: h, data } = imgData;
    const samples = [];
    const step = Math.max(1, Math.floor(Math.min(w, h) / 40));
    const push = (x, y) => {
      const i = (y * w + x) * 4;
      samples.push({ r: data[i], g: data[i + 1], b: data[i + 2] });
    };

    for (let x = 0; x < w; x += step) { push(x, 0); push(x, h - 1); }
    for (let y = 0; y < h; y += step) { push(0, y); push(w - 1, y); }

    const mean = { r: 0, g: 0, b: 0 };
    for (const s of samples) { mean.r += s.r; mean.g += s.g; mean.b += s.b; }
    mean.r /= samples.length; mean.g /= samples.length; mean.b /= samples.length;

    let varSum = 0;
    for (const s of samples) { const d = colorDist(s, mean); varSum += d * d; }
    const variance = varSum / samples.length;

    return { mean, variance };
  }

  function getCropInfo(block, pad = 4) {
    const rect = padRect(block.original, pad);
    const img = srcCtx.getImageData(rect.x, rect.y, rect.width, rect.height);
    const bg = estimateBackgroundFromBorder(img);
    const threshold = Math.max(25, Math.sqrt(bg.variance) * 2.0);
    return { rect, img, bgMean: bg.mean, threshold };
  }

  function detectAccurateTextColorFromCrop(crop) {
    const { width: w, height: h, data } = crop.img;
    const textPixels = [];

    for (let y = 3; y < h - 3; y++) {
      for (let x = 3; x < w - 3; x++) {
        const i = (y * w + x) * 4;
        const px = { r: data[i], g: data[i + 1], b: data[i + 2] };
        if (colorDist(px, crop.bgMean) > crop.threshold) textPixels.push(px);
      }
    }

    if (textPixels.length < 20) {
      const bgLum = luminance(crop.bgMean.r, crop.bgMean.g, crop.bgMean.b);
      return bgLum > 128 ? '#000000' : '#ffffff';
    }

    const rs = textPixels.map(p => p.r).sort((a, b) => a - b);
    const gs = textPixels.map(p => p.g).sort((a, b) => a - b);
    const bs = textPixels.map(p => p.b).sort((a, b) => a - b);
    const mid = Math.floor(textPixels.length / 2);

    return rgbToHex(rs[mid], gs[mid], bs[mid]);
  }

  function detectAccurateFontSizeFromCrop(block, crop) {
    const { width: w, height: h, data } = crop.img;

    let minY = h, maxY = 0;
    let textPixelCount = 0;

    for (let y = 0; y < h; y++) {
      for (let x = 0; x < w; x++) {
        const i = (y * w + x) * 4;
        const px = { r: data[i], g: data[i + 1], b: data[i + 2] };
        if (colorDist(px, crop.bgMean) > crop.threshold) {
          if (y < minY) minY = y;
          if (y > maxY) maxY = y;
          textPixelCount++;
        }
      }
    }

    if (textPixelCount < 15) {
      return Math.max(12, Math.round(block.original.height * 0.88));
    }

    const exactTextHeight = maxY - minY + 1;
    const estimatedSize = Math.round(exactTextHeight * 0.90);
    return Math.max(10, Math.min(120, estimatedSize));
  }

  // ====== AUTO FONT FAMILY MATCH (NO UI AUTO-SELECT) ======
  function buildSampleMask(imgData, bgMean, threshold, step = 2) {
    const w = imgData.width, h = imgData.height, data = imgData.data;
    const sampleW = Math.ceil(w / step);
    const sampleH = Math.ceil(h / step);
    const mask = new Uint8Array(sampleW * sampleH);

    let k = 0;
    for (let y = 0; y < h; y += step) {
      for (let x = 0; x < w; x += step) {
        const i = (y * w + x) * 4;
        const px = { r: data[i], g: data[i + 1], b: data[i + 2] };
        mask[k++] = colorDist(px, bgMean) > threshold ? 1 : 0;
      }
    }
    return { mask, step, w, h, sampleW, sampleH };
  }

  function scoreMask(imgData, bgMean, threshold, sample) {
    const { mask: origMask, step, w, h } = sample;
    const data = imgData.data;

    let inter = 0, uni = 0;
    let k = 0;

    for (let y = 0; y < h; y += step) {
      for (let x = 0; x < w; x += step) {
        const i = (y * w + x) * 4;
        const px = { r: data[i], g: data[i + 1], b: data[i + 2] };
        const cand = colorDist(px, bgMean) > threshold ? 1 : 0;
        const o = origMask[k++];

        if (o | cand) uni++;
        if (o & cand) inter++;
      }
    }
    return uni ? (inter / uni) : 0;
  }

  function drawTextForMatch(tctx, text, fontSize, fontFamily, color, dx, dy) {
    tctx.save();
    tctx.fillStyle = color;
    tctx.font = `normal 400 ${fontSize}px ${fontFamily}`;
    tctx.textBaseline = 'top';
    tctx.textAlign = 'left';

    const lines = String(text || '').split('\n');
    const lineHeight = Math.max(1, fontSize * 1.2);

    for (let i = 0; i < lines.length; i++) {
      tctx.fillText(lines[i], dx, dy + i * lineHeight);
    }
    tctx.restore();
  }

  function detectBestFontFamily(block, crop) {
    const w = crop.img.width, h = crop.img.height;

    // Put OCR font (if any) first as a candidate, but we will NOT apply it automatically to UI.
    const candidates = [];
    if (block._ocrFontFamily && !candidates.includes(block._ocrFontFamily)) candidates.push(block._ocrFontFamily);
    for (const f of FONT_CANDIDATES_BASE) if (!candidates.includes(f)) candidates.push(f);

    const sample = buildSampleMask(crop.img, crop.bgMean, crop.threshold, 2);

    const testCanvas = document.createElement('canvas');
    testCanvas.width = w;
    testCanvas.height = h;
    const tctx = testCanvas.getContext('2d', { willReadFrequently: true });

    const offsets = [-2, -1, 0, 1, 2];

    let best = { family: 'Arial', score: -1 };

    for (const fam of candidates) {
      let bestFamScore = -1;

      for (const dy of offsets) {
        for (const dx of offsets) {
          // background
          tctx.clearRect(0, 0, w, h);
          tctx.fillStyle = rgbToHex(crop.bgMean.r, crop.bgMean.g, crop.bgMean.b);
          tctx.fillRect(0, 0, w, h);

          // render candidate
          drawTextForMatch(tctx, block.text, block.fontSize, fam, block.color, dx, dy);

          const out = tctx.getImageData(0, 0, w, h);
          const score = scoreMask(out, crop.bgMean, crop.threshold, sample);

          if (score > bestFamScore) bestFamScore = score;
          if (score > best.score) best = { family: fam, score };
          if (best.score > 0.92) return best.family; // early success
        }
      }
    }

    return best.family;
  }

  // ====== FREEZE DETECTED STYLE (BUT DO NOT AUTO-SELECT UI / DO NOT CHANGE BOLD/ITALIC) ======
  function ensureOriginalStyleReady(block) {
    if (block._styleReady) return;

    const crop = getCropInfo(block, 4);

    // exact color + size
    block.color = detectAccurateTextColorFromCrop(crop);
    block.fontSize = detectAccurateFontSizeFromCrop(block, crop);

    // auto match font-family only (no weight/style auto change)
    block._autoFontFamily = detectBestFontFamily(block, crop);

    block._styleReady = true;
  }

  function getEffectiveFontFamily(block) {
    // If user explicitly chose a font in side nav -> use it
    if (block._userFontFamily && block.fontFamily) return block.fontFamily;

    // Else use best auto match (looks like original)
    if (block._autoFontFamily) return block._autoFontFamily;

    // Fallback
    return 'Arial';
  }

  function getEffectiveWeight(block) {
    // Only user can change weight (bold). No auto-change.
    if (block._userBold) return block.bold ? '700' : '400';
    return '400';
  }

  function getEffectiveStyle(block) {
    // Only user can change italic. No auto-change.
    if (block._userItalic) return block.italic ? 'italic' : 'normal';
    return 'normal';
  }

  function getEffectiveUnderline(block) {
    // Only user can change underline. No auto-change.
    if (block._userUnderline) return !!block.underline;
    return false;
  }

  // ====== INPAINT PATCH ======
  function buildTextMask(imgData, bgMean) {
    const { width: w, height: h, data } = imgData;
    const mask = new Uint8Array(w * h);
    const thr = 28;

    for (let y = 0; y < h; y++) {
      for (let x = 0; x < w; x++) {
        const i = (y * w + x) * 4;
        const px = { r: data[i], g: data[i + 1], b: data[i + 2] };
        if (colorDist(px, bgMean) > thr) mask[y * w + x] = 1;
      }
    }

    const out = new Uint8Array(w * h);
    out.set(mask);
    for (let y = 1; y < h - 1; y++) {
      for (let x = 1; x < w - 1; x++) {
        const idx = y * w + x;
        if (mask[idx]) continue;
        if (
          mask[idx - 1] || mask[idx + 1] ||
          mask[idx - w] || mask[idx + w] ||
          mask[idx - w - 1] || mask[idx - w + 1] ||
          mask[idx + w - 1] || mask[idx + w + 1]
        ) out[idx] = 1;
      }
    }
    return out;
  }

  function inpaintDiffusion(imgData, mask, bgMean, iterations = 40) {
    const w = imgData.width, h = imgData.height;
    const src = new Uint8ClampedArray(imgData.data);
    const dst = new Uint8ClampedArray(src.length);

    for (let y = 0; y < h; y++) {
      for (let x = 0; x < w; x++) {
        if (!mask[y * w + x]) continue;
        const i = (y * w + x) * 4;
        src[i] = bgMean.r; src[i + 1] = bgMean.g; src[i + 2] = bgMean.b; src[i + 3] = 255;
      }
    }

    const neighbors = [[-1, 0], [1, 0], [0, -1], [0, 1], [-1, -1], [1, -1], [-1, 1], [1, 1]];

    for (let it = 0; it < iterations; it++) {
      dst.set(src);
      for (let y = 1; y < h - 1; y++) {
        for (let x = 1; x < w - 1; x++) {
          const idx = y * w + x;
          if (!mask[idx]) continue;

          let sr = 0, sg = 0, sb = 0, c = 0;
          for (const [dx, dy] of neighbors) {
            const nx = x + dx, ny = y + dy;
            const nidx = ny * w + nx;
            if (mask[nidx]) continue;
            const ni = nidx * 4;
            sr += src[ni]; sg += src[ni + 1]; sb += src[ni + 2]; c++;
          }
          if (c) {
            const i = idx * 4;
            dst[i] = Math.round(sr / c);
            dst[i + 1] = Math.round(sg / c);
            dst[i + 2] = Math.round(sb / c);
            dst[i + 3] = 255;
          }
        }
      }
      src.set(dst);
    }

    imgData.data.set(src);
    return imgData;
  }

  function getErasePatchCanvas(block) {
    if (state.patchCache.has(block.id)) return state.patchCache.get(block.id);

    const rect = padRect(block.original, 4);
    const img = srcCtx.getImageData(rect.x, rect.y, rect.width, rect.height);
    const bg = estimateBackgroundFromBorder(img);
    const mask = buildTextMask(img, bg.mean);
    const cleaned = inpaintDiffusion(img, mask, bg.mean, 40);

    const pc = document.createElement('canvas');
    pc.width = rect.width;
    pc.height = rect.height;
    pc.getContext('2d', { willReadFrequently: true }).putImageData(cleaned, 0, 0);

    const entry = { x: rect.x, y: rect.y, w: rect.width, h: rect.height, canvas: pc };
    state.patchCache.set(block.id, entry);
    return entry;
  }

  // ====== DRAW ======
  function draw() {
    if (!originalImage) return;

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(originalImage, 0, 0);

    for (const b of state.blocks) {
      if (b.deleted || b.dirty) {
        const patch = getErasePatchCanvas(b);
        ctx.drawImage(patch.canvas, patch.x, patch.y);
      }
    }

    for (const id of state.order) {
      const b = getBlockById(id);
      if (!b || b.deleted) continue;
      if (!b.dirty) continue;
      drawTextBlock(b);
    }

    if (state.selectedId) {
      const b = getBlockById(state.selectedId);
      if (b && !b.deleted) {
        const r = getVisibleRect(b);
        ctx.save();
        ctx.strokeStyle = '#667eea';
        ctx.lineWidth = 3;
        ctx.setLineDash([8, 4]);
        ctx.strokeRect(r.x - 4, r.y - 4, r.width + 8, r.height + 8);
        ctx.restore();
      }
    }
  }

  function drawTextBlock(b) {
    ctx.save();

    const family = getEffectiveFontFamily(b);
    const weight = getEffectiveWeight(b);
    const style = getEffectiveStyle(b);
    const underline = getEffectiveUnderline(b);

    ctx.fillStyle = b.color || '#000000';
    ctx.font = `${style} ${weight} ${b.fontSize}px ${family}`;
    ctx.textBaseline = 'top';
    ctx.textAlign = b.align || 'left';

    const lines = String(b.text || '').split('\n');
    const lineHeight = Math.max(1, b.fontSize * 1.2);

    let xPos = b.x;
    if (b.align === 'center') xPos = b.x + (b.width / 2);
    else if (b.align === 'right') xPos = b.x + b.width;

    for (let i = 0; i < lines.length; i++) {
      const line = lines[i];
      const yPos = b.y + (i * lineHeight);
      ctx.fillText(line, xPos, yPos);

      if (underline) {
        const metrics = ctx.measureText(line);
        let ux = xPos;
        if (b.align === 'center') ux -= metrics.width / 2;
        else if (b.align === 'right') ux -= metrics.width;

        ctx.beginPath();
        ctx.moveTo(ux, yPos + b.fontSize + 1);
        ctx.lineTo(ux + metrics.width, yPos + b.fontSize + 1);
        ctx.strokeStyle = b.color || '#000000';
        ctx.lineWidth = Math.max(1, b.fontSize / 18);
        ctx.stroke();
      }
    }

    ctx.restore();
  }

  function recalcBlockBox(b) {
    ctx.save();

    const family = getEffectiveFontFamily(b);
    const weight = getEffectiveWeight(b);
    const style = getEffectiveStyle(b);

    ctx.font = `${style} ${weight} ${b.fontSize}px ${family}`;

    const lines = String(b.text || '').split('\n');
    let maxW = 0;
    for (const line of lines) {
      const w = ctx.measureText(line).width;
      if (w > maxW) maxW = w;
    }

    const pad = 6;
    const lineHeight = Math.max(1, b.fontSize * 1.2);

    b.width = Math.max(10, Math.ceil(maxW + pad));
    b.height = Math.max(10, Math.ceil(lines.length * lineHeight));

    ctx.restore();
  }

  // ====== LIST ======
  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  function renderTextList() {
    textBlocksList.innerHTML = '';

    const visibleBlocks = state.blocks.filter(b => !b.deleted);
    visibleBlocks.forEach((b, idx) => {
      const item = document.createElement('div');
      item.className = 'text-item' + (b.id === state.selectedId ? ' active' : '');

      const editedBadge = b.dirty ? `<span class="badge-edited">edited</span>` : ``;

      const famLabel = b._userFontFamily
        ? escapeHtml(b.fontFamily || '—')
        : escapeHtml(b._autoFontFamily ? `${b._autoFontFamily}` : 'Auto');

      const sizeLabel = b.fontSize ? `${b.fontSize}px` : `—`;

      item.innerHTML = `
        <div class="text-item-content">${escapeHtml((b.text || '').slice(0, 120))}</div>
        <div class="text-item-meta">
          <span>#${idx + 1}</span>
          <span>•</span>
          <span>${famLabel} ${sizeLabel}</span>
          ${editedBadge ? `<span style="margin-left:auto;">${editedBadge}</span>` : ``}
        </div>
        <div class="text-item-delete" data-id="${b.id}">×</div>
      `;

      item.onclick = (e) => {
        if (!e.target.classList.contains('text-item-delete')) selectBlock(b.id);
      };

      item.querySelector('.text-item-delete').onclick = (e) => {
        e.stopPropagation();
        deleteBlock(b.id);
      };

      textBlocksList.appendChild(item);
    });
  }

  // ====== SELECT ======
  function selectBlock(id) {
    const b = getBlockById(id);
    if (!b || b.deleted) return;

    state.selectedId = id;
    editSession.active = false;
    editSession.id = null;

    // Detect accurate color/size + auto font match (NO UI AUTO SELECT)
    ensureOriginalStyleReady(b);

    editorForm.classList.add('active');
    infoBox.style.display = 'none';

    syncEditorForm();
    requestList();
    requestDraw();
  }

  function deselect() {
    state.selectedId = null;
    editSession.active = false;
    editSession.id = null;

    editorForm.classList.remove('active');
    if (state.blocks.filter(b => !b.deleted).length === 0) infoBox.style.display = 'block';
    requestList();
    requestDraw();
  }

  // ====== UI SYNC (NO AUTO FONT/STYLE SELECTION) ======
  function clearFontUISelection() {
    document.querySelectorAll('.font-item').forEach(item => item.classList.remove('active'));
  }
  function clearStyleUISelection() {
    boldBtn.classList.remove('active');
    italicBtn.classList.remove('active');
    underlineBtn.classList.remove('active');
  }

  function syncEditorForm() {
    if (!state.selectedId) return;
    const b = getBlockById(state.selectedId);
    if (!b || b.deleted) return;

    ensureOriginalStyleReady(b);

    // text
    textInput.value = b.text;

    // size
    sizeSlider.value = b.fontSize || 16;
    sizeDisplay.textContent = b.fontSize || 16;

    // color
    const detectedColor = b.color || '#000000';
    colorPicker.value = detectedColor;
    colorDisplay.textContent = detectedColor.toUpperCase();
    colorLabel.textContent = detectedColor.toUpperCase();

    const rgb = hexToRgb(detectedColor);
    if (rgb) {
      const lum = luminance(rgb.r, rgb.g, rgb.b);
      colorDisplay.style.backgroundColor = detectedColor;
      colorDisplay.style.color = lum > 140 ? '#000' : '#fff';
      colorDisplay.style.borderColor = detectedColor;
    }

    // ===== CRITICAL FIX =====
    // Do NOT auto-select font/style in sidebar unless user previously clicked them.
    clearFontUISelection();
    if (b._userFontFamily && b.fontFamily) {
      document.querySelectorAll('.font-item').forEach(item => {
        if (item.dataset.font === b.fontFamily) item.classList.add('active');
      });
    }

    clearStyleUISelection();
    if (b._userBold && b.bold) boldBtn.classList.add('active');
    if (b._userItalic && b.italic) italicBtn.classList.add('active');
    if (b._userUnderline && b.underline) underlineBtn.classList.add('active');

    // alignment can show current
    document.querySelectorAll('.align-btn').forEach(item => {
      item.classList.toggle('active', item.dataset.align === (b.align || 'left'));
    });
  }

  // ====== EDIT SESSION ======
  function beginEditSessionForSelected() {
    if (!state.selectedId) return null;
    const b = getBlockById(state.selectedId);
    if (!b || b.deleted) return null;

    ensureOriginalStyleReady(b);

    if (!editSession.active || editSession.id !== b.id) {
      pushHistory();
      editSession.active = true;
      editSession.id = b.id;
    }

    if (!b.dirty) {
      b.dirty = true;
      b.x = b.x ?? b.original.x;
      b.y = b.y ?? b.original.y;
      b.width = b.width ?? b.original.width;
      b.height = b.height ?? b.original.height;

      // DO NOT touch fontFamily/bold/italic/underline here (fix)
      recalcBlockBox(b);
    }

    bringToFront(b.id);
    updateUndoRedoButtons();
    return b;
  }

  function endEditSession() {
    editSession.active = false;
    editSession.id = null;
  }

  // ====== LIVE EDITING (keeps font/weight untouched unless user changes from sidebar) ======
  textInput.addEventListener('input', () => {
    const b = beginEditSessionForSelected();
    if (!b) return;
    b.text = textInput.value;
    recalcBlockBox(b);
    requestList();
    requestDraw();
  });

  sizeSlider.addEventListener('input', () => {
    sizeDisplay.textContent = sizeSlider.value;
    const b = beginEditSessionForSelected();
    if (!b) return;
    b.fontSize = parseInt(sizeSlider.value, 10) || b.fontSize;
    recalcBlockBox(b);
    requestList();
    requestDraw();
  });

  colorPicker.addEventListener('input', () => {
    const newColor = colorPicker.value;
    colorDisplay.textContent = newColor.toUpperCase();
    colorLabel.textContent = newColor.toUpperCase();

    const rgb = hexToRgb(newColor);
    if (rgb) {
      const lum = luminance(rgb.r, rgb.g, rgb.b);
      colorDisplay.style.backgroundColor = newColor;
      colorDisplay.style.color = lum > 140 ? '#000' : '#fff';
      colorDisplay.style.borderColor = newColor;
    }

    const b = beginEditSessionForSelected();
    if (!b) return;
    b.color = newColor;
    requestList();
    requestDraw();
  });

  // ====== USER FONT SELECTION (ONLY WHEN USER CLICKS) ======
  document.querySelectorAll('.font-item').forEach(item => {
    item.onclick = () => {
      const b = beginEditSessionForSelected();
      if (!b) return;

      clearFontUISelection();
      item.classList.add('active');

      b._userFontFamily = true;           // IMPORTANT: user explicitly set
      b.fontFamily = item.dataset.font;   // apply
      recalcBlockBox(b);
      requestList();
      requestDraw();
    };
  });

  // ====== USER STYLE SELECTION (ONLY WHEN USER CLICKS) ======
  boldBtn.onclick = () => {
    const b = beginEditSessionForSelected();
    if (!b) return;
    boldBtn.classList.toggle('active');

    b._userBold = true;
    b.bold = boldBtn.classList.contains('active');

    // weight changes ONLY by user
    recalcBlockBox(b);
    requestList();
    requestDraw();
  };

  italicBtn.onclick = () => {
    const b = beginEditSessionForSelected();
    if (!b) return;
    italicBtn.classList.toggle('active');

    b._userItalic = true;
    b.italic = italicBtn.classList.contains('active');

    recalcBlockBox(b);
    requestList();
    requestDraw();
  };

  underlineBtn.onclick = () => {
    const b = beginEditSessionForSelected();
    if (!b) return;
    underlineBtn.classList.toggle('active');

    b._userUnderline = true;
    b.underline = underlineBtn.classList.contains('active');

    requestList();
    requestDraw();
  };

  // ====== ALIGN ======
  document.querySelectorAll('.align-btn').forEach(btn => {
    btn.onclick = () => {
      document.querySelectorAll('.align-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const b = beginEditSessionForSelected();
      if (!b) return;
      b.align = btn.dataset.align || 'left';
      requestList();
      requestDraw();
    };
  });

  // ====== APPLY (NO AUTO FONT/WEIGHT CHANGES HERE) ======
  applyBtn.onclick = () => {
    if (!state.selectedId) return;
    const b = getBlockById(state.selectedId);
    if (!b || b.deleted) return;

    if (!editSession.active || editSession.id !== b.id) pushHistory();

    ensureOriginalStyleReady(b);

    // Apply only current values (text/size/color already live)
    b.text = textInput.value;
    b.fontSize = parseInt(sizeSlider.value, 10) || b.fontSize;
    b.color = colorPicker.value || b.color;

    // IMPORTANT: Do NOT change fontFamily/bold/italic/underline unless user clicked.
    // They are already stored in flags (_userFontFamily/_userBold/_userItalic/_userUnderline)

    b.dirty = true;
    bringToFront(b.id);
    recalcBlockBox(b);

    endEditSession();
    requestList();
    requestDraw();
    updateUndoRedoButtons();
    showHint('✓ Applied');
  };

  // ====== DELETE ======
  function deleteBlock(id) {
    const b = getBlockById(id);
    if (!b || b.deleted) return;

    pushHistory();
    b.deleted = true;
    b.dirty = true;
    if (state.selectedId === id) state.selectedId = null;

    endEditSession();
    editorForm.classList.remove('active');

    requestList();
    requestDraw();
    updateUndoRedoButtons();
    showHint('🗑 Deleted');
  }

  deleteBtn.onclick = () => {
    if (!state.selectedId) return;
    deleteBlock(state.selectedId);
  };

  // ====== MOVE CONTROLS ======
  document.querySelectorAll('.position-btn').forEach(btn => {
    btn.onclick = () => moveSelected(btn.dataset.dir);
  });

  function moveSelected(dir) {
    const b = beginEditSessionForSelected();
    if (!b) return;

    const step = 5;
    if (dir === 'up') b.y -= step;
    if (dir === 'down') b.y += step;
    if (dir === 'left') b.x -= step;
    if (dir === 'right') b.x += step;

    b.x = clamp(b.x, 0, canvas.width - b.width);
    b.y = clamp(b.y, 0, canvas.height - b.height);

    requestList();
    requestDraw();
  }

  // ====== CANVAS HIT TEST + DRAG ======
  function getCanvasXY(e) {
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;
    return { x: (e.clientX - rect.left) * scaleX, y: (e.clientY - rect.top) * scaleY };
  }

  function hitTest(x, y) {
    for (let i = state.order.length - 1; i >= 0; i--) {
      const id = state.order[i];
      const b = getBlockById(id);
      if (!b || b.deleted) continue;
      const r = getVisibleRect(b);
      if (x >= r.x && x <= r.x + r.width && y >= r.y && y <= r.y + r.height) return b;
    }
    return null;
  }

  canvas.addEventListener('mousedown', (e) => {
    const { x, y } = getCanvasXY(e);
    const hit = hitTest(x, y);

    if (!hit) { deselect(); return; }

    selectBlock(hit.id);

    const r = getVisibleRect(hit);
    pendingDrag = {
      id: hit.id,
      startX: x,
      startY: y,
      offsetX: x - r.x,
      offsetY: y - r.y,
      started: false
    };
  });

  canvas.addEventListener('mousemove', (e) => {
    if (!pendingDrag) return;

    const { x, y } = getCanvasXY(e);
    const dx = Math.abs(x - pendingDrag.startX);
    const dy = Math.abs(y - pendingDrag.startY);

    if (!pendingDrag.started) {
      if (dx < DRAG_THRESHOLD && dy < DRAG_THRESHOLD) return;

      const b = beginEditSessionForSelected();
      if (!b) { pendingDrag = null; return; }

      state.drag.on = true;
      state.drag.id = pendingDrag.id;
      state.drag.offsetX = pendingDrag.offsetX;
      state.drag.offsetY = pendingDrag.offsetY;

      pendingDrag.started = true;
      canvas.style.cursor = 'grabbing';
    }

    if (!state.drag.on || !state.drag.id) return;
    const b = getBlockById(state.drag.id);
    if (!b || b.deleted) return;

    b.x = clamp(x - state.drag.offsetX, 0, canvas.width - b.width);
    b.y = clamp(y - state.drag.offsetY, 0, canvas.height - b.height);

    bringToFront(b.id);
    requestDraw();
  });

  function endDrag() {
    state.drag.on = false;
    state.drag.id = null;
    canvas.style.cursor = 'default';
    requestList();
    requestDraw();
  }

  canvas.addEventListener('mouseup', () => {
    if (pendingDrag && pendingDrag.started) endDrag();
    pendingDrag = null;
  });

  canvas.addEventListener('mouseleave', () => {
    if (pendingDrag && pendingDrag.started) endDrag();
    pendingDrag = null;
  });

  // ====== KEYBOARD ======
  document.addEventListener('keydown', (e) => {
    const isMac = navigator.platform.toUpperCase().includes('MAC');
    const ctrlOrCmd = isMac ? e.metaKey : e.ctrlKey;

    if (ctrlOrCmd && !isTextInputFocused()) {
      if (e.key.toLowerCase() === 'z' && !e.shiftKey) { e.preventDefault(); undo(); return; }
      if (e.key.toLowerCase() === 'y' || (e.key.toLowerCase() === 'z' && e.shiftKey)) { e.preventDefault(); redo(); return; }
    }

    if (!state.selectedId) return;
    if (isTextInputFocused()) return;

    if (['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
      e.preventDefault();
      moveSelected(e.key.replace('Arrow', '').toLowerCase());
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

      requestDraw();
      await new Promise(r => requestAnimationFrame(r));

      const imageData = canvas.toDataURL('image/png', 1.0);

      const res = await fetch(DOWNLOAD_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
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
  function showHint(msg) {
    hintBadge.textContent = msg;
    hintBadge.classList.add('show');
    setTimeout(() => hintBadge.classList.remove('show'), 2500);
  }

  // ====== LOAD + DETECT ======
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

      requestDraw();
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
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        body: JSON.stringify({ filename: FILENAME })
      });

      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Detection failed');

      const raw = Array.isArray(data.textBlocks) ? data.textBlocks : [];
      state.blocks = raw.map((b, i) => {
        const id = (b.id != null ? String(b.id) : String(i + 1));
        const x = Number(b.x ?? 0);
        const y = Number(b.y ?? 0);
        const w = Math.max(1, Number(b.width ?? 50));
        const h = Math.max(1, Number(b.height ?? 20));

        return {
          id,
          text: String(b.text ?? ''),
          x, y, width: w, height: h,
          original: { x, y, width: w, height: h },

          // === FIX: do NOT trust API font/style ===
          _ocrFontFamily: String(b.fontFamily ?? ''), // keep only for matching candidate list
          fontFamily: 'Arial',                        // safe fallback (not auto-selected in UI)
          fontSize: null,                             // detected
          color: null,                                // detected

          bold: false, italic: false, underline: false, // no auto style (user only)
          align: String(b.align ?? 'left'),

          // user override flags (IMPORTANT)
          _userFontFamily: false,
          _userBold: false,
          _userItalic: false,
          _userUnderline: false,

          // auto detected font family (used only when user did not set)
          _autoFontFamily: null,

          dirty: false,
          deleted: false,
          _styleReady: false,
        };
      });

      state.order = state.blocks.map(b => b.id);

      loadingOverlay.classList.add('hidden');
      downloadBtn.disabled = false;

      if (state.blocks.length > 0) {
        infoBox.style.display = 'none';
        textBlocksSection.style.display = 'block';
        renderTextList();
        pushHistory();
        showHint('🎯 Text detected! Click any text (font/style will NOT auto-change)');
      } else {
        alert('No text detected in image.');
      }

      requestDraw();
      updateUndoRedoButtons();
    } catch (e) {
      console.error(e);
      alert('Failed to detect text: ' + e.message);
      loadingOverlay.classList.add('hidden');
      downloadBtn.disabled = false;
    }
  }
})();
</script>


</body>

</html>