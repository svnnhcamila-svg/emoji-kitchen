let e1 = null, e2 = null;
let emojiData = {};
let kitchenMeta = null;
let validCombos = new Set();
let cpToEmoji = {};

fetch('emojis.json')
  .then(r => r.json())
  .then(data => {
    emojiData = data;
    fetch('https://raw.githubusercontent.com/xsalazar/emoji-kitchen-backend/main/app/metadata.json')
      .then(r => r.json())
      .then(meta => {
        kitchenMeta = meta;
        buildValidCombos();
      })
      .catch(() => {
        kitchenMeta = null;
      })
      .finally(() => {
        renderEmojis();
        injectRandomizeFab();
        injectAllCombosPopup();
      });
  })
  .catch(() => {
    const loading = document.getElementById('loadingScreen');
    if (loading) loading.innerHTML = '<p style="color:red;text-align:center">Failed to load emojis. Please check the file.</p>';
  });

function buildValidCombos() {
  if (!kitchenMeta || !kitchenMeta.data) return;
  Object.keys(kitchenMeta.data).forEach(cp1 => {
    Object.keys(kitchenMeta.data[cp1].combinations || {}).forEach(cp2 => {
      validCombos.add(cp1 + '|' + cp2);
      validCombos.add(cp2 + '|' + cp1);
    });
  });
}

function getCodepoint(emoji) {
  const codepoints = [];
  for (const char of emoji) {
    const cp = char.codePointAt(0);
    if (cp !== 0xfe0f && cp !== 0x200d) {
      codepoints.push(cp.toString(16).toLowerCase().padStart(4, '0'));
    }
  }
  return codepoints.join('-');
}

function renderEmojis() {
  const container = document.getElementById('emojiContainer');
  container.innerHTML = '';
  Object.values(emojiData).forEach(arr => {
    arr.forEach(emoji => {
      const cp = getCodepoint(emoji);
      cpToEmoji[cp] = emoji;
      const div = document.createElement('div');
      div.className = 'emoji';
      div.innerText = emoji;
      div.dataset.cp = cp;
      div.onclick = () => selectEmoji(emoji, div);
      container.appendChild(div);
    });
  });

  const loading = document.getElementById('loadingScreen');
  if (loading) loading.style.display = 'none';
  const tool = document.getElementById('emojiTool');
  if (tool) tool.style.display = 'block';
}

function applyDimming(cp1) {
  document.querySelectorAll(".emoji").forEach(x => {
    x.classList.remove("dimmed");
    if (x.dataset.cp === cp1) return;
    if (!validCombos.has(cp1 + '|' + x.dataset.cp)) {
      x.classList.add("dimmed");
    }
  });
}

function selectEmoji(emoji, el) {
  if (!e1) {
    e1 = emoji;
    e2 = null;
    document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected", "dimmed"));
    el.classList.add("selected");
    if (kitchenMeta && kitchenMeta.data) {
      applyDimming(getCodepoint(emoji));
    }
    updateUI();

  } else if (emoji === e1) {
    e1 = null;
    e2 = null;
    document.getElementById("result").innerHTML = "?";
    clearCombos();
    document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected", "dimmed"));
    updateUI();

  } else if (e1 && !e2) {
    e2 = emoji;
    document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected"));
    document.querySelectorAll(".emoji").forEach(x => {
      if (x.innerText === e1) x.classList.add("selected");
    });
    el.classList.add("selected");
    if (kitchenMeta && kitchenMeta.data) {
      applyDimming(getCodepoint(e1));
      el.classList.remove("dimmed");
    }
    updateUI();
    combine();

  } else if (e1 && e2) {
    if (emoji === e1) {
      e1 = null;
      e2 = null;
      document.getElementById("result").innerHTML = "?";
      clearCombos();
      document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected", "dimmed"));
      updateUI();
    } else {
      e2 = emoji;
      document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected"));
      document.querySelectorAll(".emoji").forEach(x => {
        if (x.innerText === e1) x.classList.add("selected");
      });
      el.classList.add("selected");
      if (kitchenMeta && kitchenMeta.data) {
        applyDimming(getCodepoint(e1));
        el.classList.remove("dimmed");
      }
      updateUI();
      combine();
    }
  }
}

