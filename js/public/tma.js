/**
 * ------------------------------------------------------------------------------
 * 4. RENDER REAL-TIME MONITORING TINGGI MUKA AIR (TMA)
 * ------------------------------------------------------------------------------
 */
function renderTMACards() {
  const container = document.getElementById('tmaCardsGrid');
  if (!container || !currentPSDAData.monitoringTMA) return;

  container.innerHTML = '';

  currentPSDAData.monitoringTMA.forEach((pos) => {
    const statusMeta = hitungStatusTMA(pos.tinggi, pos.ambang);

    // Persentase indikator gauge
    const ambang = pos.ambang || {};
    const maxGauge = ambang.siaga1 ? ambang.siaga1 + 50 : 250;
    const persentase = Math.min(100, Math.round((pos.tinggi / maxGauge) * 100));

    const kodeStasiun = pos.kodeStasiun || `AWLR-${(pos.id || 'POS').toUpperCase()}`;
    const debitAir = typeof pos.debit !== 'undefined' ? `${pos.debit} m³/dtk` : '-';

    const card = document.createElement('div');
    card.className = `glass-panel rounded-3xl p-6 sm:p-8 border ${statusMeta.border} shadow-lg transition-all hover:shadow-2xl relative overflow-hidden`;

    card.innerHTML = `
      <!-- Status Badge Top -->
      <div class="flex items-start justify-between gap-2 pb-4 border-b border-slate-100">
        <div>
          <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">${escapeHtml(pos.sungai)}</span>
            <span class="text-[9px] font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md border border-slate-200">${escapeHtml(kodeStasiun)}</span>
          </div>
          <h3 class="text-xl sm:text-2xl font-black text-jabar-navy mt-1">${escapeHtml(pos.namaPos)}</h3>
        </div>
        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full ${statusMeta.bg} ${statusMeta.badgeColor} text-xs font-black uppercase tracking-wider flex-shrink-0">
          <span class="w-2 h-2 rounded-full ${statusMeta.indicator}"></span>
          <span>${escapeHtml(pos.status)}</span>
        </div>
      </div>

      <!-- Main Elevation Gauge Display -->
      <div class="py-6 flex items-baseline justify-between gap-4">
        <div>
          <p class="text-xs font-bold text-slate-400 uppercase">Tinggi Muka Air (TMA)</p>
          <div class="flex items-baseline gap-2 mt-1">
            <span class="text-5xl sm:text-6xl font-black ${statusMeta.textColor} tracking-tight">${escapeHtml(pos.tinggi)}</span>
            <span class="text-xl font-bold text-slate-500">cm</span>
          </div>
          <p class="text-[11px] font-semibold text-slate-500 mt-1">
            Estimasi Debit: <span class="font-bold text-jabar-navy">${escapeHtml(debitAir)}</span>
          </p>
        </div>

        <!-- Mini Weather & Telemetry Info -->
        <div class="text-right text-xs space-y-1.5">
          <p class="font-bold text-slate-700 flex items-center justify-end gap-1">
            <i class="ph-bold ph-cloud-sun text-sky-500"></i>
            <span>${escapeHtml(pos.kondisiCuaca || 'Berawan')}</span>
          </p>
          <p class="text-[11px] text-slate-500">Unit: <span class="font-semibold text-slate-800">${escapeHtml(pos.petugasPiket || 'Telemetri AWLR')}</span></p>
          ${pos.koordinatPos ? `<p class="text-[10px] font-mono text-slate-400"><i class="ph-fill ph-map-pin text-rose-500"></i> ${escapeHtml(pos.koordinatPos)}</p>` : ''}
        </div>
      </div>

      <!-- Progress Meter Bar -->
      <div class="space-y-1.5">
        <div class="flex justify-between text-[11px] font-semibold text-slate-500">
          <span>Level Tampungan: ${persentase}%</span>
          <span>Batas Siaga 4: ${ambang.siaga4 ?? '-'} cm | Siaga 1: ${ambang.siaga1 ?? '-'} cm</span>
        </div>
        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200">
          <div class="h-full rounded-full transition-all duration-700 ${statusMeta.barColor}" style="width: ${persentase}%"></div>
        </div>
      </div>

      <!-- Card Footer: Last Update -->
      <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-400">
        <span class="flex items-center gap-1.5 text-sky-600 font-bold">
          <i class="ph-bold ph-broadcast text-sky-500"></i>
          <span>Pos Telemetri AWLR</span>
        </span>
        <span>Update: <strong class="text-slate-600">${formatTanggalIndo(pos.lastUpdate)}</strong></span>
      </div>
    `;

    container.appendChild(card);
  });

  renderBerandaTMAMini();
  if (typeof renderTMAWebGISData === 'function') {
    renderTMAWebGISData();
  }
}


