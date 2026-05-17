<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <title>Smart Agri - Cyber Emerald Edition</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&display=swap');

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #020617; color: #f8fafc; margin: 0; padding: 0; transition: background 0.5s ease; }
        
        /* Tampilan Desktop */
        @media (min-width: 1024px) {
            body { overflow: hidden; height: 100vh; display: flex; padding: 12px; gap: 12px; }
            h3.sensor-value { font-size: 3.5rem !important; }
            .chart-container { height: 280px !important; }
        }

        /* Responsive Mobile */
        h3.sensor-value { font-size: 2.2rem; line-height: 1; transition: all 0.5s ease; }
        .chart-container { position: relative; height: 180px; width: 100%; margin-top: 5px; transition: all 0.5s ease; }

        .active-nav { background: rgba(16, 185, 129, 0.1); color: #10B981; border-left: 4px solid #10B981; }
        
        .glass-card { 
            background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(12px); 
            border: 1px solid rgba(255, 255, 255, 0.05); height: 100%; 
            display: flex; flex-direction: column; position: relative;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .icon-box { 
            width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; 
            position: absolute; top: 18px; right: 18px; transition: all 0.5s ease;
        }

        .live-dot { width: 8px; height: 8px; border-radius: 50%; background-color: #10B981; display: inline-block; margin-right: 10px; box-shadow: 0 0 10px #10B981; animation: blink 1.2s infinite; }
        .dot-offline { background-color: #ef4444; box-shadow: 0 0 10px #ef4444; animation: none; }
        
        @keyframes blink { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.3; transform: scale(0.8); } 100% { opacity: 1; transform: scale(1); } }
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }
        
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }

        #sun-element { transition: all 1s ease; }
        #temp-mercury { transition: height 1s ease-in-out; }
    </style>
</head>
<body class="flex flex-col lg:flex-row p-3 gap-3">

    <aside class="w-full lg:w-64 glass-card rounded-[2rem] flex flex-col shrink-0 mb-3 lg:mb-0">
        <div class="p-6 flex items-center justify-between lg:justify-start gap-3">
            <div class="flex items-center gap-3">
                <div class="bg-[#10B981] w-9 h-9 rounded-xl flex items-center justify-center text-white shadow-[0_0_20px_rgba(16,185,129,0.4)]">
                    <i class="fas fa-leaf text-sm"></i>
                </div>
                <span class="font-extrabold text-lg tracking-tighter uppercase">Smart<span class="text-[#10B981]">Agri</span></span>
            </div>
            <div class="lg:hidden text-right">
                <span id="last-time-mb" class="text-xs font-mono-data font-bold text-[#10B981] block">--:--</span>
            </div>
        </div>
        <nav class="flex lg:flex-col px-3 space-x-2 lg:space-x-0 lg:space-y-1 overflow-x-auto lg:overflow-visible pb-4 lg:pb-0">
            <button onclick="switchTab('dashboard')" id="btn-dashboard" class="whitespace-nowrap flex items-center gap-3 py-3 px-5 rounded-xl transition active-nav text-sm font-semibold text-left">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </button>
            <button onclick="switchTab('monitoring')" id="btn-monitoring" class="whitespace-nowrap flex items-center gap-3 py-3 px-5 rounded-xl text-slate-400 hover:bg-slate-800 transition text-sm font-semibold text-left">
                <i class="fas fa-history w-5"></i> History Logs
            </button>
        </nav>
        <div class="hidden lg:block p-5 m-4 rounded-2xl bg-slate-900/50 border border-slate-800 mt-auto">
            <p class="text-[9px] text-slate-500 uppercase font-black tracking-widest mb-1">System Live</p>
            <span id="last-time" class="text-xl font-mono-data font-bold text-[#10B981] block">--:--:--</span>
            <span id="last-date" class="text-[10px] text-slate-400 font-medium">--/--/----</span>
        </div>
    </aside>

    <main class="flex-1 flex flex-col gap-3 min-w-0">
        
        <div id="tab-dashboard" class="flex-1 flex flex-col gap-3">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                <div id="card-alert" class="glass-card p-5 rounded-[2rem] min-h-[110px]">
                    <div id="status-icon-box" class="icon-box border border-slate-700 bg-slate-800">
                        <i id="alert-icon" class="fas fa-circle-notch fa-spin text-slate-500"></i>
                    </div>
                    <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest">Status</p>
                    <h2 id="alert-status" class="text-2xl font-extrabold text-slate-400 uppercase italic mt-1">Wait</h2>
                    <p id="alert-message" class="text-[10px] font-bold text-slate-400 mt-1 leading-tight">Connecting...</p>
                </div>

                <div class="glass-card p-5 rounded-[2rem] min-h-[110px]">
                    <div class="icon-box text-[#10B981] border border-[#10B981]/20 bg-slate-800"><i class="fas fa-satellite-dish text-lg"></i></div>
                    <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest">Sync</p>
                    <div class="flex items-center mt-1">
                        <span class="live-dot" id="sync-dot"></span>
                        <h2 class="text-2xl font-extrabold text-white uppercase italic font-mono-data" id="sync-text">--</h2>
                    </div>
                </div>

                <div class="glass-card p-5 rounded-[2rem] md:col-span-2 min-h-[110px]">
                    <div class="icon-box text-cyan-400 border border-cyan-500/20 bg-slate-800"><i class="fas fa-wind text-lg"></i></div>
                    <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest">Air Humidity</p>
                    <h2 class="text-3xl font-extrabold text-white mt-1 font-mono-data"><span id="val-hum-main" class="sensor-value-small">0.0</span>%</h2>
                    <div class="w-full bg-slate-800 h-1.5 rounded-full mt-3 overflow-hidden">
                        <div id="hum-bar" class="bg-cyan-500 h-full shadow-[0_0_10px_#06b6d4]" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 gap-3 min-h-0">
                <div class="glass-card p-6 rounded-[2.5rem]">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-[10px] text-slate-500 font-black uppercase tracking-widest">Light Intensity</p>
                            <h3 class="sensor-value font-extrabold text-yellow-400 mt-1 font-mono-data" id="val-cahaya-label">0%</h3>
                        </div>
                        <div class="relative w-16 h-16 flex items-center justify-center">
                            <i id="sun-element" class="fas fa-sun text-4xl text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="chart-container"><canvas id="lightChart"></canvas></div>
                </div>

                <div class="glass-card p-6 rounded-[2.5rem]">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-[10px] text-slate-500 font-black uppercase tracking-widest">Ambient Temp</p>
                            <h3 class="sensor-value font-extrabold text-orange-500 mt-1 font-mono-data" id="val-suhu-label">0.0°C</h3>
                        </div>
                        <div class="w-12 h-16 relative flex flex-col items-center">
                            <div class="w-3 h-12 bg-slate-800 rounded-full border border-slate-700 overflow-hidden flex flex-col justify-end">
                                <div id="temp-mercury" class="w-full bg-orange-500 rounded-full" style="height: 0%"></div>
                            </div>
                            <div class="w-6 h-6 bg-orange-500 rounded-full -mt-2 border border-slate-800 shadow-[0_0_10px_rgba(249,115,22,0.5)]"></div>
                        </div>
                    </div>
                    <div class="chart-container"><canvas id="tempChart"></canvas></div>
                </div>
            </div>

            <div class="lg:h-[125px] shrink-0">
                <div class="glass-card p-6 rounded-[2rem] border-b-4 border-slate-800" id="soil-card">
                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 lg:gap-10 h-full">
                        <div>
                            <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest">Soil Moisture</p>
                            <h2 class="text-5xl font-extrabold text-white font-mono-data"><span id="val-tanah-main">0</span><span class="text-[#10B981] text-2xl">%</span></h2>
                        </div>
                        <div class="flex-1 w-full max-w-xl">
                            <div class="flex justify-between mb-2 text-[9px] font-bold tracking-widest">
                                <span id="soil-text" class="text-slate-400">NOMINAL</span>
                                <span class="text-[#10B981]">OPTIMAL</span>
                            </div>
                            <div class="w-full bg-slate-800 h-3 rounded-full overflow-hidden p-[2px]">
                                <div id="soil-bar" class="bg-gradient-to-r from-[#10B981] to-cyan-400 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="tab-monitoring" class="hidden flex-1 overflow-hidden">
            <div class="glass-card p-4 lg:p-6 rounded-[2.5rem] h-full">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-4 gap-4">
                    <div class="flex flex-col lg:flex-row items-start lg:items-center gap-4 w-full lg:w-auto">
                        <h3 class="text-lg font-bold italic uppercase tracking-wider text-[#10B981]">History Logs</h3>
                        <div class="flex items-center gap-2 bg-slate-900/80 border border-slate-700 px-3 py-1.5 rounded-xl w-full lg:w-auto">
                            <i class="fas fa-calendar-alt text-[#10B981] text-xs"></i>
                            <input type="date" id="history-date" onchange="fetchHistoryByDate()" class="bg-transparent text-xs font-bold text-slate-300 outline-none cursor-pointer w-full">
                        </div>
                    </div>
                    <button onclick="exportToExcel()" class="w-full lg:w-auto bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-bold px-5 py-3 rounded-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-file-excel"></i> DOWNLOAD EXCEL
                    </button>
                </div>
                <div class="flex-1 overflow-x-auto lg:overflow-y-auto custom-scrollbar">
                    <table id="history-table-element" class="w-full text-left text-[10px] lg:text-xs min-w-[600px]">
                        <thead class="text-slate-500 uppercase font-black border-b border-slate-800 sticky top-0 bg-[#0f172a] z-10">
                            <tr>
                                <th class="p-3">Date</th><th class="p-3">Time</th>
                                <th class="p-3 text-center">Soil</th><th class="p-3 text-center">Light</th>
                                <th class="p-3 text-center">Temp</th><th class="p-3 text-center">Air</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body" class="divide-y divide-slate-800/30"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        const chartConfig = (maxVal = 100) => ({
            responsive: true, maintainAspectRatio: false,
            scales: { 
                y: { min: 0, max: maxVal, grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#94a3b8', font: { size: 12, family: 'JetBrains Mono', weight: '600' } } },
                x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 10, family: 'JetBrains Mono' } } }
            },
            plugins: { legend: { display: false } },
            layout: { padding: { top: 10, bottom: 0, left: 0, right: 10 } }
        });

        const lightChart = new Chart(document.getElementById('lightChart'), {
            type: 'line',
            data: { labels: [], datasets: [{ data: [], borderColor: '#facc15', backgroundColor: 'rgba(250, 204, 21, 0.2)', fill: true, tension: 0.4, pointRadius: 0 }] },
            options: chartConfig(100)
        });

        const tempChart = new Chart(document.getElementById('tempChart'), {
            type: 'line',
            data: { labels: [], datasets: [{ data: [], borderColor: '#f97316', backgroundColor: 'rgba(249, 115, 22, 0.2)', fill: true, tension: 0.4, pointRadius: 0 }] },
            options: chartConfig(50)
        });

        function switchTab(tabId) {
            document.getElementById('tab-dashboard').classList.toggle('hidden', tabId !== 'dashboard');
            document.getElementById('tab-monitoring').classList.toggle('hidden', tabId !== 'monitoring');
            const btnDash = document.getElementById('btn-dashboard');
            const btnMon = document.getElementById('btn-monitoring');
            if(tabId === 'dashboard') {
                btnDash.classList.add('active-nav'); btnDash.classList.remove('text-slate-400');
                btnMon.classList.remove('active-nav'); btnMon.classList.add('text-slate-400');
            } else {
                btnMon.classList.add('active-nav'); btnMon.classList.remove('text-slate-400');
                btnDash.classList.remove('active-nav'); btnDash.classList.add('text-slate-400');
                fetchHistoryByDate();
            }
        }

        function updateUI(tanah, suhu, cahaya, hum, dataTS) {
            const nowTS = Math.floor(Date.now() / 1000);
            const selisih = nowTS - dataTS;
            const isOffline = selisih > 30; // 30 detik threshold

            const alertStatus = document.getElementById('alert-status');
            const alertMsg = document.getElementById('alert-message');
            const alertIcon = document.getElementById('alert-icon');
            const iconBox = document.getElementById('status-icon-box');
            const cardAlert = document.getElementById('card-alert');
            const syncText = document.getElementById('sync-text');
            const syncDot = document.getElementById('sync-dot');

            if (isOffline) {
                // STATE OFFLINE
                alertStatus.innerText = "OFFLINE";
                alertStatus.className = "text-2xl font-extrabold text-red-500 uppercase italic mt-1";
                alertMsg.innerText = "Connection Lost";
                alertIcon.className = "fas fa-times text-lg text-red-500";
                iconBox.className = "icon-box border border-red-500/30 bg-red-500/10";
                cardAlert.style.borderColor = "rgba(239, 68, 68, 0.3)";
                
                syncText.innerText = "OFFLINE";
                syncText.className = "text-2xl font-extrabold text-slate-600 uppercase italic font-mono-data";
                syncDot.className = "live-dot dot-offline";

                document.querySelectorAll('.sensor-value, #val-tanah-main, #val-hum-main').forEach(el => {
                    el.style.opacity = "0.2"; el.style.filter = "grayscale(1)";
                });
            } else {
                // STATE ONLINE
                alertStatus.innerText = "ONLINE";
                alertStatus.className = "text-2xl font-extrabold text-[#10B981] uppercase italic mt-1";
                alertMsg.innerText = "System Integrated";
                alertIcon.className = "fas fa-check text-lg text-[#10B981]";
                iconBox.className = "icon-box border border-emerald-500/30 bg-emerald-500/10";
                cardAlert.style.borderColor = "rgba(16, 185, 129, 0.3)";
    
                syncText.innerText = "ACTIVE";
                syncText.className = "text-2xl font-extrabold text-white uppercase italic font-mono-data";
                syncDot.className = "live-dot";

                document.querySelectorAll('.sensor-value, #val-tanah-main, #val-hum-main').forEach(el => {
                    el.style.opacity = "1"; el.style.filter = "grayscale(0)";
                });

                // Update Data
                document.getElementById('val-tanah-main').innerText = Math.round(tanah);
                document.getElementById('soil-bar').style.width = tanah + "%";
                document.getElementById('val-cahaya-label').innerText = Math.round(cahaya) + "%";
                document.getElementById('val-suhu-label').innerText = suhu.toFixed(1) + "°C";
                document.getElementById('val-hum-main').innerText = parseFloat(hum).toFixed(1);
                document.getElementById('hum-bar').style.width = hum + "%";

                const sun = document.getElementById('sun-element');
                sun.style.transform = `scale(${0.6 + (cahaya / 100)})`;
                sun.style.opacity = 0.4 + (cahaya / 100);
                document.getElementById('temp-mercury').style.height = `${(suhu / 50) * 100}%`;

                // Chart Update
                const tNow = new Date();
                const timeLabel = tNow.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
                [lightChart, tempChart].forEach(c => {
                    c.data.labels.push(timeLabel);
                    c.data.datasets[0].data.push(c === lightChart ? cahaya : suhu);
                    if(c.data.labels.length > 15) { c.data.labels.shift(); c.data.datasets[0].data.shift(); }
                    c.update('none');
                });
            }
            const t = new Date();
            const timeStr = t.toLocaleTimeString('id-ID');
            document.getElementById('last-time').innerText = timeStr;
            document.getElementById('last-time-mb').innerText = timeStr.substring(0,5);
            document.getElementById('last-date').innerText = t.toLocaleDateString('id-ID');
        }