function updateUI() {
  document.getElementById("e1").innerText = e1 || "?";
  document.getElementById("e2").innerText = e2 || "?";
}

function clearCombos() {
  const grid = document.getElementById("comboGrid");
  if (grid) grid.innerHTML = '';
}

function getOrCreateGrid() {
  let grid = document.getElementById("comboGrid");
  if (!grid) {
    grid = document.createElement("div");
    grid.id = "comboGrid";
    grid.style.cssText = `
      display:flex;flex-wrap:wrap;gap:10px;
      justify-content:center;padding:16px 10px 120px;margin-top:10px;
    `;
    document.getElementById("emojiContainer").after(grid);
  }
  grid.innerHTML = '';
  return grid;
}

function showToast(msg) {
  let toast = document.getElementById('toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast';
    toast.style.cssText = `
      position:fixed;bottom:120px;left:50%;transform:translateX(-50%);
      background:#333;color:#fff;padding:10px 20px;border-radius:20px;
      font-size:14px;z-index:9999;opacity:0;transition:opacity 0.3s;
    `;
    document.body.appendChild(toast);
  }
  toast.innerText = msg;
  toast.style.opacity = '1';
  setTimeout(() => toast.style.opacity = '0', 2000);
}

async function downloadImage(url) {
  try {
    const res = await fetch(url);
    const blob = await res.blob();
    const blobUrl = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = blobUrl;
    a.download = "emoji-combo.png";
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(() => URL.revokeObjectURL(blobUrl), 1000);
  } catch(e) {
    const a = document.createElement("a");
    a.href = url;
    a.download = "emoji-combo.png";
    a.target = "_blank";
    a.click();
  }
}

async function copyImageToClipboard(url) {
  try {
    const res = await fetch(url);
    const blob = await res.blob();
    await navigator.clipboard.write([new ClipboardItem({'image/png': blob})]);
    showToast('✅ Emoji copied!');
  } catch(e) {
    try {
      await navigator.clipboard.writeText(url);
      showToast('✅ URL copied!');
    } catch(e2) {
      prompt("Copy this URL:", url);
    }
  }
}

function addComboToGrid(url, grid, resultEl) {
  if (!document.getElementById("img")) {
    const mainImg = new Image();
    mainImg.id = "img";
    mainImg.src = url;
    mainImg.dataset.url = url;
    mainImg.style.cssText = 'width:55px;height:55px;object-fit:contain;display:block;cursor:pointer;';
    mainImg.title = 'Click to copy';
    mainImg.onclick = () => copyImageToClipboard(url);
    resultEl.innerHTML = '';
    resultEl.appendChild(mainImg);
  }

  const wrapper = document.createElement("div");
  wrapper.style.cssText = 'display:flex;flex-direction:column;align-items:center;gap:6px;cursor:pointer;';

  const comboImg = new Image();
  comboImg.src = url;
  comboImg.dataset.url = url;
  comboImg.style.cssText = `
    width:70px;height:70px;object-fit:contain;border-radius:10px;
    border:2px solid #eee;padding:4px;background:#fff;transition:border 0.2s;
  `;
  comboImg.onmouseover = () => comboImg.style.border = "2px solid #90caf9";
  comboImg.onmouseout = () => {
    if (comboImg.dataset.active !== 'true') comboImg.style.border = "2px solid #eee";
  };

  wrapper.onclick = () => {
    const mainImg = document.getElementById("img");
    if (mainImg) {
      mainImg.src = url;
      mainImg.dataset.url = url;
      mainImg.onclick = () => copyImageToClipboard(url);
    }
    document.querySelectorAll("#comboGrid img").forEach(i => {
      i.style.border = "2px solid #eee";
      i.dataset.active = 'false';
    });
    comboImg.style.border = "2px solid #ff9800";
    comboImg.dataset.active = 'true';
  };

  const btnDown = document.createElement("button");
  btnDown.innerText = "⬇";
  btnDown.title = "Download";
  btnDown.style.cssText = `
    font-size:13px;padding:2px 10px;border-radius:20px;
    border:1px solid #ddd;background:#f5f5f5;cursor:pointer;
  `;
  btnDown.onclick = (ev) => {
    ev.stopPropagation();
    downloadImage(url);
  };

  wrapper.appendChild(comboImg);
  wrapper.appendChild(btnDown);
  grid.appendChild(wrapper);
}

