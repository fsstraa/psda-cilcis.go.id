/**
 * ------------------------------------------------------------------------------
 * 12. PETA 3D KANTOR (MapLibre GL) & HELPER KOORDINAT
 * ------------------------------------------------------------------------------
 */
const DEFAULT_OFFICE_LAT = -6.6002273;
const DEFAULT_OFFICE_LNG = 106.7912986;
const DEFAULT_OFFICE_DMS = '6°36\'0.8"S 106°47\'28.7"E';

let officeMapInstance = null;
let officeMapMarker = null;
let officeMapMode = '3d-satelit';
let officeMapOrbitId = null;
let officeMapIframeSrc = '';

function parseOfficeCoordinates(raw) {
  const fallback = { lat: DEFAULT_OFFICE_LAT, lng: DEFAULT_OFFICE_LNG };
  const s = String(raw || '').trim();
  if (!s) return fallback;
  const dms = s.match(/(\d+(?:\.\d+)?)\s*°\s*(\d+(?:\.\d+)?)\s*['′]\s*(\d+(?:\.\d+)?)\s*(?:"|″|'')?\s*([NSns])[\s,;]+(\d+(?:\.\d+)?)\s*°\s*(\d+(?:\.\d+)?)\s*['′]\s*(\d+(?:\.\d+)?)\s*(?:"|″|'')?\s*([EWew])/);
  if (dms) {
    let lat = +dms[1] + +dms[2] / 60 + +dms[3] / 3600;
    let lng = +dms[5] + +dms[6] / 60 + +dms[7] / 3600;
    if (/s/i.test(dms[4])) lat = -lat;
    if (/w/i.test(dms[8])) lng = -lng;
    return { lat, lng };
  }
  const dec = s.match(/(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)/);
  if (dec) {
    const lat = +dec[1];
    const lng = +dec[2];
    if (Math.abs(lat) <= 90 && Math.abs(lng) <= 180) return { lat, lng };
  }
  return fallback;
}

function formatDecimalToDMS(lat, lng) {
  const part = (v, pos, neg) => {
    const hemi = v >= 0 ? pos : neg;
    const a = Math.abs(v);
    let d = Math.floor(a);
    let m = Math.floor((a - d) * 60);
    let s = Math.round(((a - d) * 60 - m) * 60 * 10) / 10;
    if (s >= 60) { s = 0; m += 1; }
    if (m >= 60) { m = 0; d += 1; }
    return `${d}°${m}'${s.toFixed(1)}"${hemi}`;
  };
  return `${part(lat, 'N', 'S')} ${part(lng, 'E', 'W')}`;
}

function buildGoogleMaps3DUrl(lat, lng) {
  const dms = encodeURIComponent(formatDecimalToDMS(lat, lng)).replace(/%20/g, '+');
  return `https://www.google.com/maps/place/${escapeHtml(dms)}/@${lat.toFixed(6)},${lng.toFixed(6)},165a,35y,352h,55t/data=!3m1!1e3`;
}

function buildGoogleMapsDirectionsUrl(lat, lng) {
  return `https://www.google.com/maps/dir/?api=1&destination=${lat.toFixed(6)},${lng.toFixed(6)}`;
}

function getOfficeCoords() {
  const k = (currentPSDAData && currentPSDAData.kontak) || {};
  const c = parseOfficeCoordinates(k.koordinatDMS || k.koordinat);
  return { lat: c.lat, lng: c.lng, dms: formatDecimalToDMS(c.lat, c.lng), kontak: k };
}

function syncOfficeMapLinks() {
  const { lat, lng, dms } = getOfficeCoords();
  const url3d = buildGoogleMaps3DUrl(lat, lng);
  const setHref = (id, href) => { const el = document.getElementById(id); if (el) el.href = href; };
  setHref('kontakMaps3DLink', url3d);
  setHref('kontakDirectionsLink', buildGoogleMapsDirectionsUrl(lat, lng));
  setHref('footerAlamatLink', url3d);
  const txt = document.getElementById('kontakKoordinatText');
  if (txt) txt.textContent = `Koordinat: ${escapeHtml(dms)} (${lat.toFixed(6)}, ${lng.toFixed(6)})`;
  const footerTxt = document.getElementById('footerAlamatText');
  const k = (currentPSDAData && currentPSDAData.kontak) || {};
  if (footerTxt && k.alamat) footerTxt.textContent = k.alamat;

  if (officeMapInstance && officeMapMarker) {
    officeMapMarker.setLngLat([lng, lat]);
    const src = officeMapInstance.getSource && officeMapInstance.getSource('office-building-highlight');
    if (src && src.setData) src.setData(buildOfficeFootprintGeoJSON(lat, lng));
  }

  const setText = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
  setText('gmapsCardCoord', dms);
  if (k.alamat) setText('gmapsCardAddr', `${k.instansi || 'UPTD PSDA WS Ciliwung - Cisadane'} • ${k.alamat}`);
  setHref('gmapsCardExternalLink', url3d);
  setHref('gmapsCardDirLink', buildGoogleMapsDirectionsUrl(lat, lng));
  if (officeMapMode === 'gmaps') loadOfficeGmapsIframe();
}

function buildOfficeFootprintGeoJSON(lat, lng) {
  // Denah bangunan kantor perkiraan (~16 m x 12 m, diputar -12°) sebagai penanda 3D
  const halfW = 8;
  const halfH = 6;
  const rot = (-12 * Math.PI) / 180;
  const mPerDegLat = 111320;
  const mPerDegLng = 111320 * Math.cos((lat * Math.PI) / 180);
  const corners = [[-halfW, -halfH], [halfW, -halfH], [halfW, halfH], [-halfW, halfH], [-halfW, -halfH]];
  const ring = corners.map(([x, y]) => {
    const rx = x * Math.cos(rot) - y * Math.sin(rot);
    const ry = x * Math.sin(rot) + y * Math.cos(rot);
    return [lng + rx / mPerDegLng, lat + ry / mPerDegLat];
  });
  return {
    type: 'FeatureCollection',
    features: [{ type: 'Feature', properties: {}, geometry: { type: 'Polygon', coordinates: [ring] } }]
  };
}

function copyOfficeCoordinates() {
  const { lat, lng, dms } = getOfficeCoords();
  const text = `${escapeHtml(dms)} (${lat.toFixed(6)}, ${lng.toFixed(6)})`;
  const done = () => showToast('Koordinat kantor disalin.', 'success');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(done).catch(() => showToast(text, 'info'));
  } else {
    showToast(text, 'info');
  }
}

function loadOfficeGmapsIframe() {
  const iframe = document.getElementById('officeMapGmapsIframe');
  if (!iframe) return;
  const { lat, lng } = getOfficeCoords();
  const src = `https://maps.google.com/maps?q=${lat.toFixed(6)},${lng.toFixed(6)}&hl=id&z=19&t=h&output=embed`;
  if (officeMapIframeSrc !== src) {
    iframe.src = src;
    officeMapIframeSrc = src;
  }
}

function ensureOffice3DMapReady() {
  if (officeMapInstance) {
    if (officeMapMode !== 'gmaps') officeMapInstance.resize();
    return;
  }
  const container = document.getElementById('officeMap3DCanvas');
  if (!container || !currentPSDAData) return;

  if (typeof maplibregl === 'undefined') {
    setOfficeMapMode('gmaps');
    return;
  }

  const { lat, lng, kontak, dms } = getOfficeCoords();
  try {
    officeMapInstance = new maplibregl.Map({
      container,
      style: 'https://tiles.openfreemap.org/styles/liberty',
      center: [lng, lat],
      zoom: 18.4,
      pitch: 62,
      bearing: -24,
      maxPitch: 78,
      antialias: true
    });
  } catch (err) {
    officeMapInstance = null;
    setOfficeMapMode('gmaps');
    return;
  }

  officeMapInstance.addControl(
    new maplibregl.NavigationControl({ visualizePitch: true, showCompass: true, showZoom: true }),
    'top-right'
  );

  officeMapInstance.on('error', (e) => {
    // Gagal memuat gaya peta sama sekali: gunakan embed Google Maps
    if (e && e.error && !e.sourceId && !officeMapInstance.getLayer('office-3d-buildings')) {
      console.warn('Peta 3D gagal dimuat, beralih ke Google Maps:', e.error);
      if (!officeMapInstance.__fallbackDone) {
        officeMapInstance.__fallbackDone = true;
        setOfficeMapMode('gmaps');
      }
    }
  });

  officeMapInstance.on('load', () => {
    const style = officeMapInstance.getStyle();
    const layers = (style && style.layers) || [];
    const firstSymbol = layers.find((l) => l.type === 'symbol');
    const beforeId = firstSymbol ? firstSymbol.id : undefined;
    const existingBuilding = layers.find((l) => l['source-layer'] === 'building');
    const buildingSource = existingBuilding ? existingBuilding.source : 'openmaptiles';

    officeMapInstance.addSource('esri-world-imagery', {
      type: 'raster',
      tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
      tileSize: 256,
      maxzoom: 19,
      attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics'
    });
    try {
      officeMapInstance.setSky({
        'sky-color': '#88c6fc',
        'sky-horizon-blend': 0.5,
        'horizon-color': '#f0f6ff',
        'horizon-fog-blend': 0.5,
        'fog-color': '#e6eef8',
        'fog-ground-blend': 0.2
      });
    } catch (_) {}

    officeMapInstance.addLayer({ id: 'office-satellite-layer', type: 'raster', source: 'esri-world-imagery' }, beforeId);

    if (existingBuilding) {
      // Sembunyikan bangunan 2D bawaan agar tidak tumpang tindih dengan ekstrusi 3D
      layers.filter((l) => l['source-layer'] === 'building').forEach((l) => {
        officeMapInstance.setLayoutProperty(l.id, 'visibility', 'none');
      });
    }

    try {
      officeMapInstance.addLayer({
        id: 'office-hybrid-roads',
        type: 'line',
        source: buildingSource,
        'source-layer': 'transportation',
        paint: {
          'line-color': 'rgba(255,255,255,0.42)',
          'line-width': ['interpolate', ['linear'], ['zoom'], 14, 1.2, 18, 3.2]
        }
      }, beforeId);
    } catch (_) {}

    officeMapInstance.addLayer({
      id: 'office-3d-buildings',
      type: 'fill-extrusion',
      source: buildingSource,
      'source-layer': 'building',
      minzoom: 14,
      paint: {
        'fill-extrusion-color': [
          'interpolate', ['linear'], ['coalesce', ['get', 'render_height'], ['get', 'height'], 9],
          0, '#ebe7e0', 20, '#ded9cf', 60, '#c8c1b6'
        ],
        'fill-extrusion-height': ['max', ['coalesce', ['get', 'render_height'], ['get', 'height'], 9], 6.5],
        'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], ['get', 'min_height'], 0],
        'fill-extrusion-vertical-gradient': true,
        'fill-extrusion-opacity': 0.78
      }
    }, beforeId);

    officeMapInstance.addSource('office-building-highlight', {
      type: 'geojson',
      data: buildOfficeFootprintGeoJSON(lat, lng)
    });
    officeMapInstance.addLayer({
      id: 'office-target-3d',
      type: 'fill-extrusion',
      source: 'office-building-highlight',
      paint: {
        'fill-extrusion-color': '#fde68a',
        'fill-extrusion-height': 12.5,
        'fill-extrusion-base': 0,
        'fill-extrusion-vertical-gradient': true,
        'fill-extrusion-opacity': 0.85
      }
    }, beforeId);

    applyOfficeMapMode();
  });

  const el = document.createElement('div');
  el.className = 'office-3d-pin-wrapper';
  el.innerHTML = '<div class="office-3d-label">Kantor UPTD PSDA CILCIS</div><div class="office-3d-pin"></div><div class="office-3d-pin-ring"></div>';
  const popup = new maplibregl.Popup({ offset: 40, maxWidth: '260px' }).setHTML(`
    <div style="font-weight:800;color:#0f2b5c;margin-bottom:2px;">${escapeHtml(kontak.instansi || 'UPTD PSDA WS Ciliwung - Cisadane')}</div>
    <div style="color:#475569;margin-bottom:4px;">${escapeHtml(kontak.alamat || '')}</div>
    <div style="color:#0f172a;font-weight:700;margin-bottom:6px;">${escapeHtml(dms)}</div>
    <div style="display:flex;gap:10px;">
      <a href="${buildGoogleMaps3DUrl(lat, lng)}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-weight:700;">Buka 3D di Google Maps</a>
      <a href="${buildGoogleMapsDirectionsUrl(lat, lng)}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-weight:700;">Rute</a>
    </div>`);
  officeMapMarker = new maplibregl.Marker({ element: el, anchor: 'bottom' })
    .setLngLat([lng, lat])
    .setPopup(popup)
    .addTo(officeMapInstance);

  ['mousedown', 'touchstart', 'wheel'].forEach((evt) => {
    container.addEventListener(evt, () => stopOfficeMapOrbit(), { passive: true });
  });

  updateTiltButtonLabel();
}

function applyOfficeMapMode() {
  const map = officeMapInstance;
  if (!map || !map.getLayer('office-satellite-layer')) return;
  const sat = officeMapMode === '3d-satelit';
  map.setLayoutProperty('office-satellite-layer', 'visibility', sat ? 'visible' : 'none');
  if (map.getLayer('office-hybrid-roads')) {
    map.setLayoutProperty('office-hybrid-roads', 'visibility', sat ? 'visible' : 'none');
  }
  if (map.getLayer('office-3d-buildings')) {
    map.setPaintProperty('office-3d-buildings', 'fill-extrusion-opacity', sat ? 0.78 : 0.94);
  }
}

function setOfficeMapMode(mode) {
  const valid = ['3d-satelit', '3d-peta', 'gmaps'];
  officeMapMode = valid.includes(mode) ? mode : '3d-satelit';

  valid.forEach((m) => {
    const btn = document.getElementById(`mapModeBtn-${m}`);
    if (btn) btn.classList.toggle('active', m === officeMapMode);
  });

  const canvas = document.getElementById('officeMap3DCanvas');
  const iframe = document.getElementById('officeMapGmapsIframe');
  const cam = document.getElementById('officeMapCamControls');
  const isGmaps = officeMapMode === 'gmaps';

  if (isGmaps) stopOfficeMapOrbit();
  if (canvas) canvas.classList.toggle('hidden', isGmaps);
  if (cam) cam.classList.toggle('hidden', isGmaps);
  const placeCard = document.getElementById('gmapsPlaceCard');
  if (placeCard) placeCard.classList.toggle('hidden', isGmaps);
  if (iframe) iframe.classList.toggle('hidden', !isGmaps);

  if (isGmaps) {
    loadOfficeGmapsIframe();
  } else if (officeMapInstance) {
    applyOfficeMapMode();
    officeMapInstance.resize();
  } else {
    ensureOffice3DMapReady();
  }
}

function updateTiltButtonLabel() {
  const btn = document.getElementById('btnToggle3DTilt');
  if (!btn || !officeMapInstance) return;
  btn.textContent = officeMapInstance.getPitch() > 5 ? '2D' : '3D';
}

function toggleOfficeMapTilt() {
  if (!officeMapInstance) return;
  const to3D = officeMapInstance.getPitch() <= 5;
  officeMapInstance.easeTo({ pitch: to3D ? 60 : 0, duration: 700 });
  const btn = document.getElementById('btnToggle3DTilt');
  if (btn) btn.textContent = to3D ? '2D' : '3D';
}

function stopOfficeMapOrbit() {
  if (officeMapOrbitId) {
    cancelAnimationFrame(officeMapOrbitId);
    officeMapOrbitId = null;
  }
  const btn = document.getElementById('btnOrbit3DMap');
  if (btn) btn.classList.remove('active');
}

function toggleOfficeMapOrbit() {
  if (!officeMapInstance) return;
  if (officeMapOrbitId) {
    stopOfficeMapOrbit();
    return;
  }
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    showToast('Putar otomatis dinonaktifkan karena preferensi gerakan dikurangi.', 'info');
    return;
  }
  if (officeMapInstance.getPitch() <= 5) officeMapInstance.easeTo({ pitch: 60, duration: 500 });
  const btn = document.getElementById('btnOrbit3DMap');
  if (btn) btn.classList.add('active');
  const step = () => {
    officeMapInstance.setBearing((officeMapInstance.getBearing() + 0.25) % 360);
    officeMapOrbitId = requestAnimationFrame(step);
  };
  officeMapOrbitId = requestAnimationFrame(step);
}

function resetOfficeMapCamera() {
  if (!officeMapInstance) return;
  stopOfficeMapOrbit();
  const { lat, lng } = getOfficeCoords();
  officeMapInstance.flyTo({ center: [lng, lat], zoom: 18.4, pitch: 62, bearing: -24, duration: 1200 });
  const btn = document.getElementById('btnToggle3DTilt');
  if (btn) btn.textContent = '2D';
}