async function refreshTMADataManual() {
  showToast('Menghubungi server telemetri resmi BBWS Ciliwung Cisadane & DSDA...', 'info');
  const syncRes = await syncOfficialTMAApi(true);
  if (syncRes.ok && syncRes.data && syncRes.data.monitoringTMA) {
    currentPSDAData = syncRes.data;
    renderTMACards();
    updateTMAChart();
    showToast(syncRes.message || 'Data TMA resmi berhasil disinkronkan!', 'success');
    return;
  }

  const freshData = await fetchPSDAData();
  if (freshData && freshData.monitoringTMA && freshData.monitoringTMA.length) {
    currentPSDAData = freshData;
    renderTMACards();
    updateTMAChart();
    showToast('Data TMA berhasil disegarkan dari server!', 'info');
  }
}

/**
 * ------------------------------------------------------------------------------
 * 5. CHART.JS VISUALISASI HISTORIS TMA MODERN & SMOOTH (4 POS, GRADIENT, CROSSHAIR)
 * ------------------------------------------------------------------------------
 */
const TMA_CHART_PALETTE = [
  { border: '#0ea5e9', top: 'rgba(14, 165, 233, 0.32)', bottom: 'rgba(14, 165, 233, 0.0)' },
  { border: '#10b981', top: 'rgba(16, 185, 129, 0.28)', bottom: 'rgba(16, 185, 129, 0.0)' },
  { border: '#f59e0b', top: 'rgba(245, 158, 11, 0.28)', bottom: 'rgba(245, 158, 11, 0.0)' },
  { border: '#8b5cf6', top: 'rgba(139, 92, 246, 0.28)', bottom: 'rgba(139, 92, 246, 0.0)' }
];

// Plugin kustom Chart.js: Garis Crosshair Vertikal + Garis Batas Ambang Siaga 4
const tmaModernOverlayPlugin = {
  id: 'tmaModernOverlay',
  afterDraw(chart) {
    const { ctx, chartArea, scales } = chart;
    if (!chartArea || !scales.y) return;

    // 1. Garis putus-putus Ambang Siaga 4 untuk pos pertama yang sedang aktif/terlihat
    const posList = (currentPSDAData && currentPSDAData.monitoringTMA) || [];
    let activePos = null;
    for (let i = 0; i < posList.length; i++) {
      if (chart.isDatasetVisible(i)) {
        activePos = posList[i];
        break;
      }
    }

    if (activePos && activePos.ambang && activePos.ambang.siaga4) {
      const siaga4Val = activePos.ambang.siaga4;
      const yPos = scales.y.getPixelForValue(siaga4Val);
      if (yPos >= chartArea.top && yPos <= chartArea.bottom) {
        ctx.save();
        ctx.beginPath();
        ctx.setLineDash([6, 4]);
        ctx.lineWidth = 1.5;
        ctx.strokeStyle = 'rgba(239, 68, 68, 0.65)';
        ctx.moveTo(chartArea.left, yPos);
        ctx.lineTo(chartArea.right, yPos);
        ctx.stroke();

        // Label Ambang Siaga 4
        const labelText = `Batas Siaga 4 (${activePos.namaPos}): ${siaga4Val} cm`;
        ctx.font = '700 10px "Plus Jakarta Sans", sans-serif';
        const textWidth = ctx.measureText(labelText).width;
        const boxX = chartArea.right - textWidth - 16;
        const boxY = Math.max(chartArea.top + 4, yPos - 20);

        ctx.fillStyle = 'rgba(254, 242, 242, 0.92)';
        ctx.strokeStyle = 'rgba(252, 165, 165, 0.9)';
        ctx.setLineDash([]);
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.roundRect(boxX, boxY, textWidth + 12, 17, 6);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = '#dc2626';
        ctx.fillText(labelText, boxX + 6, boxY + 12);
        ctx.restore();
      }
    }

    // 2. Garis Crosshair Vertikal saat kursor diarahkan (hover)
    const activeElements = chart.tooltip && chart.tooltip.getActiveElements ? chart.tooltip.getActiveElements() : [];
    if (activeElements.length > 0) {
      const x = activeElements[0].element.x;
      ctx.save();
      ctx.beginPath();
      ctx.setLineDash([4, 4]);
      ctx.lineWidth = 1.5;
      ctx.strokeStyle = 'rgba(15, 43, 92, 0.35)';
      ctx.moveTo(x, chartArea.top);
      ctx.lineTo(x, chartArea.bottom);
      ctx.stroke();
      ctx.restore();
    }
  }
};