function combine() {
  if (!e1 || !e2) return;

  const resultEl = document.getElementById("result");
  resultEl.innerHTML = '⏳';
  const grid = getOrCreateGrid();

  const cp1 = getCodepoint(e1);
  const cp2 = getCodepoint(e2);

  if (kitchenMeta && kitchenMeta.data) {
    const urls = new Set();
    const tryMeta = (a, b) => {
      const entry = kitchenMeta.data[a];
      if (entry?.combinations?.[b]) {
        entry.combinations[b].forEach(c => {
          if (c.gStaticUrl) urls.add(c.gStaticUrl);
        });
      }
    };
    tryMeta(cp1, cp2);
    tryMeta(cp2, cp1);

    if (urls.size > 0) {
      urls.forEach(url => {
        const img = new Image();
        img.onload = () => addComboToGrid(url, grid, resultEl);
        img.src = url;
      });
    } else {
      resultEl.innerHTML = '❌';
    }
    return;
  }

  const DATES = [
    '20201001','20210218','20210521','20210831','20211115',
    '20220110','20220203','20220406','20220506','20220815',
    '20221101','20221107','20230127','20230301','20230418',
    '20230530','20230803','20231113','20240219','20240521','20241016'
  ];

  const seenUrls = new Set();
  let totalFound = 0;
  let totalChecked = 0;
  const totalRequests = DATES.length * 2;

  function fireParallel(cp_a, cp_b) {
    DATES.forEach(date => {
      const url = `https://www.gstatic.com/android/keyboard/emojikitchen/${date}/u${cp_a}/u${cp_a}_u${cp_b}.png`;
      if (seenUrls.has(url)) { totalChecked++; return; }
      seenUrls.add(url);
      const img = new Image();
      img.onload = () => { totalFound++; totalChecked++; addComboToGrid(url, grid, resultEl); };
      img.onerror = () => {
        totalChecked++;
        if (totalChecked >= totalRequests && totalFound === 0) resultEl.innerHTML = '❌';
      };
      img.src = url;
    });
  }

  fireParallel(cp1, cp2);
  fireParallel(cp2, cp1);
}

function randomizeSlot1() {
  const all = document.querySelectorAll(".emoji");
  if (!all.length) return;
  const el = all[Math.floor(Math.random() * all.length)];
  e1 = el.innerText;
  e2 = null;
  document.getElementById("result").innerHTML = "?";
  clearCombos();
  document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected", "dimmed"));
  el.classList.add("selected");
  if (kitchenMeta && kitchenMeta.data) {
    applyDimming(el.dataset.cp);
  }
  updateUI();
}

function randomizeSlot2() {
  if (!e1) return;
  const cp1 = getCodepoint(e1);
  const compatible = [];
  document.querySelectorAll(".emoji").forEach(x => {
    if (validCombos.has(cp1 + '|' + x.dataset.cp) && x.innerText !== e1) {
      compatible.push(x);
    }
  });
  if (!compatible.length) return;
  const el = compatible[Math.floor(Math.random() * compatible.length)];
  e2 = el.innerText;
  document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected"));
  document.querySelectorAll(".emoji").forEach(x => {
    if (x.innerText === e1) x.classList.add("selected");
  });
  el.classList.add("selected");
  if (kitchenMeta && kitchenMeta.data) {
    applyDimming(cp1);
    el.classList.remove("dimmed");
  }
  updateUI();
  combine();
}

