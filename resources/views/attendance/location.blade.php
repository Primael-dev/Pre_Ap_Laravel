@extends('layouts.app')

@section('title', 'Localisation — Présence App')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    .page-header { margin-bottom: 1.5rem; }
    .page-header h1 { font-size: 1.3rem; font-weight: 700; letter-spacing: -0.02em; }
    .page-header p { color: var(--muted); font-size: 0.85rem; margin-top: 0.15rem; }

    .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.85rem; font-weight: 500; border: 1px solid; }
    .alert-success { background: var(--success-light); color: #2E9E56; border-color: #B7E8C8; }
    .alert-error { background: var(--danger-light); color: var(--danger); border-color: #F5C6C6; }

    .loc-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 1.5rem; align-items: start; }

    .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow); overflow: hidden; }
    .card-header { padding: 0.9rem 1.2rem; border-bottom: 1px solid var(--border); font-weight: 600; font-size: 0.875rem; background: #F7F8F9; }
    .card-body { padding: 1.2rem; }

    .card-map { display: flex; flex-direction: column; }
    #map { width: 100%; height: 450px; display: block; }

    /* Fix z-index Leaflet vs navbar mobile */
    .leaflet-top,
    .leaflet-bottom { z-index: 400 !important; }
    .leaflet-pane,
    .leaflet-tile,
    .leaflet-marker-icon,
    .leaflet-marker-shadow,
    .leaflet-tile-container,
    .leaflet-zoom-box,
    .leaflet-image-layer,
    .leaflet-layer { z-index: 1 !important; }
    .navbar-mobile { z-index: 500 !important; }
    .drawer-overlay { z-index: 600 !important; }
    .drawer { z-index: 700 !important; }

    .search-wrapper { padding: 0.75rem; border-bottom: 1px solid var(--border); background: #F7F8F9; position: relative; z-index: 450; }
    .search-row { display: flex; gap: 0.5rem; }
    .search-input { flex: 1; padding: 0.6rem 0.9rem; border: 1px solid var(--border); border-radius: var(--radius-sm); font-family: 'DM Sans', sans-serif; font-size: 0.875rem; outline: none; transition: border-color 0.2s; background: white; color: var(--text); }
    .search-input:focus { border-color: var(--primary-dark); }
    .search-btn { padding: 0.6rem 0.9rem; border-radius: var(--radius-sm); border: 1px solid var(--border); background: white; cursor: pointer; color: var(--muted); display: flex; align-items: center; transition: all 0.15s; }
    .search-btn:hover { border-color: var(--primary-dark); color: var(--primary-dark); background: var(--primary-light); }
    .search-results { position: absolute; left: 0.75rem; right: 0.75rem; top: calc(100% - 0.75rem); border: 1px solid var(--border); border-radius: 0 0 var(--radius-sm) var(--radius-sm); background: white; max-height: 200px; overflow-y: auto; display: none; z-index: 450; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .search-result-item { padding: 0.65rem 0.9rem; font-size: 0.82rem; cursor: pointer; border-bottom: 1px solid var(--border); color: var(--text); transition: background 0.1s; line-height: 1.4; }
    .search-result-item:last-child { border-bottom: none; }
    .search-result-item:hover { background: var(--primary-light); color: var(--primary-dark); }
    .search-no-result { padding: 0.65rem 0.9rem; font-size: 0.82rem; color: var(--muted); text-align: center; }

    .form-group { margin-bottom: 1rem; }
    label { display: block; font-size: 0.78rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 0.4rem; }
    input[type=text], input[type=number] { width: 100%; padding: 0.65rem 0.9rem; border-radius: var(--radius-sm); border: 1.5px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 0.875rem; color: var(--text); background: #FAFAFA; outline: none; transition: border-color 0.2s; }
    input[type=text]:focus, input[type=number]:focus { border-color: var(--primary-dark); box-shadow: 0 0 0 3px rgba(9,200,234,0.15); background: white; }
    .hint { font-size: 0.75rem; color: var(--muted); margin-top: 0.3rem; display: block; }

    .coords-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    .gmaps-row { display: flex; gap: 0.5rem; }
    .gmaps-row input { flex: 1; }

    .btn-apply { padding: 0.65rem 0.9rem; border-radius: var(--radius-sm); border: 1px solid var(--border); background: var(--primary-light); color: var(--primary-dark); font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 0.8rem; cursor: pointer; white-space: nowrap; transition: all 0.15s; }
    .btn-apply:hover { background: var(--primary); color: var(--text); border-color: var(--primary); }

    .btn-locate { width: 100%; padding: 0.6rem; border-radius: var(--radius-sm); border: 1px solid var(--border); background: white; color: var(--muted); font-family: 'DM Sans', sans-serif; font-weight: 500; font-size: 0.82rem; cursor: pointer; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; transition: all 0.15s; }
    .btn-locate:hover { border-color: var(--primary-dark); color: var(--primary-dark); background: var(--primary-light); }

    .btn-submit { width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: none; background: var(--primary); color: var(--text); font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: background 0.15s; margin-top: 0.5rem; box-shadow: 0 2px 8px rgba(9,200,234,0.3); }
    .btn-submit:hover { background: var(--primary-dark); color: white; }

    @media (max-width: 768px) {
        .loc-grid { grid-template-columns: 1fr; }
        #map { height: 300px; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Localisation de l'entreprise</h1>
    <p>Définissez la zone de pointage autorisée</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="loc-grid">

    <!-- Carte -->
    <div class="card card-map">
        <div class="card-header">Carte — Recherchez ou cliquez pour placer le marqueur</div>
        <div class="search-wrapper">
            <div class="search-row">
                <input type="text" class="search-input" id="search-input" placeholder="Rechercher une adresse, un lieu...">
                <button class="search-btn" onclick="searchLocation()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                </button>
            </div>
            <div class="search-results" id="search-results"></div>
        </div>
        <div id="map"></div>
    </div>

    <!-- Formulaire -->
    <div class="card">
        <div class="card-header">Paramètres</div>
        <div class="card-body">
            <button class="btn-locate" onclick="locateMe()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                Utiliser ma position actuelle
            </button>

            <form method="POST" action="{{ route('attendance.location.update') }}">
                @csrf

                <div class="form-group">
                    <label>Nom de l'entreprise</label>
                    <input type="text" name="company_name" id="company_name" value="{{ $settings['company_name'] }}" required>
                </div>

                <div class="form-group">
                    <label>Coller depuis Google Maps</label>
                    <div class="gmaps-row">
                        <input type="text" id="gmaps-paste" placeholder="ex: 6.3707018, 2.4500648">
                        <button type="button" class="btn-apply" onclick="parseGmaps()">Appliquer</button>
                    </div>
                    <span class="hint">Clic droit sur Google Maps → copier les coordonnées</span>
                </div>

                <div class="form-group">
                    <label>Coordonnées GPS</label>
                    <div class="coords-row">
                        <div>
                            <input type="text" name="company_lat" id="company_lat" value="{{ $settings['company_lat'] }}" placeholder="Latitude" required>
                            <span class="hint">Latitude</span>
                        </div>
                        <div>
                            <input type="text" name="company_lng" id="company_lng" value="{{ $settings['company_lng'] }}" placeholder="Longitude" required>
                            <span class="hint">Longitude</span>
                        </div>
                    </div>
                    <span class="hint" style="margin-top:0.5rem;">Cliquez sur la carte pour mettre à jour</span>
                </div>

                <div class="form-group">
                    <label>Rayon autorisé (mètres)</label>
                    <input type="number" name="company_radius" id="company_radius" value="{{ $settings['company_radius'] }}" min="50" max="1000" required>
                    <span class="hint">Entre 50m et 1000m</span>
                </div>

                <button type="submit" class="btn-submit">Enregistrer</button>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const initLat = {{ $settings['company_lat'] }};
    const initLng = {{ $settings['company_lng'] }};
    const initRadius = {{ $settings['company_radius'] }};

    const map = L.map('map').setView([initLat, initLng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

    const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);
    const circle = L.circle([initLat, initLng], { radius: initRadius, color: '#09C8EA', fillColor: '#09C8EA', fillOpacity: 0.08 }).addTo(map);

    setTimeout(function() { map.invalidateSize(); }, 200);

    function updateFields(lat, lng) {
        document.getElementById('company_lat').value = lat.toFixed(8);
        document.getElementById('company_lng').value = lng.toFixed(8);
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
        map.setView([lat, lng], 16);
    }

    marker.on('dragend', function(e) { const p = e.target.getLatLng(); updateFields(p.lat, p.lng); });
    map.on('click', function(e) { updateFields(e.latlng.lat, e.latlng.lng); });
    document.getElementById('company_radius').addEventListener('input', function() { circle.setRadius(parseInt(this.value) || 200); });

    function locateMe() {
        if (!navigator.geolocation) return alert('Géolocalisation non supportée.');
        navigator.geolocation.getCurrentPosition(function(pos) { updateFields(pos.coords.latitude, pos.coords.longitude); });
    }

    function parseGmaps() {
        const raw = document.getElementById('gmaps-paste').value.trim();
        const parts = raw.split(',').map(s => parseFloat(s.trim()));
        if (parts.length === 2 && !isNaN(parts[0]) && !isNaN(parts[1])) {
            updateFields(parts[0], parts[1]);
            document.getElementById('gmaps-paste').value = '';
        } else { alert('Format invalide. Exemple : 6.3707018, 2.4500648'); }
    }

    let searchTimeout = null;
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const q = this.value.trim();
        if (q.length < 3) { searchResults.style.display = 'none'; return; }
        searchTimeout = setTimeout(() => searchLocation(), 600);
    });
    searchInput.addEventListener('keydown', function(e) { if (e.key === 'Enter') { e.preventDefault(); searchLocation(); } });
    document.addEventListener('click', function(e) { if (!e.target.closest('.search-wrapper')) searchResults.style.display = 'none'; });

    function searchLocation() {
        const q = searchInput.value.trim();
        if (!q) return;
        searchResults.innerHTML = '<div class="search-no-result">Recherche en cours...</div>';
        searchResults.style.display = 'block';
        fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(q)}&format=json&limit=5`, { headers: { 'Accept-Language': 'fr' } })
        .then(r => r.json())
        .then(data => {
            if (!data.length) { searchResults.innerHTML = '<div class="search-no-result">Aucun résultat. Essayez les coordonnées Google Maps.</div>'; return; }
            searchResults.innerHTML = '';
            data.forEach(item => {
                const div = document.createElement('div');
                div.className = 'search-result-item';
                div.textContent = item.display_name;
                div.onclick = function() { updateFields(parseFloat(item.lat), parseFloat(item.lon)); searchInput.value = item.display_name; searchResults.style.display = 'none'; };
                searchResults.appendChild(div);
            });
        })
        .catch(() => { searchResults.innerHTML = '<div class="search-no-result">Erreur de recherche.</div>'; });
    }
</script>
@endsection