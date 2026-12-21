/**
 * ==============================================================================
 * MODUL VIEW DATA TMA (WEBGIS TERINTEGRASI)
 * Menggunakan UI/UX & seluruh data WebGIS UPTD PSDA WS Ciliwung - Cisadane
 * di webgis/index.html
 * ==============================================================================
 */
function ensureWebGISTMAReady() {
  const frame = document.getElementById('webgisTmaFrame');
  if (!frame) return;
  if (!frame.getAttribute('src')) {
    frame.setAttribute('src', 'webgis/index.html?embed=1');
  }
  try {
    if (frame.contentWindow) {
      frame.contentWindow.postMessage('open-webgis-menu', '*');
    }
  } catch (_) {}
}

function renderTMACards() {
  // UI/UX dan data TMA lama telah digantikan sepenuhnya oleh WebGIS (webgis/index.html)
}

function initTMAChart() {}

function updateTMAChart() {}