function clearAll() {
  e1 = null;
  e2 = null;
  updateUI();
  document.getElementById("result").innerHTML = "?";
  clearCombos();
  document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected", "dimmed"));
}

function download() {
  const img = document.getElementById("img");
  if (!img) return showToast("Please select two emojis first!");
  downloadImage(img.dataset.url || img.src);
}

function copyResult() {
  const img = document.getElementById("img");
  if (!img) return showToast("Please select two emojis first!");
  copyImageToClipboard(img.dataset.url || img.src);
}

/* ============================================================
   ALL COMBOS POPUP
   ============================================================ */

function injectAllCombosPopup() {
  if (document.getElementById('allCombosStyle')) return;

  const style = document.createElement('style');
  style.id = 'allCombosStyle';
  style.textContent = `
    #allCombosFab {
      position: fixed;
      bottom: 100px;
      left: 18px;
      width: 52px;
      height: 52px;
      background: linear-gradient(135deg, #f97316, #ec4899);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 16px rgba(249,115,22,0.45);
      z-index: 1100;
      transition: transform 0.18s cubic-bezier(.34,1.56,.64,1), box-shadow 0.18s ease;
      user-select: none;
      -webkit-tap-highlight-color: transparent;
    }
    #allCombosFab:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 22px rgba(249,115,22,0.6);
    }
    #allCombosFab:active { transform: scale(0.93); }
    #allCombosFab .fab-label {
      font-size: 9px;
      color: white;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-align: center;
      line-height: 1.2;
      pointer-events: none;
    }
    @media (max-width: 480px) {
      #allCombosFab { width: 44px; height: 44px; left: 12px; bottom: 90px; }
      #allCombosFab .fab-label { font-size: 8px; }
    }

    #allCombosOverlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.55);
      backdrop-filter: blur(4px);
      z-index: 2000;
      display: none;
      align-items: flex-end;
      justify-content: center;
    }
    #allCombosOverlay.open {
      display: flex;
      animation: overlayIn 0.25s ease forwards;
    }
    @keyframes overlayIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }

    #allCombosPanel {
      width: 100%;
      max-width: 600px;
      max-height: 85vh;
      background: #fff;
      border-radius: 24px 24px 0 0;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      transform: translateY(100%);
      transition: transform 0.35s cubic-bezier(.34,1.1,.64,1);
      box-shadow: 0 -8px 40px rgba(0,0,0,0.18);
    }
    #allCombosOverlay.open #allCombosPanel { transform: translateY(0); }

    .ac-handle {
      width: 40px; height: 5px;
      background: #e0e0e0;
      border-radius: 3px;
      margin: 12px auto 0;
      flex-shrink: 0;
    }

    .ac-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 18px 10px;
      border-bottom: 1px solid #f0f0f0;
      flex-shrink: 0;
      gap: 10px;
    }
    .ac-title {
      font-size: 15px;
      font-weight: 700;
      color: #1a1a1a;
      display: flex;
      align-items: center;
      gap: 8px;
      flex: 1;
    }
    .ac-emoji-badge { font-size: 28px; line-height: 1; }
    .ac-count-badge {
      background: linear-gradient(135deg,#f97316,#ec4899);
      color: white;
      font-size: 11px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 20px;
      letter-spacing: 0.3px;
    }
    .ac-close {
      width: 32px; height: 32px;
      border: none;
      background: #f5f5f5;
      border-radius: 50%;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.15s;
      flex-shrink: 0;
      color: #555;
    }
    .ac-close:hover { background: #eee; }

    .ac-download-all {
      margin: 10px 18px 0;
      padding: 9px 0;
      background: linear-gradient(135deg, #f97316, #ec4899);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      width: calc(100% - 36px);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      transition: opacity 0.2s, transform 0.15s;
      flex-shrink: 0;
    }
    .ac-download-all:hover { opacity: 0.92; transform: translateY(-1px); }
    .ac-download-all:active { transform: translateY(0); }

    .ac-loading {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      gap: 12px;
      color: #888;
      font-size: 14px;
    }
    .ac-spinner {
      width: 36px; height: 36px;
      border: 3px solid #f0f0f0;
      border-top-color: #f97316;
      border-radius: 50%;
      animation: acSpin 0.8s linear infinite;
    }
    @keyframes acSpin { to { transform: rotate(360deg); } }

    .ac-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
      gap: 12px;
      padding: 14px 16px 24px;
      overflow-y: auto;
      flex: 1;
    }

    .ac-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      background: #fafafa;
      border: 1.5px solid #f0f0f0;
      border-radius: 14px;
      padding: 10px 6px 8px;
      cursor: pointer;
      transition: border-color 0.18s, box-shadow 0.18s, transform 0.15s;
      position: relative;
    }
    .ac-card:hover {
      border-color: #f97316;
      box-shadow: 0 4px 14px rgba(249,115,22,0.15);
      transform: translateY(-2px);
    }
    .ac-card-partner { font-size: 22px; line-height: 1; }
    .ac-card-img {
      width: 54px; height: 54px;
      object-fit: contain;
      border-radius: 8px;
    }
    .ac-card-btns { display: flex; gap: 4px; margin-top: 2px; }
    .ac-card-btn {
      border: none;
      border-radius: 8px;
      padding: 3px 8px;
      font-size: 11px;
      cursor: pointer;
      font-weight: 600;
      transition: opacity 0.15s, transform 0.12s;
    }
    .ac-card-btn:active { transform: scale(0.92); }
    .ac-card-btn.copy-btn { background: #e8f4fd; color: #1a73e8; }
    .ac-card-btn.copy-btn:hover { background: #d0eafc; }
    .ac-card-btn.dl-btn { background: #fef3e2; color: #f97316; }
    .ac-card-btn.dl-btn:hover { background: #fde8c8; }

    .ac-empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 50px 20px;
      color: #999;
      font-size: 14px;
      gap: 10px;
      text-align: center;
    }
    .ac-empty-icon { font-size: 40px; }
  `;
  document.head.appendChild(style);

  const fab = document.createElement('div');
  fab.id = 'allCombosFab';
  fab.title = 'Show all combos for selected emoji';
  fab.innerHTML = `<span class="fab-label">ALL<br>COMBOS</span>`;
  fab.addEventListener('click', openAllCombosPopup);
  document.body.appendChild(fab);

  const overlay = document.createElement('div');
  overlay.id = 'allCombosOverlay';
  overlay.innerHTML = `
    <div id="allCombosPanel">
      <div class="ac-handle"></div>
      <div class="ac-header">
        <div class="ac-title">
          <span class="ac-emoji-badge" id="acEmojiBadge">?</span>
          <span id="acTitleText">All Combos</span>
          <span class="ac-count-badge" id="acCountBadge" style="display:none"></span>
        </div>
        <button class="ac-close" id="acCloseBtn">✕</button>
      </div>
      <button class="ac-download-all" id="acDownloadAll" style="display:none">
        ⬇ Download All Combos
      </button>
      <div class="ac-grid" id="acGrid"></div>
    </div>
  `;
  document.body.appendChild(overlay);

  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) closeAllCombosPopup();
  });
  document.getElementById('acCloseBtn').addEventListener('click', closeAllCombosPopup);
  document.getElementById('acDownloadAll').addEventListener('click', downloadAllCombos);
}