function buildTMADatasets(ctx) {
  const posList = (currentPSDAData && currentPSDAData.monitoringTMA) || [];
  return posList.map((pos, idx) => {
    const pal = TMA_CHART_PALETTE[idx % TMA_CHART_PALETTE.length];
    const grad = ctx.createLinearGradient(0, 0, 0, 340);
    grad.addColorStop(0, pal.top);
    grad.addColorStop(1, pal.bottom);

    return {
      label: pos.namaPos,
      data: pos.histori || [],
      borderColor: pal.border,
      backgroundColor: grad,
      fill: true,
      cubicInterpolationMode: 'monotone',
      tension: 0.42,
      borderWidth: 3,
      pointRadius: 0,
      pointHoverRadius: 7,
      pointHoverBackgroundColor: pal.border,
      pointHoverBorderColor: '#ffffff',
      pointHoverBorderWidth: 3,
      pointHitRadius: 20
    };
  });
}

function initTMAChart() {
  const canvas = document.getElementById('tmaChartCanvas');
  if (!canvas || !currentPSDAData.monitoringTMA || !currentPSDAData.monitoringTMA.length) return;

  const firstPos = currentPSDAData.monitoringTMA[0];
  const labels = (firstPos && firstPos.historiWaktu) || ['12:00', '13:00', '14:00', '15:00', '16:00', 'Sekarang'];
  const ctx = canvas.getContext('2d');

  if (tmaChartInstance) {
    tmaChartInstance.destroy();
  }

  tmaChartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: buildTMADatasets(ctx)
    },
    plugins: [tmaModernOverlayPlugin],
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: 'index',
        intersect: false
      },
      animation: {
        duration: 1100,
        easing: 'easeOutQuart'
      },
      transitions: {
        active: {
          animation: { duration: 250 }
        }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(7, 25, 56, 0.94)',
          titleColor: '#f8fafc',
          bodyColor: '#e2e8f0',
          borderColor: 'rgba(212, 175, 55, 0.45)',
          borderWidth: 1,
          titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: '800' },
          bodyFont: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
          padding: 12,
          cornerRadius: 14,
          boxPadding: 6,
          usePointStyle: true,
          callbacks: {
            title: function (items) {
              return items.length ? `Jam Pantauan: ${items[0].label} WIB` : '';
            },
            label: function (ctxItem) {
              const pos = currentPSDAData.monitoringTMA[ctxItem.datasetIndex];
              const val = ctxItem.raw;
              const st = pos ? hitungStatusTMA(val, pos.ambang).text : 'Normal';
              return ` ${ctxItem.dataset.label}: ${val} cm (${st})`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          suggestedMax: 350,
          border: { display: false },
          grid: {
            color: 'rgba(226, 232, 240, 0.75)',
            drawTicks: false
          },
          ticks: {
            padding: 10,
            color: '#64748b',
            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' },
            callback: (v) => v + ' cm'
          }
        },
        x: {
          border: { display: false },
          grid: { display: false },
          ticks: {
            padding: 8,
            color: '#64748b',
            font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' }
          }
        }
      }
    }
  });

  renderTMAChartLegend();
}

function renderTMAChartLegend() {
  const legendContainer = document.getElementById('tmaChartLegend');
  if (!legendContainer || !currentPSDAData.monitoringTMA) return;

  legendContainer.innerHTML = '';

  currentPSDAData.monitoringTMA.forEach((pos, idx) => {
    const pal = TMA_CHART_PALETTE[idx % TMA_CHART_PALETTE.length];
    const isVisible = tmaChartInstance ? tmaChartInstance.isDatasetVisible(idx) : true;

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = `chart-chip ${isVisible ? '' : 'inactive'}`;
    btn.innerHTML = `
      <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background-color: ${pal.border}"></span>
      <span>${escapeHtml(pos.namaPos)}</span>
      <span class="font-mono text-[10px] text-slate-400">(${pos.tinggi} cm)</span>
    `;
    btn.onclick = () => toggleTMADataset(idx);
    legendContainer.appendChild(btn);
  });
}

