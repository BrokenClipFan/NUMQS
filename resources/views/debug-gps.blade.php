<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPS Debugger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-900 text-white p-6 font-mono">
    <div class="flex items-center mb-5">
        <a href="{{ route('driver.map') }}" class="bg-gray-800 hover:bg-gray-700 text-gray-300 p-2 rounded-lg border border-gray-700 transition-colors mr-3 inline-flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-xl md:text-2xl font-bold text-blue-400 m-0">Capacitor GPS Debugger</h1>
    </div>
    
    <div class="space-y-4">
        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <h2 class="text-gray-400 text-sm font-semibold mb-1">Capacitor Status</h2>
            <div id="capStatus" class="text-yellow-400">Checking...</div>
        </div>

        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <h2 class="text-gray-400 text-sm font-semibold mb-1">Permissions</h2>
            <div id="permStatus" class="text-yellow-400">Checking...</div>
        </div>

        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <h2 class="text-gray-400 text-sm font-semibold mb-1">Live Coordinates</h2>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <span class="text-gray-500 text-xs">LATITUDE</span>
                    <div id="lat" class="text-lg font-bold text-green-400">---</div>
                </div>
                <div>
                    <span class="text-gray-500 text-xs">LONGITUDE</span>
                    <div id="lng" class="text-lg font-bold text-green-400">---</div>
                </div>
                <div>
                    <span class="text-gray-500 text-xs">ACCURACY</span>
                    <div id="acc" class="text-lg font-bold text-green-400">---</div>
                </div>
                <div>
                    <span class="text-gray-500 text-xs">COMPASS</span>
                    <div id="heading" class="text-lg font-bold text-green-400">---</div>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <h2 class="text-gray-400 text-sm font-semibold mb-1">Wi-Fi Connection</h2>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <span class="text-gray-500 text-xs">SSID</span>
                    <div id="wifiSsid" class="text-lg font-bold text-green-400">---</div>
                </div>
                <div>
                    <span class="text-gray-500 text-xs">BSSID (Terminal Drop)</span>
                    <div id="wifiBssid" class="text-lg font-bold text-green-400">---</div>
                </div>
            </div>
            <button id="btnWifi" class="mt-3 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                Get Wi-Fi Info
            </button>
        </div>

        
        <!-- FAKE GPS CONTROLLER -->
        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700 mb-4">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-gray-400 text-sm font-semibold mb-2">Fake GPS Override (Dev)</h2>
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" id="fakeGpsToggle" class="form-checkbox h-5 w-5 text-indigo-600 rounded bg-gray-900 border-gray-700">
                </label>
            </div>
            
            <div id="fakeGpsContainer" style="display: none;" class="mt-2">
                <div class="flex space-x-2 mb-2">
                    <div class="flex-1">
                        <label class="block text-xs text-gray-400 mb-1">Latitude</label>
                        <input type="number" step="0.0001" id="fakeGpsLat" class="w-full bg-gray-900 text-white border border-gray-700 rounded px-2 py-2 text-sm" placeholder="10.2134">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs text-gray-400 mb-1">Longitude</label>
                        <input type="number" step="0.0001" id="fakeGpsLng" class="w-full bg-gray-900 text-white border border-gray-700 rounded px-2 py-2 text-sm" placeholder="123.7543">
                    </div>
                </div>
                
                <label class="block text-xs text-gray-400 mb-1 mt-3 text-center">D-Pad Controller (Moves 11 meters)</label>
                <div class="grid grid-cols-3 gap-1 mb-3 max-w-[150px] mx-auto">
                    <div></div>
                    <button id="btnGpsUp" class="bg-gray-700 hover:bg-gray-600 text-white py-2 rounded shadow"><i class="bi bi-caret-up-fill"></i></button>
                    <div></div>
                    <button id="btnGpsLeft" class="bg-gray-700 hover:bg-gray-600 text-white py-2 rounded shadow"><i class="bi bi-caret-left-fill"></i></button>
                    <button id="btnGpsDown" class="bg-gray-700 hover:bg-gray-600 text-white py-2 rounded shadow"><i class="bi bi-caret-down-fill"></i></button>
                    <button id="btnGpsRight" class="bg-gray-700 hover:bg-gray-600 text-white py-2 rounded shadow"><i class="bi bi-caret-right-fill"></i></button>
                </div>

                <button id="btnSaveFakeGps" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                    Apply & Save
                </button>
            </div>
        </div>

        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <h2 class="text-gray-400 text-sm font-semibold mb-2">Fake Wi-Fi Settings (Dev)</h2>
            <label class="flex items-center space-x-3 mb-3 cursor-pointer">
                <input type="checkbox" id="fakeBssidToggle" class="form-checkbox h-5 w-5 text-indigo-600 rounded bg-gray-900 border-gray-700">
                <span class="text-white font-medium text-sm">Force Fake Terminal BSSID</span>
            </label>
            <div id="fakeBssidContainer" style="display: none;">
                @if(isset($terminals) && $terminals->count() > 0)
                    <div class="mb-3">
                        <span class="text-gray-400 text-xs uppercase font-bold mb-2 d-block">Quick Select Terminal</span>
                        <div class="flex flex-col space-y-2 mt-1">
                            @foreach($terminals as $terminal)
                                <button type="button" class="preset-bssid-btn bg-gray-700 hover:bg-gray-600 text-white text-xs font-bold py-2 px-3 rounded flex justify-between items-center transition-colors border border-gray-600" data-bssid="{{ $terminal->bssid }}">
                                    <span>{{ $terminal->name }}</span>
                                    <span class="text-green-400 font-mono text-[10px]">{{ $terminal->bssid }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
                <input type="text" id="fakeBssidInput" class="w-full bg-gray-900 text-green-400 border border-gray-700 rounded-lg px-3 py-2 mb-2 focus:outline-none focus:border-indigo-500" placeholder="Manual BSSID (e.g. 00:11:22:33:44:55)">
                <div class="flex gap-2">
                    <button id="btnSaveFakeWifi" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                        Save BSSID
                    </button>
                    <button id="btnRandomBssid" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                        Random BSSID
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700 mb-4">
            <h2 class="text-gray-400 text-sm font-semibold mb-2">Demo Mode Simulation (Auto-Drive)</h2>
            <p class="text-xs text-gray-500 mb-3">Continuously moves the GPS to simulate a driving vehicle.</p>
            
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-gray-400">Speed (skip points):</span>
                <div class="flex items-center space-x-2">
                    <button id="btnSpeedDown" class="bg-gray-700 hover:bg-gray-600 text-white w-7 h-7 rounded text-xs flex items-center justify-center">-</button>
                    <input type="number" id="demoSpeedInput" value="4" class="w-10 bg-gray-900 text-white text-center border border-gray-700 rounded py-1 text-xs" readonly>
                    <button id="btnSpeedUp" class="bg-gray-700 hover:bg-gray-600 text-white w-7 h-7 rounded text-xs flex items-center justify-center">+</button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 mb-2">
                <button id="btnDemoUling" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-lg text-sm transition-colors">
                    Drive towards Uling
                </button>
                <button id="btnDemoNaga" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-sm transition-colors">
                    Drive towards Naga
                </button>
            </div>
            <button id="btnStopDemo" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg text-sm transition-colors" style="display: none;">
                Stop Simulation
            </button>

            <!-- Manual Signal Jammer -->
            <div class="mt-4 p-3 border border-gray-700 rounded-lg bg-gray-800">
                <h3 class="text-xs font-bold text-gray-400 uppercase mb-2">Signal Jammer</h3>
                <div class="flex gap-2">
                    <select id="jammerSelect" class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg p-2 w-1/2">
                        <option value="myself">Myself</option>
                        <option value="2">Bot #2</option>
                        <option value="3">Bot #3</option>
                        <option value="4">Bot #4</option>
                        <option value="5">Bot #5</option>
                        <option value="6">Bot #6</option>
                        <option value="7">Bot #7</option>
                    </select>
                    <button id="btnToggleCellular" class="w-1/2 bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg text-sm transition-colors">
                        <span id="cellularText">Cellular: ON</span>
                    </button>
                </div>
            </div>
            
            <button id="btnSpawnTraffic" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 rounded-lg text-sm transition-colors mt-2 mb-2">
                Simulate Traffic (Bots)
            </button>

            <div class="mt-4 p-3 border border-gray-700 rounded-lg bg-gray-800">
                <h3 class="text-xs font-bold text-gray-400 uppercase mb-2">Bot Cheat Tester</h3>
                <div class="flex gap-2">
                    <select id="botSelect" class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg p-2 w-1/3">
                        <option value="2">Bot #2</option>
                        <option value="3">Bot #3</option>
                        <option value="4">Bot #4</option>
                        <option value="5">Bot #5</option>
                        <option value="6">Bot #6</option>
                        <option value="7">Bot #7</option>
                    </select>
                    <button id="btnBotCheat" class="w-2/3 bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 rounded-lg text-sm transition-colors">
                        Simulate Cheat
                    </button>
                </div>
                <p class="text-[10px] text-gray-500 mt-1 leading-tight">Simulates the bot going offline and coming back online with a different route to test the cheat patch.</p>
            </div>
        </div>

        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <h2 class="text-gray-400 text-sm font-semibold mb-1">System Logs</h2>
            <div id="logs" class="text-xs text-gray-300 h-48 overflow-y-auto font-mono space-y-1"></div>
        </div>

        <button id="btnStart" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors">
            Force Request Location
        </button>
    </div>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="module">
        document.addEventListener('DOMContentLoaded', () => {
            const logsEl = document.getElementById('logs');
            const log = (msg, color = 'text-gray-300') => {
                const d = new Date();
                const time = d.getHours() + ':' + d.getMinutes() + ':' + d.getSeconds();
                logsEl.innerHTML += '<div class="' + color + '">[' + time + '] ' + msg + '</div>';
                logsEl.scrollTop = logsEl.scrollHeight;
            };

            log('DOM Loaded. Waiting for Capacitor...');
            setTimeout(() => { log(window.APP_JS_LOADED ? 'app.js loaded successfully!' : 'ERROR: app.js failed to load!', window.APP_JS_LOADED ? 'text-green-400' : 'text-red-400'); }, 500);

            const capStatus = document.getElementById('capStatus');
            const permStatus = document.getElementById('permStatus');

            setTimeout(async () => {
                if (window.Capacitor && window.CapacitorGeolocation) {
                    capStatus.textContent = 'Native Capacitor + Plugin Found! ?';
                    capStatus.className = 'text-green-400';
                    log('Capacitor object verified.', 'text-green-400');
                } else if (window.Capacitor) {
                    capStatus.textContent = 'Capacitor Found (NO GEOLOCATION PLUGIN) ?';
                    capStatus.className = 'text-red-400';
                    log('CRITICAL: Capacitor is present but Geolocation plugin is missing.', 'text-red-400');
                } else {
                    capStatus.textContent = 'Running in Standard Browser / No Capacitor ??';
                    capStatus.className = 'text-yellow-400';
                    log('window.Capacitor is null. Falling back to navigator.geolocation.', 'text-yellow-400');
                }

                                if (window.CapacitorCompass) {
                    log('Native Compass Plugin Found! Starting...', 'text-green-400');
                    window.CapacitorCompass.start();
                    window.CapacitorCompass.addListener('heading', (event) => {
                        let heading = event.heading; // 0-360 true/magnetic heading
                        if (heading !== null && heading !== undefined) {
                            document.getElementById('heading').textContent = heading.toFixed(1) + '';
                        }
                    });
                } else {
                    log('Falling back to web deviceorientation...', 'text-yellow-400');
                    window.addEventListener('deviceorientationabsolute', (e) => {
                        if (e.alpha !== null) {
                            let heading = e.webkitCompassHeading || (360 - e.alpha);
                            document.getElementById('heading').textContent = heading.toFixed(1) + '';
                        }
                    }, true);
                }
            }, 1000);

            document.getElementById('btnStart').addEventListener('click', async () => {
                log('Start button clicked.');
                
                if (window.Capacitor && window.CapacitorGeolocation) {
                    try {
                        log('Requesting native permissions...');
                        const perm = await window.CapacitorGeolocation.requestPermissions();
                        permStatus.textContent = perm.location.toUpperCase();
                        
                        if (perm.location === 'granted') {
                            permStatus.className = 'text-green-400';
                            log('Permission GRANTED. Fetching position...', 'text-green-400');
                            
                            window.CapacitorGeolocation.watchPosition({ enableHighAccuracy: true }, (pos, err) => {
                                if (err) {
                                    log('Watch Error: ' + err.message, 'text-red-400');
                                    return;
                                }
                                document.getElementById('lat').textContent = pos.coords.latitude.toFixed(6);
                                document.getElementById('lng').textContent = pos.coords.longitude.toFixed(6);
                                document.getElementById('acc').textContent = pos.coords.accuracy.toFixed(1) + 'm';
                                log('Native GPS updated!', 'text-green-400');
                            });
                        } else {
                            permStatus.className = 'text-red-400';
                            log('Permission DENIED by user.', 'text-red-400');
                        }
                    } catch (e) {
                        log('Native Error: ' + e.message, 'text-red-400');
                    }
                } else {
                    log('Using standard HTML5 navigator.geolocation...');
                    navigator.geolocation.watchPosition((pos) => {
                        document.getElementById('lat').textContent = pos.coords.latitude.toFixed(6);
                        document.getElementById('lng').textContent = pos.coords.longitude.toFixed(6);
                        document.getElementById('acc').textContent = pos.coords.accuracy.toFixed(1) + 'm';
                        log('HTML5 GPS updated!', 'text-blue-400');
                    }, (err) => {
                        log('HTML5 Error: ' + err.message, 'text-red-400');
                    }, { enableHighAccuracy: true });
                }
            });


            // --- FAKE GPS LOGIC ---
            const gpsToggle = document.getElementById('fakeGpsToggle');
            const gpsContainer = document.getElementById('fakeGpsContainer');
            const gpsLat = document.getElementById('fakeGpsLat');
            const gpsLng = document.getElementById('fakeGpsLng');
            const btnSaveGps = document.getElementById('btnSaveFakeGps');

            gpsToggle.checked = localStorage.getItem('fakeGpsEnabled') === 'true';
            gpsLat.value = localStorage.getItem('fakeGpsLat') || '10.2134';
            gpsLng.value = localStorage.getItem('fakeGpsLng') || '123.7543';
            if(gpsContainer) gpsContainer.style.display = gpsToggle.checked ? 'block' : 'none';

            if(gpsToggle) gpsToggle.addEventListener('change', (e) => {
                gpsContainer.style.display = e.target.checked ? 'block' : 'none';
                localStorage.setItem('fakeGpsEnabled', e.target.checked);
                log(e.target.checked ? 'Fake GPS Enabled' : 'Fake GPS Disabled', 'text-yellow-400');
            });

            if(btnSaveGps) btnSaveGps.addEventListener('click', () => {
                localStorage.setItem('fakeGpsLat', gpsLat.value);
                localStorage.setItem('fakeGpsLng', gpsLng.value);
                log('Fake GPS saved: ' + gpsLat.value + ', ' + gpsLng.value, 'text-green-400');
            });

            const moveGps = (latOffset, lngOffset) => {
                let lat = parseFloat(gpsLat.value) || 10.2134;
                let lng = parseFloat(gpsLng.value) || 123.7543;
                lat += latOffset;
                lng += lngOffset;
                gpsLat.value = lat.toFixed(5);
                gpsLng.value = lng.toFixed(5);
                localStorage.setItem('fakeGpsLat', gpsLat.value);
                localStorage.setItem('fakeGpsLng', gpsLng.value);
                log('Moved to: ' + gpsLat.value + ', ' + gpsLng.value, 'text-blue-400');
            };

            const STEP = 0.0001; // Approx 11 meters
            document.getElementById('btnGpsUp').addEventListener('click', () => moveGps(STEP, 0));
            document.getElementById('btnGpsDown').addEventListener('click', () => moveGps(-STEP, 0));
            document.getElementById('btnGpsLeft').addEventListener('click', () => moveGps(0, -STEP));
            document.getElementById('btnGpsRight').addEventListener('click', () => moveGps(0, STEP));

            const toggle = document.getElementById('fakeBssidToggle');
            const container = document.getElementById('fakeBssidContainer');
            const input = document.getElementById('fakeBssidInput');
            const btnSave = document.getElementById('btnSaveFakeWifi');

            toggle.checked = localStorage.getItem('fakeBssidEnabled') === 'true';
            input.value = localStorage.getItem('fakeBssidValue') || '';
            if(container) container.style.display = toggle.checked ? 'block' : 'none';

            if(toggle) toggle.addEventListener('change', (e) => {
                container.style.display = e.target.checked ? 'block' : 'none';
                localStorage.setItem('fakeBssidEnabled', e.target.checked);
                if (e.target.checked) {
                    localStorage.setItem('manualBssidOverride', 'true');
                } else {
                    localStorage.removeItem('manualBssidOverride');
                }
                log(e.target.checked ? 'Fake BSSID Enabled' : 'Fake BSSID Disabled', 'text-yellow-400');
            });

            async function pingFakeBssid(bssid) {
                try {
                    const res = await fetch('/driver/location/update', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            wifi_bssid: bssid,
                            wifi_ssid: 'Fake Terminal WiFi'
                        })
                    });
                    const data = await res.json();
                    if (data.violation) {
                        const msg = 'VIOLATION TRIGGERED: ' + data.violation.name;
                        log(msg, 'text-red-400 font-bold');
                        alert(msg + '\nCheck the home screen or database for details!');
                    } else {
                        log('Fake BSSID successfully pinged to server!', 'text-green-400');
                    }
                } catch (e) {
                    log('Error pinging server: ' + e.message, 'text-red-400');
                }
            }

            if(btnSave) btnSave.addEventListener('click', () => {
                const bssid = input.value.trim();
                localStorage.setItem('fakeBssidValue', bssid);
                log('Fake BSSID saved: ' + bssid, 'text-green-400');
                pingFakeBssid(bssid);
            });

            document.getElementById('btnRandomBssid').addEventListener('click', () => {
                const randomHex = () => Math.floor(Math.random() * 256).toString(16).padStart(2, '0');
                const randomBssid = Array.from({length: 6}, randomHex).join(':');
                input.value = randomBssid;
                localStorage.setItem('fakeBssidValue', randomBssid);
                log('Random unknown BSSID generated: ' + randomBssid, 'text-purple-400');
                pingFakeBssid(randomBssid);
            });

            document.querySelectorAll('.preset-bssid-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const btnEl = e.currentTarget;
                    const bssid = btnEl.getAttribute('data-bssid');
                    input.value = bssid;
                    localStorage.setItem('fakeBssidValue', bssid);
                    
                    // Automatically turn on the toggle so it stays enabled!
                    toggle.checked = true;
                    localStorage.setItem('fakeBssidEnabled', 'true');
                    localStorage.setItem('manualBssidOverride', 'true');
                    container.style.display = 'block';
                    
                    log('Preset terminal selected: ' + bssid, 'text-green-400');
                    pingFakeBssid(bssid);
                });
            });

            document.getElementById('btnWifi').addEventListener('click', async () => {
                log('Wi-Fi button clicked.');
                
                const fakeBssidEnabled = localStorage.getItem('fakeBssidEnabled') === 'true';
                const fakeBssidValue = localStorage.getItem('fakeBssidValue');

                if (fakeBssidEnabled && fakeBssidValue) {
                    log('Using FAKE BSSID Override...', 'text-yellow-400');
                    document.getElementById('wifiSsid').textContent = 'Fake Terminal WiFi';
                    document.getElementById('wifiBssid').textContent = fakeBssidValue;
                    log('SSID: Fake Terminal WiFi');
                    log('BSSID: ' + fakeBssidValue);
                    return;
                }

                if (window.CapacitorWifiNetwork) {
                    try {
                        const info = await window.CapacitorWifiNetwork.getWifiInfo();
                        log('Wi-Fi Check Success!', 'text-green-400');
                        document.getElementById('wifiSsid').textContent = info.ssid || 'N/A';
                        document.getElementById('wifiBssid').textContent = info.bssid || info.ip || 'N/A';
                        log('SSID: ' + info.ssid);
                        log('BSSID: ' + info.bssid);
                    } catch (e) {
                        log('Wi-Fi Error: ' + e.message, 'text-red-400');
                    }
                } else {
                    log('CapacitorWifiNetwork plugin not found!', 'text-red-400');
                }
            });
            // --- DEMO MODE LOGIC ---
            let rawPoints = {!! isset($routePath) ? $routePath->path : '[]' !!};
            const routeLatLngs = (typeof rawPoints === 'string' ? JSON.parse(rawPoints) : rawPoints).map(c => [c.lat, c.lng]);
            
            let demoInterval = null;
            let currentDemoIndex = 0;
            let currentDemoDirection = 1;
            
            const btnDemoUling = document.getElementById('btnDemoUling');
            const btnDemoNaga = document.getElementById('btnDemoNaga');
            const btnStopDemo = document.getElementById('btnStopDemo');
            const btnSpeedUp = document.getElementById('btnSpeedUp');
            const btnSpeedDown = document.getElementById('btnSpeedDown');
            const demoSpeedInput = document.getElementById('demoSpeedInput');

            if(btnSpeedUp) {
                btnSpeedUp.addEventListener('click', () => {
                    let speed = parseInt(demoSpeedInput.value) || 4;
                    speed++;
                    demoSpeedInput.value = speed;
                });
            }
            if(btnSpeedDown) {
                btnSpeedDown.addEventListener('click', () => {
                    let speed = parseInt(demoSpeedInput.value) || 4;
                    if (speed > 1) {
                        speed--;
                        demoSpeedInput.value = speed;
                    }
                });
            }

            const startDemo = (destination) => {
                if (demoInterval) clearInterval(demoInterval);
                
                if (routeLatLngs.length === 0) {
                    log('No route path available in DB.', 'text-red-400');
                    return;
                }
                
                if (gpsToggle && !gpsToggle.checked) {
                    gpsToggle.click();
                }
                
                btnDemoUling.style.display = 'none';
                btnDemoNaga.style.display = 'none';
                btnStopDemo.style.display = 'block';
                
                log(`Demo Mode Started: Driving towards ${destination}`, 'text-green-400');
                
                if (destination === 'Uling') {
                    currentDemoDirection = 1;
                } else {
                    currentDemoDirection = -1;
                }
                
                // Find closest point to current fake GPS coordinates to resume from there
                const fakeGpsLat = document.getElementById('fakeGpsLat');
                const fakeGpsLng = document.getElementById('fakeGpsLng');
                
                let startIndex = (destination === 'Uling') ? 0 : routeLatLngs.length - 1;
                
                if (fakeGpsLat && fakeGpsLng && fakeGpsLat.value && fakeGpsLng.value) {
                    let currentLat = parseFloat(fakeGpsLat.value);
                    let currentLng = parseFloat(fakeGpsLng.value);
                    if (!isNaN(currentLat) && !isNaN(currentLng)) {
                        let minDistance = Infinity;
                        for (let i = 0; i < routeLatLngs.length; i++) {
                            let dLat = routeLatLngs[i][0] - currentLat;
                            let dLng = routeLatLngs[i][1] - currentLng;
                            let dist = dLat * dLat + dLng * dLng;
                            if (dist < minDistance) {
                                minDistance = dist;
                                startIndex = i;
                            }
                        }
                    }
                }
                
                currentDemoIndex = startIndex;
                
                demoInterval = setInterval(() => {
                    if (currentDemoIndex >= 0 && currentDemoIndex < routeLatLngs.length) {
                        const coords = routeLatLngs[currentDemoIndex];
                        const fakeGpsLat = document.getElementById('fakeGpsLat');
                        const fakeGpsLng = document.getElementById('fakeGpsLng');
                        if (fakeGpsLat && fakeGpsLng) {
                            fakeGpsLat.value = coords[0];
                            fakeGpsLng.value = coords[1];
                            localStorage.setItem('fakeGpsLat', coords[0]);
                            localStorage.setItem('fakeGpsLng', coords[1]);
                            log(`Demo moved to path index ${currentDemoIndex}`, 'text-blue-400');
                        }
                        
                        if (currentDemoIndex === 0 && currentDemoDirection < 0) {
                            currentDemoIndex = -1; // Force stop next tick
                        } else if (currentDemoIndex === routeLatLngs.length - 1 && currentDemoDirection > 0) {
                            currentDemoIndex = routeLatLngs.length; // Force stop next tick
                        } else {
                            let speed = parseInt(demoSpeedInput.value) || 4;
                            currentDemoIndex += (speed * currentDemoDirection);
                            
                            // Clamp to bounds so we don't overshoot without visiting the terminal
                            if (currentDemoIndex < 0) currentDemoIndex = 0;
                            if (currentDemoIndex >= routeLatLngs.length) currentDemoIndex = routeLatLngs.length - 1;
                        }
                    } else {
                        clearInterval(demoInterval);
                        log(`Arrived at ${destination}`, 'text-green-400');
                        btnStopDemo.click();
                    }
                }, 1000); 
            };

            if(btnDemoUling) btnDemoUling.addEventListener('click', () => {
                startDemo('Uling');
            });
            if(btnDemoNaga) btnDemoNaga.addEventListener('click', () => {
                startDemo('Naga');
            });
            if(btnStopDemo) btnStopDemo.addEventListener('click', () => {
                if (demoInterval) clearInterval(demoInterval);
                btnDemoUling.style.display = 'block';
                btnDemoNaga.style.display = 'block';
                btnStopDemo.style.display = 'none';
                log('Demo Mode Stopped', 'text-red-400');
            });
            
            // --- CELLULAR TOGGLE / JAMMER ---
            const btnToggleCellular = document.getElementById('btnToggleCellular');
            const cellularText = document.getElementById('cellularText');
            const jammerSelect = document.getElementById('jammerSelect');
            
            function updateJammerUI() {
                const target = jammerSelect.value;
                let currentlyOff = false;
                
                if (target === 'myself') {
                    currentlyOff = localStorage.getItem('cellularDisabled') === 'true';
                } else {
                    const jammedBots = JSON.parse(localStorage.getItem('jammedBots') || '[]');
                    currentlyOff = jammedBots.includes(parseInt(target));
                }
                
                if (currentlyOff) {
                    btnToggleCellular.classList.replace('bg-green-600', 'bg-gray-600');
                    btnToggleCellular.classList.replace('hover:bg-green-700', 'hover:bg-gray-700');
                    cellularText.innerText = 'Cellular: OFF';
                } else {
                    btnToggleCellular.classList.replace('bg-gray-600', 'bg-green-600');
                    btnToggleCellular.classList.replace('hover:bg-gray-700', 'hover:bg-green-700');
                    cellularText.innerText = 'Cellular: ON';
                }
            }
            
            if (jammerSelect) {
                jammerSelect.addEventListener('change', updateJammerUI);
            }
            
            if(btnToggleCellular) {
                updateJammerUI(); // Initial check
                btnToggleCellular.addEventListener('click', () => {
                    const target = jammerSelect.value;
                    let currentlyOff = false;
                    let label = target === 'myself' ? 'My App' : `Bot #${target}`;
                    
                    if (target === 'myself') {
                        currentlyOff = localStorage.getItem('cellularDisabled') === 'true';
                        localStorage.setItem('cellularDisabled', currentlyOff ? 'false' : 'true');
                    } else {
                        let jammedBots = JSON.parse(localStorage.getItem('jammedBots') || '[]');
                        const botId = parseInt(target);
                        currentlyOff = jammedBots.includes(botId);
                        if (currentlyOff) {
                            jammedBots = jammedBots.filter(id => id !== botId);
                        } else {
                            jammedBots.push(botId);
                        }
                        localStorage.setItem('jammedBots', JSON.stringify(jammedBots));
                    }
                    
                    updateJammerUI();
                    
                    if (currentlyOff) {
                        log(`${label} Cellular Signal Restored.`, 'text-green-400');
                    } else {
                        log(`${label} Cellular Signal Jammed (Offline).`, 'text-red-400');
                    }
                });
            }
            // -----------------------
            
            let trafficInterval = null;
            const btnSpawnTraffic = document.getElementById('btnSpawnTraffic');
            if(btnSpawnTraffic) {
                btnSpawnTraffic.addEventListener('click', () => {
                    if (trafficInterval) {
                        clearInterval(trafficInterval);
                        trafficInterval = null;
                        btnSpawnTraffic.innerText = 'Simulate Traffic (Bots)';
                        btnSpawnTraffic.classList.replace('bg-red-600', 'bg-purple-600');
                        btnSpawnTraffic.classList.replace('hover:bg-red-700', 'hover:bg-purple-700');
                        log('Traffic simulation stopped.', 'text-red-400');
                    } else {
                        btnSpawnTraffic.innerText = 'Stop Traffic (Bots)';
                        btnSpawnTraffic.classList.replace('bg-purple-600', 'bg-red-600');
                        btnSpawnTraffic.classList.replace('hover:bg-purple-700', 'hover:bg-red-700');
                        log('Traffic simulation started...', 'text-purple-400');
                        trafficInterval = setInterval(() => {
                            const jammedBots = JSON.parse(localStorage.getItem('jammedBots') || '[]');
                            fetch('/debug-gps/simulate', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ offline_bots: jammedBots })
                            }).catch(e => console.error(e));
                        }, 2000);
                    }
                });
            }

            const btnBotCheat = document.getElementById('btnBotCheat');
            const botSelect = document.getElementById('botSelect');
            if (btnBotCheat && botSelect) {
                btnBotCheat.addEventListener('click', () => {
                    const driverId = botSelect.value;
                    log(`Testing cheat prevention on Bot #${driverId}...`, 'text-orange-400');
                    
                    fetch('/debug-gps/bot-cheat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ driver_id: driverId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            if (data.attempted_dest === data.actual_dest) {
                                log(`Bot #${driverId} CHEAT SUCCESSFUL! Bypassed to ${data.actual_dest}`, 'text-red-500 font-bold');
                            } else {
                                log(`Bot #${driverId} CHEAT BLOCKED! Attempted ${data.attempted_dest}, forced back to ${data.actual_dest}`, 'text-green-400 font-bold');
                            }
                        } else {
                            log(`Bot #${driverId} cheat test failed (bot not active).`, 'text-gray-500');
                        }
                    })
                    .catch(e => console.error(e));
                });
            }
        });
    </script>
</body>
</html>