function openAllCombosPopup() {
  if (!e1) {
    showToast('⬆ Please select an emoji first!');
    return;
  }

  const overlay = document.getElementById('allCombosOverlay');
  const grid = document.getElementById('acGrid');
  const badge = document.getElementById('acEmojiBadge');
  const countBadge = document.getElementById('acCountBadge');
  const dlAll = document.getElementById('acDownloadAll');
  const titleText = document.getElementById('acTitleText');

  badge.innerText = e1;
  titleText.innerText = 'All Combos';
  countBadge.style.display = 'none';
  dlAll.style.display = 'none';
  grid.innerHTML = `
    <div class="ac-loading" style="grid-column:1/-1">
      <div class="ac-spinner"></div>
      <span>Searching for combos...</span>
    </div>
  `;

  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';

  loadAllCombosForEmoji(e1, grid, countBadge, dlAll);
}

function closeAllCombosPopup() {
  const overlay = document.getElementById('allCombosOverlay');
  const panel = document.getElementById('allCombosPanel');
  panel.style.transform = 'translateY(100%)';
  setTimeout(() => {
    overlay.classList.remove('open');
    panel.style.transform = '';
    document.body.style.overflow = '';
  }, 320);
}

let _allCombosUrls = [];

function loadAllCombosForEmoji(emoji, grid, countBadge, dlAll) {
  _allCombosUrls = [];
  const cp1 = getCodepoint(emoji);

  let partnerCps = [];
  if (kitchenMeta && kitchenMeta.data) {
    const entry = kitchenMeta.data[cp1];
    if (entry && entry.combinations) {
      partnerCps = Object.keys(entry.combinations);
    }
    Object.keys(kitchenMeta.data).forEach(otherCp => {
      if (otherCp === cp1) return;
      if (kitchenMeta.data[otherCp]?.combinations?.[cp1]) {
        if (!partnerCps.includes(otherCp)) partnerCps.push(otherCp);
      }
    });

    if (partnerCps.length === 0) {
      grid.innerHTML = `
        <div class="ac-empty" style="grid-column:1/-1">
          <div class="ac-empty-icon">😔</div>
          <div>No combos found for this emoji.</div>
        </div>
      `;
      return;
    }

    grid.innerHTML = '';
    let loadedCount = 0;

    partnerCps.forEach(cp2 => {
      const urls = [];
      const tryMeta = (a, b) => {
        const e = kitchenMeta.data[a];
        if (e?.combinations?.[b]) {
          e.combinations[b].forEach(c => { if (c.gStaticUrl) urls.push(c.gStaticUrl); });
        }
      };
      tryMeta(cp1, cp2);
      tryMeta(cp2, cp1);

      const partnerEmoji = cpToEmoji[cp2] || '';
      const uniqueUrls = [...new Set(urls)];
      if (!uniqueUrls.length) return;

      const primaryUrl = uniqueUrls[0];
      const card = buildComboCard(partnerEmoji, primaryUrl, cp1, cp2);
      grid.appendChild(card);
      _allCombosUrls.push(primaryUrl);
      loadedCount++;

      countBadge.innerText = loadedCount + ' combos';
      countBadge.style.display = '';
      if (loadedCount > 1) dlAll.style.display = '';
    });

    if (loadedCount === 0) {
      grid.innerHTML = `
        <div class="ac-empty" style="grid-column:1/-1">
          <div class="ac-empty-icon">😔</div>
          <div>No combos found for this emoji.</div>
        </div>
      `;
    }

  } else {
    const allEmojis = Object.values(cpToEmoji);
    if (!allEmojis.length) {
      grid.innerHTML = `<div class="ac-empty" style="grid-column:1/-1"><div class="ac-empty-icon">⚠️</div><div>Metadata could not be loaded.</div></div>`;
      return;
    }

    const DATES = [
      '20201001','20210218','20210521','20210831','20211115',
      '20220110','20220203','20220406','20220506','20220815',
      '20221101','20221107','20230127','20230301','20230418',
      '20230530','20230803','20231113','20240219','20240521','20241016'
    ];

    grid.innerHTML = '';
    let loadedCount = 0;
    const foundPartners = new Set();

    const cpList = Object.keys(cpToEmoji).filter(cp => cp !== cp1);

    cpList.forEach(cp2 => {
      let found = false;
      DATES.forEach(date => {
        if (found) return;
        const urlA = `https://www.gstatic.com/android/keyboard/emojikitchen/${date}/u${cp1}/u${cp1}_u${cp2}.png`;
        const urlB = `https://www.gstatic.com/android/keyboard/emojikitchen/${date}/u${cp2}/u${cp2}_u${cp1}.png`;

        [urlA, urlB].forEach(url => {
          if (found || foundPartners.has(cp2)) return;
          const img = new Image();
          img.onload = () => {
            if (foundPartners.has(cp2)) return;
            foundPartners.add(cp2);
            found = true;
            const partnerEmoji = cpToEmoji[cp2] || '';
            const card = buildComboCard(partnerEmoji, url, cp1, cp2);
            grid.appendChild(card);
            _allCombosUrls.push(url);
            loadedCount++;
            countBadge.innerText = loadedCount + ' combos';
            countBadge.style.display = '';
            if (loadedCount > 1) dlAll.style.display = '';
          };
          img.src = url;
        });
      });
    });

    setTimeout(() => {
      if (loadedCount === 0) {
        grid.innerHTML = `
          <div class="ac-empty" style="grid-column:1/-1">
            <div class="ac-empty-icon">😔</div>
            <div>No combos found.</div>
          </div>
        `;
      }
    }, 8000);
  }
}