function toggleTMADataset(idx) {
  if (!tmaChartInstance) return;
  const isVisible = tmaChartInstance.isDatasetVisible(idx);
  tmaChartInstance.setDatasetVisibility(idx, !isVisible);
  tmaChartInstance.update();
  renderTMAChartLegend();
}

function updateTMAChart() {
  const canvas = document.getElementById('tmaChartCanvas');
  if (!tmaChartInstance || !canvas) {
    initTMAChart();
    return;
  }

  const posList = currentPSDAData.monitoringTMA || [];
  if (posList.length !== tmaChartInstance.data.datasets.length) {
    initTMAChart();
    return;
  }

  if (posList[0] && posList[0].historiWaktu) {
    tmaChartInstance.data.labels = posList[0].historiWaktu;
  }

  posList.forEach((pos, idx) => {
    if (tmaChartInstance.data.datasets[idx]) {
      tmaChartInstance.data.datasets[idx].data = pos.histori || [];
      tmaChartInstance.data.datasets[idx].label = pos.namaPos;
    }
  });

  tmaChartInstance.update();
  renderTMAChartLegend();
}

/**
 * ------------------------------------------------------------------------------
 * 6. WEBGIS TERINTEGRASI POS TMA, PDA & PCH (DINAS SDA JABAR + BBWS)
 * ------------------------------------------------------------------------------
 */
let tmaWebgisMap = null;
let tmaWebgisMarkers = [];
let tmaWebgisFilter = 'all';
let tmaWebgisArcGISLoaded = false;

function parseLatLngString(coordStr) {
  const m = String(coordStr || '').match(/(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)/);
  if (!m) return null;
  const lat = parseFloat(m[1]);
  const lng = parseFloat(m[2]);
  if (!Number.isFinite(lat) || !Number.isFinite(lng)) return null;
  return { lat, lng };
}

function getCombinedWebGISStations() {
  const items = [];
  const tmaList = (currentPSDAData && currentPSDAData.monitoringTMA) || [];

  tmaList.forEach((pos) => {
    const coords = parseLatLngString(pos.koordinatPos);
    if (!coords) return;
    items.push({
      key: `tma-${pos.id}`,
      category: 'tma',
      jenis: 'TMA',
      namaPos: pos.namaPos,
      kodePos: pos.kodeStasiun || pos.id,
      sungai: pos.sungai || '-',
      wilayah: pos.wilayah || 'WS Ciliwung-Cisadane',
      lat: coords.lat,
      lng: coords.lng,
      tinggi: pos.tinggi,
      debit: pos.debit,
      status: pos.status || 'Normal',
      sumberData: pos.sumberData || 'BBWS Ciliwung Cisadane',
      lastUpdate: pos.lastUpdate
    });
  });

  const hidroList = (currentPSDAData && currentPSDAData.webgisPosHidrologi) || [];
  hidroList.forEach((pos) => {
    if (!Number.isFinite(Number(pos.lat)) || !Number.isFinite(Number(pos.lng))) return;
    items.push({
      key: `hidro-${pos.id || pos.namaPos}`,
      category: pos.jenis === 'PCH' ? 'PCH' : 'PDA',
      jenis: pos.jenis === 'PCH' ? 'PCH' : 'PDA',
      namaPos: pos.namaPos,
      kodePos: pos.kodePos || pos.jenis,
      sungai: pos.sungai || 'WS Ciliwung-Cisadane',
      wilayah: pos.wilayah || 'Wilayah Bodebek',
      lat: Number(pos.lat),
      lng: Number(pos.lng),
      siaga3_cm: pos.siaga3_cm,
      siaga2_cm: pos.siaga2_cm,
      siaga1_cm: pos.siaga1_cm,
      sumberData: pos.sumberData || 'Dinas SDA Jawa Barat (SISDA)'
    });
  });

  return items;
}

