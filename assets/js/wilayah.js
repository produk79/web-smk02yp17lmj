(function () {
    'use strict';
    window.initWilayah = function (data, cfg) {
        cfg = cfg || {};
        var province = document.getElementById(cfg.province || 'provinsi');
        var city = document.getElementById(cfg.city || 'kota_kab');
        var district = document.getElementById(cfg.district || 'kecamatan');
        var village = document.getElementById(cfg.village || 'kelurahan');
        if (!province || !city || !district) return;
        var cityList = document.getElementById(city.id + 'Options') || document.createElement('datalist'); cityList.id = city.id + 'Options'; document.body.appendChild(cityList); city.setAttribute('list', cityList.id);
        var districtList = document.getElementById(district.id + 'Options') || document.createElement('datalist'); districtList.id = district.id + 'Options'; document.body.appendChild(districtList); district.setAttribute('list', districtList.id);
        var villageList = village && (document.getElementById(village.id + 'Options') || document.createElement('datalist')); if (villageList) { villageList.id = village.id + 'Options'; document.body.appendChild(villageList); village.setAttribute('list', villageList.id); }
        function options(list, values, placeholder) { if (!list) return; list.innerHTML = ''; (values || []).forEach(function (v) { var o = document.createElement('option'); o.value = v; list.appendChild(o); }); }
        function cities() { var item = data[province.value] || {}; options(cityList, Object.keys(item)); }
        function districts() { var item = data[province.value] || {}; var sub = item[city.value] || []; options(districtList, Array.isArray(sub) ? sub : Object.keys(sub)); }
        function villages() { var item = data[province.value] || {}; var sub = item[city.value] || {}; options(villageList, Array.isArray(sub) ? [] : (sub[district.value] || [])); }
        function refresh() { cities(); districts(); villages(); city.disabled = !province.value; district.disabled = !city.value; if (village) village.disabled = !district.value; }
        province.addEventListener('input', function () { city.value = ''; district.value = ''; if (village) village.value = ''; refresh(); });
        city.addEventListener('input', function () { district.value = ''; if (village) village.value = ''; refresh(); });
        district.addEventListener('input', function () { if (village) village.value = ''; refresh(); });
        refresh();

        // Lengkapi pilihan dari API wilayah Indonesia. Data lokal di atas tetap
        // menjadi fallback apabila perangkat sedang offline atau API tidak tersedia.
        var api = 'https://www.emsifa.com/api-wilayah-indonesia/api/';
        var provincesRemote = [], citiesRemote = [], districtsRemote = [];
        var timerProvince, timerCity, timerDistrict;
        function same(a, b) { return String(a || '').trim().toLowerCase() === String(b || '').trim().toLowerCase(); }
        function get(path) { return fetch(api + path, { headers: { Accept: 'application/json' } }).then(function (r) { if (!r.ok) throw new Error('wilayah'); return r.json(); }); }
        function remoteCities() {
            var selected = provincesRemote.find(function (x) { return same(x.name, province.value); });
            if (!selected) return;
            get('regencies/' + selected.id + '.json').then(function (rows) { citiesRemote = rows; options(cityList, rows.map(function (x) { return x.name; })); }).catch(function () {});
        }
        function remoteDistricts() {
            var selected = citiesRemote.find(function (x) { return same(x.name, city.value); });
            if (!selected) return;
            get('districts/' + selected.id + '.json').then(function (rows) { districtsRemote = rows; options(districtList, rows.map(function (x) { return x.name; })); }).catch(function () {});
        }
        function remoteVillages() {
            var selected = districtsRemote.find(function (x) { return same(x.name, district.value); });
            if (!selected || !villageList) return;
            get('villages/' + selected.id + '.json').then(function (rows) { options(villageList, rows.map(function (x) { return x.name; })); }).catch(function () {});
        }
        get('provinces.json').then(function (rows) { provincesRemote = rows; remoteCities(); }).catch(function () {});
        province.addEventListener('input', function () { clearTimeout(timerProvince); timerProvince = setTimeout(remoteCities, 250); });
        city.addEventListener('input', function () { clearTimeout(timerCity); timerCity = setTimeout(remoteDistricts, 250); });
        district.addEventListener('input', function () { clearTimeout(timerDistrict); timerDistrict = setTimeout(remoteVillages, 250); });
    };
}());
