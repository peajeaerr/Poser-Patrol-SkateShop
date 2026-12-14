<?php
    $prefix      = $prefix ?? '';
    $provId      = old($prefix . 'province_id', $provinceId ?? '');
    $provName    = old($prefix . 'province_name', $provinceName ?? '');
    $regId       = old($prefix . 'regency_id', $regencyId ?? '');
    $regName     = old($prefix . 'regency_name', $regencyName ?? '');
    $distId      = old($prefix . 'district_id', $districtId ?? '');
    $distName    = old($prefix . 'district_name', $districtName ?? '');
    $villId      = old($prefix . 'village_id', $villageId ?? '');
    $villName    = old($prefix . 'village_name', $villageName ?? '');
    $postalVal   = old($prefix . 'postal_code', $postalCode ?? '');
    $latVal      = old($prefix . 'latitude', $latitude ?? '');
    $lngVal      = old($prefix . 'longitude', $longitude ?? '');
    $uid         = 'rmp_' . uniqid();
?>

<?php if (! $__env->hasRenderedOnce('d31c412a-c321-404f-b47a-721455b7a76f')): $__env->markAsRenderedOnce('d31c412a-c321-404f-b47a-721455b7a76f'); ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<?php endif; ?>

<div class="space-y-4" id="<?php echo e($uid); ?>">
    
    <input type="hidden" name="<?php echo e($prefix); ?>province_name" data-role="province-name" value="<?php echo e($provName); ?>">
    <input type="hidden" name="<?php echo e($prefix); ?>regency_name" data-role="regency-name" value="<?php echo e($regName); ?>">
    <input type="hidden" name="<?php echo e($prefix); ?>district_name" data-role="district-name" value="<?php echo e($distName); ?>">
    <input type="hidden" name="<?php echo e($prefix); ?>village_name" data-role="village-name" value="<?php echo e($villName); ?>">

    
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="label">Provinsi</label>
            <select name="<?php echo e($prefix); ?>province_id" data-role="province" class="field">
                <option value="">Memuat provinsi...</option>
            </select>
            <?php $__errorArgs = [$prefix . 'province_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="label">Kabupaten / Kota</label>
            <select name="<?php echo e($prefix); ?>regency_id" data-role="regency" class="field" disabled>
                <option value="">Pilih provinsi dulu...</option>
            </select>
            <?php $__errorArgs = [$prefix . 'regency_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    
    <div class="grid sm:grid-cols-3 gap-4">
        <div>
            <label class="label">Kecamatan</label>
            <select name="<?php echo e($prefix); ?>district_id" data-role="district" class="field" disabled>
                <option value="">Pilih kab/kota dulu...</option>
            </select>
            <?php $__errorArgs = [$prefix . 'district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="label">Desa / Kelurahan</label>
            <select name="<?php echo e($prefix); ?>village_id" data-role="village" class="field" disabled>
                <option value="">Pilih kecamatan dulu...</option>
            </select>
            <?php $__errorArgs = [$prefix . 'village_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div>
            <label class="label">Kode pos</label>
            <input type="text" name="<?php echo e($prefix); ?>postal_code" data-role="postal" value="<?php echo e($postalVal); ?>" maxlength="5" inputmode="numeric" placeholder="5 digit" class="field">
            <?php $__errorArgs = [$prefix . 'postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="err"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    
    <div class="border border-[#e0e0e0] rounded-2xl p-4 bg-[#fafafa] space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <span class="block text-xs font-bold uppercase tracking-wide">Pinpoint Lokasi di Peta</span>
                <span class="block text-[11px] text-[#6b6b6b] normal-case">Klik peta atau geser pin merah untuk menyesuaikan titik rumah / patokan kurir.</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" data-role="locate-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-black text-white text-[11px] font-bold uppercase tracking-wide hover:bg-[#2b2b2b] transition">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                    Lokasi Saya
                </button>
            </div>
        </div>

        <div data-role="map" class="w-full h-64 md:h-72 rounded-xl overflow-hidden border border-[#d6d6d6] z-0 bg-[#eaeaea]"></div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#6b6b6b] normal-case">
            <span data-role="map-status">Pilih wilayah di atas atau klik peta untuk menandai titik lokasi.</span>
            <span data-role="coord-badge" class="font-mono text-[11px] text-black">
                <?php echo e(($latVal !== '' && $lngVal !== '') ? number_format((float)$latVal, 6) . ', ' . number_format((float)$lngVal, 6) : 'Belum ditandai'); ?>

            </span>
        </div>

        <input type="hidden" name="<?php echo e($prefix); ?>latitude" data-role="lat" value="<?php echo e($latVal); ?>">
        <input type="hidden" name="<?php echo e($prefix); ?>longitude" data-role="lng" value="<?php echo e($lngVal); ?>">
    </div>
</div>

<script>
(function () {
    var root = document.getElementById(<?php echo json_encode($uid, 15, 512) ?>);
    if (!root) return;

    var selProv = root.querySelector('[data-role="province"]');
    var selReg  = root.querySelector('[data-role="regency"]');
    var selDist = root.querySelector('[data-role="district"]');
    var selVill = root.querySelector('[data-role="village"]');

    var inpProvName = root.querySelector('[data-role="province-name"]');
    var inpRegName  = root.querySelector('[data-role="regency-name"]');
    var inpDistName = root.querySelector('[data-role="district-name"]');
    var inpVillName = root.querySelector('[data-role="village-name"]');
    var inpPostal   = root.querySelector('[data-role="postal"]');
    var inpLat      = root.querySelector('[data-role="lat"]');
    var inpLng      = root.querySelector('[data-role="lng"]');

    var mapEl      = root.querySelector('[data-role="map"]');
    var statusEl   = root.querySelector('[data-role="map-status"]');
    var badgeEl    = root.querySelector('[data-role="coord-badge"]');
    var locateBtn  = root.querySelector('[data-role="locate-btn"]');

    var initial = {
        provId:   <?php echo json_encode((string) $provId, 15, 512) ?>,
        provName: <?php echo json_encode((string) $provName, 15, 512) ?>,
        regId:    <?php echo json_encode((string) $regId, 15, 512) ?>,
        regName:  <?php echo json_encode((string) $regName, 15, 512) ?>,
        distId:   <?php echo json_encode((string) $distId, 15, 512) ?>,
        distName: <?php echo json_encode((string) $distName, 15, 512) ?>,
        villId:   <?php echo json_encode((string) $villId, 15, 512) ?>,
        villName: <?php echo json_encode((string) $villName, 15, 512) ?>,
        lat:      <?php echo json_encode($latVal !== '' ? (float) $latVal : null, 15, 512) ?>,
        lng:      <?php echo json_encode($lngVal !== '' ? (float) $lngVal : null, 15, 512) ?>
    };

    // Endpoint API Wilayah Indonesia (v2 = 38 provinsi + koordinat + kode pos; fallback ke v1)
    var V2_BASE = 'https://www.emsifa.com/api-wilayah-indonesia/v2';
    var V1_BASE = 'https://www.emsifa.com/api-wilayah-indonesia/api';
    var cache = {};

    function unwrap(json) {
        if (Array.isArray(json)) return json;
        if (json && Array.isArray(json.data)) return json.data;
        return [];
    }

    function fetchWilayah(v2Path, v1Path) {
        if (cache[v2Path]) return Promise.resolve(cache[v2Path]);
        return fetch(V2_BASE + v2Path)
            .then(function (r) { if (!r.ok) throw new Error('v2 failed'); return r.json(); })
            .then(function (j) { var d = unwrap(j); cache[v2Path] = d; return d; })
            .catch(function () {
                return fetch(V1_BASE + v1Path)
                    .then(function (r) { return r.json(); })
                    .then(function (j) { var d = unwrap(j); cache[v2Path] = d; return d; });
            });
    }

    function titleCase(str) {
        return String(str || '').toLowerCase().replace(/(?:^|\s|[-./(])\S/g, function (m) { return m.toUpperCase(); });
    }

    function fillSelect(sel, items, placeholder, selectedId, selectedName) {
        sel.innerHTML = '';
        var opt0 = document.createElement('option');
        opt0.value = '';
        opt0.textContent = placeholder;
        sel.appendChild(opt0);

        items.forEach(function (item) {
            var opt = document.createElement('option');
            var id = String(item.id || item.code || '');
            var label = titleCase(item.name || '');
            opt.value = id;
            opt.textContent = label;
            opt.dataset.name = label;
            if (item.latitude != null) opt.dataset.lat = item.latitude;
            if (item.longitude != null) opt.dataset.lng = item.longitude;
            if (item.lat != null) opt.dataset.lat = item.lat;
            if (item.lng != null) opt.dataset.lng = item.lng;
            if (item.postal_code) opt.dataset.postal = item.postal_code;
            if ((selectedId && id === String(selectedId)) || (!selectedId && selectedName && label.toLowerCase() === selectedName.toLowerCase())) {
                opt.selected = true;
            }
            sel.appendChild(opt);
        });
        sel.disabled = items.length === 0;
    }

    function resetSelect(sel, placeholder) {
        sel.innerHTML = '<option value="">' + placeholder + '</option>';
        sel.disabled = true;
    }

    function emitChange() {
        root.dispatchEvent(new CustomEvent('region:changed', {
            bubbles: true,
            detail: {
                provinceId:   selProv.value,
                provinceName: inpProvName.value,
                regencyId:    selReg.value,
                regencyName:  inpRegName.value,
                districtId:   selDist.value,
                districtName: inpDistName.value,
                villageId:    selVill.value,
                villageName:  inpVillName.value,
                postalCode:   inpPostal.value,
                lat:          inpLat.value,
                lng:          inpLng.value
            }
        }));
    }

    // ---- Inisialisasi Peta Leaflet ----
    var defaultLat = initial.lat !== null ? initial.lat : -6.2088;
    var defaultLng = initial.lng !== null ? initial.lng : 106.8456;
    var defaultZoom = initial.lat !== null ? 16 : 5;

    var map = null;
    var marker = null;

    function updateCoords(lat, lng, statusText) {
        var fLat = Number(lat).toFixed(6);
        var fLng = Number(lng).toFixed(6);
        inpLat.value = fLat;
        inpLng.value = fLng;
        badgeEl.textContent = fLat + ', ' + fLng;
        if (statusText) statusEl.textContent = statusText;
        emitChange();
    }

    function placeMarker(lat, lng, zoom, statusText) {
        if (!map) return;
        var pos = [Number(lat), Number(lng)];
        if (!marker) {
            marker = L.marker(pos, { draggable: true }).addTo(map);
            marker.on('dragend', function (e) {
                var p = e.target.getLatLng();
                updateCoords(p.lat, p.lng, 'Pin digeser secara manual.');
            });
        } else {
            marker.setLatLng(pos);
        }
        if (zoom) {
            map.setView(pos, zoom);
        } else {
            map.panTo(pos);
        }
        updateCoords(pos[0], pos[1], statusText);
    }

    function focusOptionOnMap(opt, zoom, label) {
        if (!opt || !map) return;
        if (opt.dataset.lat && opt.dataset.lng) {
            placeMarker(opt.dataset.lat, opt.dataset.lng, zoom, 'Posisi dipusatkan ke ' + label + '. Geser pin bila perlu.');
            return;
        }
        // Fallback geocoding Nominatim bila koordinat belum tersedia di dataset
        var parts = [inpVillName.value, inpDistName.value, inpRegName.value, inpProvName.value, 'Indonesia'].filter(Boolean);
        if (parts.length < 2) return;
        statusEl.textContent = 'Mencari titik ' + label + ' di peta...';
        fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(parts.join(', ')))
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res[0]) {
                    placeMarker(res[0].lat, res[0].lon, zoom, 'Posisi dipusatkan ke ' + label + '. Geser pin bila perlu.');
                } else {
                    statusEl.textContent = 'Geser atau klik peta untuk menandai titik ' + label + '.';
                }
            })
            .catch(function () {
                statusEl.textContent = 'Klik peta untuk menandai titik lokasi.';
            });
    }

    if (typeof L !== 'undefined' && mapEl) {
        map = L.map(mapEl, { scrollWheelZoom: true }).setView([defaultLat, defaultLng], defaultZoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        if (initial.lat !== null && initial.lng !== null) {
            placeMarker(initial.lat, initial.lng, 16, 'Titik lokasi tersimpan.');
        }

        map.on('click', function (e) {
            placeMarker(e.latlng.lat, e.latlng.lng, Math.max(map.getZoom(), 16), 'Titik lokasi dipilih dari peta.');
        });

        // Pastikan ukuran peta ter-render sempurna saat container baru muncul (mis. radio checkout)
        if ('ResizeObserver' in window) {
            new ResizeObserver(function () { map.invalidateSize(); }).observe(mapEl);
        }
    }

    if (locateBtn) {
        locateBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                statusEl.textContent = 'Browser tidak mendukung deteksi lokasi GPS.';
                return;
            }
            statusEl.textContent = 'Mendeteksi lokasi perangkat...';
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    placeMarker(pos.coords.latitude, pos.coords.longitude, 17, 'Titik ditemukan dari GPS perangkat. Geser pin bila perlu.');
                },
                function () {
                    statusEl.textContent = 'Izin lokasi ditolak atau GPS tidak aktif. Silakan klik langsung pada peta.';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    // ---- Cascade Wilayah ----
    function loadVillages(distId, initVillId, initVillName, isBoot) {
        resetSelect(selVill, 'Memuat desa/kelurahan...');
        if (!distId) { resetSelect(selVill, 'Pilih kecamatan dulu...'); return; }
        fetchWilayah('/villages/' + distId + '.json', '/villages/' + distId + '.json')
            .then(function (items) {
                fillSelect(selVill, items, 'Pilih desa / kelurahan...', initVillId, initVillName);
                if (selVill.value) {
                    var opt = selVill.options[selVill.selectedIndex];
                    inpVillName.value = opt ? (opt.dataset.name || opt.textContent) : '';
                    if (opt && opt.dataset.postal && !inpPostal.value) {
                        inpPostal.value = opt.dataset.postal;
                    }
                    if (!isBoot) {
                        focusOptionOnMap(opt, 15, inpVillName.value);
                    }
                    emitChange();
                }
            })
            .catch(function () { resetSelect(selVill, 'Gagal memuat desa'); });
    }

    function loadDistricts(regId, initDistId, initDistName, isBoot) {
        resetSelect(selDist, 'Memuat kecamatan...');
        resetSelect(selVill, 'Pilih kecamatan dulu...');
        if (!regId) { resetSelect(selDist, 'Pilih kab/kota dulu...'); return; }
        fetchWilayah('/districts/' + regId + '.json', '/districts/' + regId + '.json')
            .then(function (items) {
                fillSelect(selDist, items, 'Pilih kecamatan...', initDistId, initDistName);
                if (selDist.value) {
                    var opt = selDist.options[selDist.selectedIndex];
                    inpDistName.value = opt ? (opt.dataset.name || opt.textContent) : '';
                    if (!isBoot) {
                        focusOptionOnMap(opt, 13, inpDistName.value);
                    }
                    emitChange();
                    loadVillages(selDist.value, isBoot ? initial.villId : '', isBoot ? initial.villName : '', isBoot);
                }
            })
            .catch(function () { resetSelect(selDist, 'Gagal memuat kecamatan'); });
    }

    function loadRegencies(provId, initRegId, initRegName, isBoot) {
        resetSelect(selReg, 'Memuat kabupaten/kota...');
        resetSelect(selDist, 'Pilih kab/kota dulu...');
        resetSelect(selVill, 'Pilih kecamatan dulu...');
        if (!provId) { resetSelect(selReg, 'Pilih provinsi dulu...'); return; }
        fetchWilayah('/regencies/' + provId + '.json', '/regencies/' + provId + '.json')
            .then(function (items) {
                fillSelect(selReg, items, 'Pilih kabupaten / kota...', initRegId, initRegName);
                if (selReg.value) {
                    var opt = selReg.options[selReg.selectedIndex];
                    inpRegName.value = opt ? (opt.dataset.name || opt.textContent) : '';
                    if (!isBoot) {
                        focusOptionOnMap(opt, 11, inpRegName.value);
                    }
                    emitChange();
                    loadDistricts(selReg.value, isBoot ? initial.distId : '', isBoot ? initial.distName : '', isBoot);
                }
            })
            .catch(function () { resetSelect(selReg, 'Gagal memuat kab/kota'); });
    }

    selProv.addEventListener('change', function () {
        var opt = selProv.options[selProv.selectedIndex];
        inpProvName.value = selProv.value && opt ? (opt.dataset.name || opt.textContent) : '';
        inpRegName.value = '';
        inpDistName.value = '';
        inpVillName.value = '';
        if (selProv.value) {
            focusOptionOnMap(opt, 8, inpProvName.value);
        }
        emitChange();
        loadRegencies(selProv.value, '', '', false);
    });

    selReg.addEventListener('change', function () {
        var opt = selReg.options[selReg.selectedIndex];
        inpRegName.value = selReg.value && opt ? (opt.dataset.name || opt.textContent) : '';
        inpDistName.value = '';
        inpVillName.value = '';
        if (selReg.value) {
            focusOptionOnMap(opt, 11, inpRegName.value);
        }
        emitChange();
        loadDistricts(selReg.value, '', '', false);
    });

    selDist.addEventListener('change', function () {
        var opt = selDist.options[selDist.selectedIndex];
        inpDistName.value = selDist.value && opt ? (opt.dataset.name || opt.textContent) : '';
        inpVillName.value = '';
        if (selDist.value) {
            focusOptionOnMap(opt, 13, inpDistName.value);
        }
        emitChange();
        loadVillages(selDist.value, '', '', false);
    });

    selVill.addEventListener('change', function () {
        var opt = selVill.options[selVill.selectedIndex];
        inpVillName.value = selVill.value && opt ? (opt.dataset.name || opt.textContent) : '';
        if (opt && opt.dataset.postal) {
            inpPostal.value = opt.dataset.postal;
        }
        if (selVill.value) {
            focusOptionOnMap(opt, 15, inpVillName.value);
        }
        emitChange();
    });

    // Muat daftar provinsi awal
    fetchWilayah('/provinces.json', '/provinces.json')
        .then(function (items) {
            fillSelect(selProv, items, 'Pilih provinsi...', initial.provId, initial.provName);
            if (selProv.value) {
                var opt = selProv.options[selProv.selectedIndex];
                inpProvName.value = opt ? (opt.dataset.name || opt.textContent) : '';
                emitChange();
                loadRegencies(selProv.value, initial.regId, initial.regName, true);
            }
        })
        .catch(function () {
            resetSelect(selProv, 'Gagal memuat provinsi (cek koneksi internet)');
        });
})();
</script>
<?php /**PATH C:\xampp\htdocs\poser\resources\views/partials/region-map-picker.blade.php ENDPATH**/ ?>