function buildComboCard(partnerEmoji, imgUrl, cp1, cp2) {
  const card = document.createElement('div');
  card.className = 'ac-card';
  card.title = `${e1} + ${partnerEmoji}`;

  const partnerSpan = document.createElement('span');
  partnerSpan.className = 'ac-card-partner';
  partnerSpan.innerText = partnerEmoji || '?';

  const comboImg = new Image();
  comboImg.className = 'ac-card-img';
  comboImg.src = imgUrl;
  comboImg.alt = 'combo';
  comboImg.loading = 'lazy';

  card.onclick = () => {
    closeAllCombosPopup();
    if (partnerEmoji) {
      e2 = partnerEmoji;
      document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected"));
      document.querySelectorAll(".emoji").forEach(x => {
        if (x.innerText === e1) x.classList.add("selected");
        if (x.innerText === partnerEmoji) x.classList.add("selected");
      });
      if (kitchenMeta && kitchenMeta.data) {
        applyDimming(cp1);
        document.querySelectorAll(".emoji").forEach(x => {
          if (x.innerText === partnerEmoji) x.classList.remove("dimmed");
        });
      }
      updateUI();
      combine();
    }
  };

  const btns = document.createElement('div');
  btns.className = 'ac-card-btns';
  btns.onclick = (ev) => ev.stopPropagation();

  const copyBtn = document.createElement('button');
  copyBtn.className = 'ac-card-btn copy-btn';
  copyBtn.innerText = '📋 Copy';
  copyBtn.onclick = (ev) => {
    ev.stopPropagation();
    copyImageToClipboard(imgUrl);
  };

  const dlBtn = document.createElement('button');
  dlBtn.className = 'ac-card-btn dl-btn';
  dlBtn.innerText = '⬇ Save';
  dlBtn.onclick = (ev) => {
    ev.stopPropagation();
    downloadImage(imgUrl);
  };

  btns.appendChild(copyBtn);
  btns.appendChild(dlBtn);

  card.appendChild(partnerSpan);
  card.appendChild(comboImg);
  card.appendChild(btns);

  return card;
}