async function fetchArcGISJabarFallbackIfNeeded() {
  if (tmaWebgisArcGISLoaded || !currentPSDAData) return;
  const existing = currentPSDAData.webgisPosHidrologi || [];
  // Jika sudah ada lebih dari 2 pos (hasil sinkronisasi server PHP), tidak perlu fetch ulang
  if (existing.length > 2) {
    tmaWebgisArcGISLoaded = true;
    return;
  }
  tmaWebgisArcGISLoaded = true;

  const base = 'https://arcgis.jabarprov.go.id/arcgis/rest/services/perangkat_daerah/DSDA/MapServer/';
  const specs = [
    { jenis: 'PDA', layers: [9, 13, 11] },
    { jenis: 'PCH', layers: [4, 8, 6] }
  ];

  const fetched = [];
  const seen = new Set(existing.map((x) => `${x.jenis}|${String(x.namaPos || '').toLowerCase()}`));

  await Promise.allSettled(specs.flatMap((spec) => spec.layers.map(async (layerId) => {
    const url = `${base}${layerId}/query?where=1%3D1&geometry=106.39,-6.80,107.30,-5.90`
      + '&geometryType=esriGeometryEnvelope&inSR=4326&spatialRel=esriSpatialRelIntersects'
      + '&outFields=*&returnGeometry=true&outSR=4326&f=json';
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);
    try {
      const res = await fetch(url, { signal: ctrl.signal });
      clearTimeout(timer);
      if (!res.ok) return;
      const json = await res.json();
      if (!Array.isArray(json.features)) return;

      json.features.forEach((f) => {
        if (!f.geometry || !Number.isFinite(f.geometry.x) || !Number.isFinite(f.geometry.y)) return;
        const a = f.attributes || {};
        const nama = String(a.NAMOBJ || a.NAMA || a.nama || a.NAMA_POS || `${spec.jenis} DSDA Jabar`).trim();
        const key = `${spec.jenis}|${nama.toLowerCase()}`;
        if (seen.has(key)) return;
        seen.add(key);

        fetched.push({
          id: `${spec.jenis.toLowerCase()}-${a.OBJECTID || fetched.length}`,
          kodePos: a.KODE_POS || a.ID_POS || `${spec.jenis}-JBR`,
          jenis: spec.jenis,
          namaPos: nama,
          sungai: a.SUNGAI || a.DAS || 'WS Ciliwung-Cisadane',
          wilayah: a.KAB_KOTA || a.WILAYAH || 'Wilayah Bodebek',
          lat: Number(f.geometry.y.toFixed(6)),
          lng: Number(f.geometry.x.toFixed(6)),
          sumberData: 'Dinas SDA Jawa Barat (SISDA ArcGIS)'
        });
      });
    } catch (_) {
      clearTimeout(timer);
    }
  })));

  if (fetched.length > 0) {
    currentPSDAData.webgisPosHidrologi = existing.concat(fetched);
    renderTMAWebGISData();
  }
}

function ensureTMAWebGISReady() {
  const container = document.getElementById('tmaWebgisMap');
  if (!container || typeof maplibregl === 'undefined') return;

  if (!tmaWebgisMap) {
    tmaWebgisMap = new maplibregl.Map({
      container: 'tmaWebgisMap',
      style: {
        version: 8,
        sources: {
          osm: {
            type: 'raster',
            tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
            tileSize: 256,
            attribution: '&copy; OpenStreetMap contributors | Dinas SDA Jabar & BBWS'
          }
        },
        layers: [{ id: 'osm-tiles', type: 'raster', source: 'osm' }]
      },
      center: [106.85, -6.44],
      zoom: 9.6
    });
    tmaWebgisMap.addControl(new maplibregl.NavigationControl(), 'top-right');
    tmaWebgisMap.on('load', () => {
      renderTMAWebGISData();
    });
  } else {
    tmaWebgisMap.resize();
    renderTMAWebGISData();
  }

  fetchArcGISJabarFallbackIfNeeded();
}

function setTMAWebGISFilter(filter) {
  tmaWebgisFilter = filter || 'all';
  document.querySelectorAll('.webgis-filter-btn').forEach((btn) => {
    const active = btn.getAttribute('data-webgis-filter') === tmaWebgisFilter;
    btn.className = active
      ? 'webgis-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-jabar-navy text-white transition-all'
      : 'webgis-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all';
  });
  renderTMAWebGISData();
}

function focusTMAWebGISStation(lat, lng) {
  if (!tmaWebgisMap) return;
  tmaWebgisMap.flyTo({ center: [lng, lat], zoom: 13.5, speed: 1.2 });
}

