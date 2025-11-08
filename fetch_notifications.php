<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Karmic Canteen — Prototype</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* extra animations and accents */
    @keyframes float { 0% { transform: translateY(0)} 50%{ transform: translateY(-6px)} 100%{transform: translateY(0)} }
    .float { animation: float 4s ease-in-out infinite; }
    .glass { background: rgba(255,255,255,0.06); backdrop-filter: blur(6px); }
    .pulse-slow { animation: pulse 3s infinite; }
    .card-hover:hover{ transform: translateY(-8px) rotate(-0.2deg); transition: all .28s cubic-bezier(.2,.9,.3,1); }
    .hidden-by-cutoff { opacity: .5; pointer-events: none; }

    /* === New animated background layer === */
    body {
      position: relative;
      overflow-x: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -2;
      background: radial-gradient(circle at 20% 30%, rgba(0,255,255,0.15), transparent 40%),
                  radial-gradient(circle at 80% 70%, rgba(255,0,255,0.15), transparent 40%),
                  radial-gradient(circle at 50% 100%, rgba(0,255,180,0.1), transparent 50%),
                  #000;
      animation: bgPulse 12s ease-in-out infinite alternate;
    }

    @keyframes bgPulse {
      0% { filter: hue-rotate(0deg) brightness(1); transform: scale(1); }
      50% { filter: hue-rotate(60deg) brightness(1.2); transform: scale(1.05); }
      100% { filter: hue-rotate(120deg) brightness(1); transform: scale(1); }
    }

    /* glowing chef silhouette (subtle animation on right side) */
    .chef-scene {
      position: fixed;
      bottom: 0;
      right: 5%;
      width: 280px;
      height: 280px;
      background: url('https://cdn-icons-png.flaticon.com/512/3082/3082031.png') no-repeat center/contain;
      opacity: 0.18;
      filter: drop-shadow(0 0 10px rgba(0,255,180,0.6));
      animation: chefFloat 6s ease-in-out infinite;
      z-index: -1;
    }

    @keyframes chefFloat {
      0%, 100% { transform: translateY(0); opacity: 0.18; }
      50% { transform: translateY(-12px); opacity: 0.3; }
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-800 via-indigo-900 to-purple-900 text-slate-100">
  <div class="chef-scene"></div> <!-- animated chef background -->

  <div class="max-w-6xl mx-auto p-6">
    <header class="flex items-center justify-between mb-6">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-2xl font-bold">KS</div>
        <div>
          <h1 class="text-2xl font-extrabold">Karmic Canteen</h1>
          <p class="text-sm text-slate-300">Employee meal scheduler — prototype</p>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <select id="modeToggle" class="bg-white/6 text-slate-200 rounded p-2">
          <option value="employee">Employee View</option>
          <option value="admin">Admin View</option>
        </select>
        <button id="openSample" class="px-4 py-2 rounded bg-white/12 hover:bg-white/20">Open Sample User</button>
      </div>
    </header>

    <main id="app" class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <section id="leftPanel" class="md:col-span-2 glass p-6 rounded-2xl shadow-xl border border-white/6"></section>
      <aside id="rightPanel" class="glass p-6 rounded-2xl shadow-xl border border-white/6">
        <div class="mb-4">
          <h2 class="font-semibold">Next-day cutoff</h2>
          <p id="cutoffText" class="text-sm text-slate-300">Confirm meals before <span class="font-medium">21:00</span> daily.</p>
        </div>
        <div class="bg-white/3 p-4 rounded-lg">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-slate-200">Time now</p>
              <p id="timeNow" class="text-lg font-medium"></p>
            </div>
            <div>
              <p class="text-xs text-slate-200">Countdown to cutoff</p>
              <p id="countdown" class="text-lg font-semibold"></p>
            </div>
          </div>
        </div>

        <div class="mt-6">
          <h3 class="font-semibold mb-2">Quick Stats</h3>
          <div id="quickStats" class="grid grid-cols-1 gap-2"></div>
        </div>

        <div class="mt-6 text-xs text-slate-400">
          <p>Prototype stores selections locally in your browser (localStorage). Admin reports & history are generated from confirmed selections.</p>
        </div>
      </aside>
    </main>

    <footer class="mt-6 text-center text-slate-400 text-sm">Prototype • Smooth animations • Tailwind CSS</footer>
  </div>

  <!-- All your existing templates and scripts remain exactly the same -->
  <!-- (keep your full JS code as-is below this line) -->
  <!-- paste the entire script section you already have -->
</body>
</html>