async function downloadAllCombos() {
  if (!_allCombosUrls.length) return;
  showToast(`⬇ Downloading ${_allCombosUrls.length} combos...`);
  for (let i = 0; i < _allCombosUrls.length; i++) {
    await new Promise(r => setTimeout(r, 200));
    downloadImage(_allCombosUrls[i]);
  }
}

/* ============================================================
   RANDOMIZE FAB
   ============================================================ */

function injectRandomizeFab() {
  if (document.getElementById('randomizeFab')) return;

  const style = document.createElement('style');
  style.textContent = `
    #randomizeFab {
      position: fixed;
      bottom: 100px;
      right: 18px;
      width: 52px;
      height: 52px;
      background: #3b82f6;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 16px rgba(59,130,246,0.45);
      z-index: 1100;
      transition: transform 0.18s cubic-bezier(.34,1.56,.64,1), box-shadow 0.18s ease, background 0.15s;
      user-select: none;
      -webkit-tap-highlight-color: transparent;
    }
    #randomizeFab:hover {
      background: #2563eb;
      transform: scale(1.1) rotate(-10deg);
      box-shadow: 0 6px 22px rgba(59,130,246,0.6);
    }
    #randomizeFab:active { transform: scale(0.93) rotate(20deg); box-shadow: 0 2px 8px rgba(59,130,246,0.35); }
    #randomizeFab.spinning {
      animation: fabSpin 0.45s cubic-bezier(.34,1.56,.64,1) forwards;
    }
    @keyframes fabSpin {
      0%   { transform: scale(1) rotate(0deg); }
      50%  { transform: scale(1.18) rotate(200deg); }
      100% { transform: scale(1) rotate(360deg); }
    }
    @media (max-width: 480px) {
      #randomizeFab { width: 44px; height: 44px; right: 12px; bottom: 90px; }
    }
  `;
  document.head.appendChild(style);

  const fab = document.createElement('div');
  fab.id = 'randomizeFab';
  fab.title = 'Random combo!';
  fab.innerHTML = `
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="1" y="1" width="10" height="10" rx="2.5" fill="white" opacity="0.95"/>
      <circle cx="6" cy="6" r="1.4" fill="#3b82f6"/>
      <rect x="13" y="13" width="10" height="10" rx="2.5" fill="white" opacity="0.95"/>
      <circle cx="16.5" cy="16.5" r="1.2" fill="#3b82f6"/>
      <circle cx="19.5" cy="16.5" r="1.2" fill="#3b82f6"/>
      <circle cx="16.5" cy="19.5" r="1.2" fill="#3b82f6"/>
      <circle cx="19.5" cy="19.5" r="1.2" fill="#3b82f6"/>
      <path d="M12 5h1.5a1 1 0 0 1 1 1v1.5M19 12v1.5a1 1 0 0 1-1 1H16.5" stroke="white" stroke-width="1.6" stroke-linecap="round" opacity="0.75"/>
    </svg>
  `;

  fab.addEventListener('click', randomizeBoth);
  document.body.appendChild(fab);
}