function fetchHistoryByDate() {
    const date = document.getElementById('history-date').value;

    fetch(`getHistory.php?date=${date}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('history-table-body');
            tbody.innerHTML = "";

            if (data && data.length > 0) {

                // Urutkan dari data paling awal
                data.sort((a, b) => {
                    return new Date(`${a.tanggal} ${a.jam}`) - new Date(`${b.tanggal} ${b.jam}`);
                });

                let usedHours = {};

                data.forEach(item => {
                    const hourKey = item.tanggal + " " + item.jam.substring(0, 2);

                    // Ambil hanya data pertama pada setiap jam
                    if (!usedHours[hourKey]) {
                        usedHours[hourKey] = true;

                        tbody.insertAdjacentHTML('beforeend', `
                            <tr class="text-slate-300">
                                <td class="p-3 opacity-50 font-mono-data">${item.tanggal}</td>
                                <td class="p-3 font-mono-data font-bold text-[#10B981]">${item.jam}</td>
                                <td class="p-3 text-center font-mono-data">${Math.round(item.tanah)}%</td>
                                <td class="p-3 text-center text-yellow-500 font-mono-data">${Math.round(item.cahaya)}%</td>
                                <td class="p-3 text-center text-orange-500 font-mono-data">${parseFloat(item.suhu).toFixed(1)}°C</td>
                                <td class="p-3 text-center text-cyan-400 font-mono-data">${parseFloat(item.hum).toFixed(1)}%</td>
                            </tr>
                        `);
                    }
                });
            }
        });
}

        function exportToExcel() {
            const table = document.getElementById("history-table-element");
            const dateStr = document.getElementById("history-date").value || "Report";
            const ws = XLSX.utils.table_to_sheet(table);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "SensorData");
            XLSX.writeFile(wb, `SmartAgri_Logs_${dateStr}.xlsx`);
        }

        function fetchData() {
            fetch("getData.php").then(res => res.json()).then(data => {
                if(data) updateUI(parseFloat(data.tanah), parseFloat(data.suhu), parseFloat(data.cahaya), parseFloat(data.hum), parseInt(data.timestamp));
            }).catch(err => console.error("Fetch Error:", err));
        }

        document.getElementById('history-date').valueAsDate = new Date();
        setInterval(fetchData, 5000); 
        fetchData();
    </script>
</body>
</html>