function renderTMAWebGISData() {
  const listEl = document.getElementById('tmaWebgisPosList');
  const countBadge = document.getElementById('tmaWebgisCountBadge');
  const dbBadge = document.getElementById('tmaDbStatusBadge');

  if (dbBadge && currentPSDAData && currentPSDAData.tmaMeta && currentPSDAData.tmaMeta.databaseStatus) {
    const dbMeta = currentPSDAData.tmaMeta.databaseStatus;
    dbBadge.innerHTML = `
      <i class="ph-bold ph-database ${dbMeta.connected ? 'text-emerald-600' : 'text-sky-600'}"></i>
      <span>${escapeHtml(dbMeta.message)}</span>
    `;
  }

  const allItems = getCombinedWebGISStations();
  const filtered = tmaWebgisFilter === 'all'
    ? allItems
    : allItems.filter((item) => item.category === tmaWebgisFilter);

  if (countBadge) {
    countBadge.textContent = `${filtered.length} Pos`;
  }

  if (listEl) {
    listEl.innerHTML = '';
    if (!filtered.length) {
      listEl.innerHTML = '<p class="text-xs text-slate-400 text-center py-6">Tidak ada pos pada filter ini.</p>';
    } else {
      filtered.forEach((item) => {
        const badgeClass = item.jenis === 'TMA'
          ? 'bg-emerald-100 text-emerald-800'
          : (item.jenis === 'PDA' ? 'bg-cyan-100 text-cyan-800' : 'bg-sky-100 text-sky-800');
        const extraInfo = item.jenis === 'TMA'
          ? `<span class="font-black text-jabar-navy">${escapeHtml(item.tinggi)} cm</span> · <span class="text-slate-500">${escapeHtml(item.status)}</span>`
          : `<span class="text-slate-500">${escapeHtml(item.wilayah)}</span>`;

        const row = document.createElement('button');
        row.type = 'button';
        row.onclick = () => focusTMAWebGISStation(item.lat, item.lng);
        row.className = 'w-full text-left bg-white hover:bg-sky-50/70 border border-slate-200/80 rounded-xl p-2.5 transition-all space-y-1 shadow-sm';
        row.innerHTML = `
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-jabar-navy truncate">${escapeHtml(item.namaPos)}</span>
            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full flex-shrink-0 ${badgeClass}">${escapeHtml(item.jenis)}</span>
          </div>
          <div class="text-[11px] flex items-center justify-between gap-2">
            <span class="text-slate-500 truncate">${escapeHtml(item.sungai)}</span>
            <span class="flex-shrink-0">${extraInfo}</span>
          </div>
        `;
        listEl.appendChild(row);
      });
    }
  }

  if (tmaWebgisMap && typeof maplibregl !== 'undefined') {
    tmaWebgisMarkers.forEach((m) => m.remove());
    tmaWebgisMarkers = [];

    filtered.forEach((item) => {
      const el = document.createElement('div');
      const color = item.jenis === 'TMA' ? '#10b981' : (item.jenis === 'PDA' ? '#0891b2' : '#0284c7');
      const size = item.jenis === 'TMA' ? '16px' : '12px';
      el.style.cssText = `width:${size};height:${size};border-radius:9999px;background:${color};border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.35);cursor:pointer;`;

      let popupHtml = `<div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:190px;font-size:12px;">
        <div style="font-weight:800;color:#0f2b5c;margin-bottom:2px;">${escapeHtml(item.namaPos)}</div>
        <div style="font-size:10px;color:#64748b;margin-bottom:6px;">${escapeHtml(item.kodePos)} · ${escapeHtml(item.sungai)}</div>`;
      if (item.jenis === 'TMA') {
        popupHtml += `<div style="background:#f8fafc;padding:6px;border-radius:8px;margin-bottom:4px;">
          <div>TMA Terkini: <strong>${escapeHtml(item.tinggi)} cm</strong> (${escapeHtml(item.status)})</div>
          <div>Estimasi Debit: <strong>${escapeHtml(item.debit ?? '-')} m³/dtk</strong></div>
        </div>`;
      } else if (item.siaga3_cm || item.siaga1_cm) {
        popupHtml += `<div style="background:#f8fafc;padding:6px;border-radius:8px;margin-bottom:4px;font-size:11px;">
          Siaga 3: ${escapeHtml(item.siaga3_cm ?? '-')} cm | Siaga 1: ${escapeHtml(item.siaga1_cm ?? '-')} cm
        </div>`;
      }
      popupHtml += `<div style="font-size:10px;color:#0284c7;">${escapeHtml(item.sumberData)}</div></div>`;

      const marker = new maplibregl.Marker({ element: el })
        .setLngLat([item.lng, item.lat])
        .setPopup(new maplibregl.Popup({ offset: 14 }).setHTML(popupHtml))
        .addTo(tmaWebgisMap);

      tmaWebgisMarkers.push(marker);
    });
  }
}