function randomizeBoth() {
  const fab = document.getElementById('randomizeFab');
  if (fab) {
    fab.classList.remove('spinning');
    void fab.offsetWidth;
    fab.classList.add('spinning');
    setTimeout(() => fab.classList.remove('spinning'), 450);
  }

  const all = document.querySelectorAll(".emoji");
  if (!all.length) return;

  const el1 = all[Math.floor(Math.random() * all.length)];
  e1 = el1.innerText;
  e2 = null;

  document.querySelectorAll(".emoji").forEach(x => x.classList.remove("selected", "dimmed"));
  el1.classList.add("selected");

  const cp1 = getCodepoint(e1);

  if (kitchenMeta && kitchenMeta.data) {
    applyDimming(cp1);
  }
  updateUI();

  const compatible = [];
  document.querySelectorAll(".emoji").forEach(x => {
    if (x.innerText === e1) return;
    if (!validCombos.size || validCombos.has(cp1 + '|' + x.dataset.cp)) {
      compatible.push(x);
    }
  });

  if (!compatible.length) {
    showToast("No compatible combo found, please try again!");
    return;
  }

  const el2 = compatible[Math.floor(Math.random() * compatible.length)];
  e2 = el2.innerText;

  document.querySelectorAll(".emoji").forEach(x => {
    if (x.innerText === e1) x.classList.add("selected");
  });
  el2.classList.add("selected");

  if (kitchenMeta && kitchenMeta.data) {
    applyDimming(cp1);
    el2.classList.remove("dimmed");
  }

  updateUI();
  document.getElementById("result").innerHTML = "?";
  clearCombos();
  combine();
}