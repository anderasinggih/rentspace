@php
    $storeAddress = \App\Models\Setting::getVal('admin_address', 'Jl. Jend. Sudirman, Purwokerto');
    $storeCity = \App\Services\SeoService::cityName();
    $mapLat = (float) (\App\Models\Setting::getVal('admin_map_lat') ?: \App\Services\SeoService::GEO_LAT);
    $mapLng = (float) (\App\Models\Setting::getVal('admin_map_lng') ?: \App\Services\SeoService::GEO_LNG);
    $rawMapsUrl = trim((string) \App\Models\Setting::getVal('admin_maps_url', ''));
    $mapsLink = $rawMapsUrl !== '' ? $rawMapsUrl : "https://www.google.com/maps?q={$mapLat},{$mapLng}";
@endphp

<section id="lokasi" class="mt-16 pt-8 border-t border-border">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-primary mb-1">Lokasi Kami</p>
            <h2 class="text-[21px] sm:text-[34px] font-black tracking-tight text-foreground leading-tight">
                Rent Space {{ $storeCity }}
            </h2>
            <p class="text-[13px] sm:text-[16px] text-muted-foreground mt-1 max-w-2xl leading-relaxed">
                {{ $storeAddress }}
            </p>
        </div>

        <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer"
           class="rs-btn-primary shrink-0 w-full sm:w-auto">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>Buka di Google Maps</span>
        </a>
    </div>

    <div class="rs-card relative overflow-hidden">
        <div id="rentspace-location-map"
             data-lat="{{ $mapLat }}"
             data-lng="{{ $mapLng }}"
             data-title="Rent Space {{ $storeCity }}"
             data-address="{{ $storeAddress }}"
             data-url="{{ $mapsLink }}"
             class="w-full h-[300px] sm:h-[380px] z-0"></div>
    </div>
</section>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    (function() {
        function initLocationMap() {
            const el = document.getElementById('rentspace-location-map');
            if (!el || typeof window.L === 'undefined') return;
            if (el.dataset.mapReady === '1') return;

            const lat = parseFloat(el.dataset.lat);
            const lng = parseFloat(el.dataset.lng);
            if (isNaN(lat) || isNaN(lng)) return;

            el.dataset.mapReady = '1';

            const map = L.map(el, {
                center: [lat, lng],
                zoom: 17,
                maxZoom: 20,
                scrollWheelZoom: false,
                attributionControl: true
            });

            // Mode Satelit Esri World Imagery HD + Label Jalan & Wilayah (gaya NOC/GIS tajam)
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 20,
                maxNativeZoom: 19,
                detectRetina: true,
                attribution: 'Tiles &copy; Esri'
            }).addTo(map);

            L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 20,
                maxNativeZoom: 19,
                detectRetina: true,
                opacity: 0.85
            }).addTo(map);

            L.tileLayer('https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 20,
                maxNativeZoom: 19,
                detectRetina: true,
                opacity: 1
            }).addTo(map);

            const pinIcon = L.divIcon({
                className: 'rentspace-map-pin',
                html: '<div style="width:18px;height:18px;border-radius:9999px;background:#0a84ff;border:3px solid #ffffff;box-shadow:0 0 0 6px rgba(10,132,255,0.28),0 4px 12px rgba(0,0,0,0.45);"></div>',
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });

            const popupHtml = '<div style="font-family:Helvetica,Arial,sans-serif;min-width:160px;">'
                + '<div style="font-weight:700;font-size:13px;margin-bottom:4px;">' + (el.dataset.title || 'Rent Space') + '</div>'
                + '<div style="font-size:12px;color:#52525b;margin-bottom:8px;line-height:1.35;">' + (el.dataset.address || '') + '</div>'
                + '<a href="' + el.dataset.url + '" target="_blank" rel="noopener" style="font-size:12px;font-weight:700;color:#0a84ff;text-decoration:none;">Petunjuk Arah &rsaquo;</a>'
                + '</div>';

            L.marker([lat, lng], { icon: pinIcon })
                .addTo(map)
                .bindPopup(popupHtml);

            setTimeout(() => map.invalidateSize(), 250);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLocationMap);
        } else {
            initLocationMap();
        }
        document.addEventListener('livewire:navigated', initLocationMap);
    })();
</script>
