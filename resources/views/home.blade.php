<x-layout title="Architect.Logic - CS Student & IoT Architect">
    @php
        $profile = $profile ?? \App\Models\ProfileSetting::current();
        $cvUrl = $profile->cv_url ?: config('portfolio.cv_url');
        $contactEmail = $profile->email ?: config('portfolio.email');
        $ghData = $profile->github_contributions_cache;
    @endphp
    <div class="max-w-7xl mx-auto px-4 md:px-8">

        <!-- 1. Hero Section -->
        <section class="py-16 md:py-24 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="fade-up">
                @if($profile->photo)
                    <div class="flex items-center gap-4 mb-6">
                        <div class="relative shrink-0">
                            <img src="{{ $profile->photo }}" alt="{{ $profile->name ?: 'Profile Photo' }}"
                                 class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-emerald-500/50 shadow-md">
                            <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white dark:border-zinc-950" title="Available"></span>
                        </div>
                        <div>
                            <div class="text-base font-bold tracking-tight">{{ $profile->name ?: 'Architect.Logic' }}</div>
                            <div class="text-xs font-mono text-zinc-500 dark:text-zinc-400">
                                {{ $profile->github_username ? '@' . $profile->github_username : 'student_portfolio --version 2.0' }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 text-xs font-mono text-zinc-500 mb-6 px-3 py-1 rounded-full border border-zinc-200 dark:border-zinc-800">
                        <span class="text-emerald-500">$</span> student_portfolio --version 2.0
                    </div>
                @endif
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tight leading-[1.02] mb-6">
                    @if($profile->headline)
                        {{ $profile->headline }}
                    @else
                        CS Student &amp;<br><span class="text-emerald-500">IoT Architect</span>
                    @endif
                </h1>
                <p class="text-base md:text-lg text-zinc-600 dark:text-zinc-400 mb-8 max-w-xl leading-relaxed">
                    {{ $profile->bio ?: 'Undergraduate student focusing on bridging the gap between clean code and physical environments through academic research and distributed systems. Currently exploring autonomous nodes and real-time telemetry pipelines.' }}
                </p>
                <div class="flex flex-wrap gap-3 text-sm font-semibold">
                    <a href="/experients" class="bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 px-6 py-3 rounded-xl hover:opacity-90 transition-opacity">View projects</a>
                    <a href="#contact" class="border border-zinc-300 dark:border-zinc-700 px-6 py-3 rounded-xl hover:border-emerald-500 hover:text-emerald-500 transition-colors">Start a project</a>
                    @if($cvUrl)
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener" class="border border-zinc-300 dark:border-zinc-700 px-4 py-3 rounded-xl hover:border-emerald-500 hover:text-emerald-500 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4m-9 8h10"/></svg>
                            <span>CV.pdf</span>
                        </a>
                    @endif
                </div>

                <dl class="mt-10 grid grid-cols-3 gap-4 max-w-md">
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-4 bg-zinc-50/50 dark:bg-zinc-900/30">
                        <dd class="text-2xl font-bold">{{ $projectCount }}</dd>
                        <dt class="text-xs text-zinc-500 mt-1">Live Projects</dt>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-4 bg-zinc-50/50 dark:bg-zinc-900/30">
                        <dd class="text-2xl font-bold">{{ $skillCount }}</dd>
                        <dt class="text-xs text-zinc-500 mt-1">Tech Skills</dt>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-4 bg-zinc-50/50 dark:bg-zinc-900/30">
                        <dd class="text-2xl font-bold">{{ $certificateCount }}</dd>
                        <dt class="text-xs text-zinc-500 mt-1">Certifications</dt>
                    </div>
                </dl>
            </div>

            <!-- Terminal Telemetry card -->
            <div class="fade-up rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-950 text-zinc-200 shadow-xl overflow-hidden w-full max-w-lg mx-auto lg:ml-auto">
                <div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-800 bg-zinc-900/50">
                    <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                    <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
                    <span class="ml-3 text-xs font-mono text-zinc-400">node-01@gateway ~ telemetry</span>
                </div>
                <pre class="p-5 text-xs sm:text-sm font-mono leading-7 overflow-x-auto"><code><span class="text-emerald-400">$</span> whoami
architect.logic
<span class="text-emerald-400">$</span> cat focus.json
{
  <span class="text-sky-400">"domain"</span>: [<span class="text-amber-300">"embedded"</span>, <span class="text-amber-300">"iot"</span>, <span class="text-amber-300">"distributed"</span>],
  <span class="text-sky-400">"stack"</span>: [<span class="text-amber-300">"C++"</span>, <span class="text-amber-300">"ESP32"</span>, <span class="text-amber-300">"MQTT"</span>, <span class="text-amber-300">"Laravel"</span>],
  <span class="text-sky-400">"projects"</span>: {{ $projectCount }},
  <span class="text-sky-400">"status"</span>: <span class="text-emerald-400">"available_for_hire"</span>
}
<span class="text-emerald-400">$</span> <span class="caret">▍</span></code></pre>
            </div>
        </section>

        <!-- 2. Tech Stack Ticker / Marquee -->
        <section class="py-6 border-y border-zinc-200 dark:border-zinc-800 overflow-hidden">
            <div class="flex items-center gap-4">
                <div class="text-[11px] font-mono text-emerald-500 uppercase font-semibold whitespace-nowrap pl-2">
                    // Core_Pillars
                </div>
                <div class="overflow-hidden flex-1 relative mask-linear">
                    <div class="animate-marquee flex gap-6 items-center text-xs font-mono text-zinc-600 dark:text-zinc-400">
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50 flex items-center gap-1.5 font-bold">
                            <span class="text-emerald-500">⚡</span> ESP32 &amp; STM32
                        </span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">C / C++ (Embedded)</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">FreeRTOS</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50 text-emerald-600 dark:text-emerald-400 font-bold">MQTT Broker &amp; WS</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">Laravel 12</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">Python &amp; MicroPython</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">Docker &amp; Linux Edge</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">LoRaWAN &amp; BLE</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">Tailwind CSS</span>

                        <!-- Repeat for infinite marquee effect -->
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50 flex items-center gap-1.5 font-bold">
                            <span class="text-emerald-500">⚡</span> ESP32 &amp; STM32
                        </span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">C / C++ (Embedded)</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">FreeRTOS</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50 text-emerald-600 dark:text-emerald-400 font-bold">MQTT Broker &amp; WS</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">Laravel 12</span>
                        <span class="px-3 py-1 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-100/50 dark:bg-zinc-900/50">Python &amp; MicroPython</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Featured projects -->
        @if($featured->isNotEmpty())
        <section class="py-16 md:py-20 border-b border-zinc-200 dark:border-zinc-800">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <div class="text-xs font-mono text-emerald-500 mb-2">// featured_work</div>
                    <h2 class="text-3xl font-bold tracking-tight">Selected projects</h2>
                </div>
                <a href="/experients" class="text-sm font-semibold hover:text-emerald-500 transition-colors flex items-center gap-1">
                    All projects <span class="text-emerald-500">→</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($featured as $p)
                    <a href="{{ route('experients.show', $p->id) }}" class="group rounded-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden hover:border-emerald-500 hover:shadow-xl transition-all duration-300 flex flex-col bg-white dark:bg-zinc-900/40">
                        <div class="aspect-video bg-zinc-100 dark:bg-zinc-900 overflow-hidden relative">
                            <img src="{{ $p->img }}" alt="{{ $p->title }}" loading="lazy" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-500">
                            <span class="absolute top-3 left-3 text-[10px] font-mono px-2 py-0.5 rounded bg-black/70 text-white backdrop-blur">
                                #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="mb-2">
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                    {{ $p->category ?: 'Web App' }}
                                </span>
                            </div>
                            <h3 class="font-bold text-lg mb-2 group-hover:text-emerald-500 transition-colors">{{ $p->title }}</h3>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 line-clamp-2 leading-relaxed mb-4">{{ $p->description }}</p>
                            <div class="mt-auto flex flex-wrap gap-1.5 pt-2">
                                @foreach($p->tags as $tag)
                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300">
                                        {{ $tag->name_tag }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        <!-- 4. IoT System Architecture & Interactive Simulator -->
        <section class="py-16 md:py-24 border-b border-zinc-200 dark:border-zinc-800">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <div class="text-xs font-mono text-emerald-500 mb-2">// end_to_end_engineering</div>
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">How I Architect IoT Systems</h2>
                <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    Menghubungkan sensor fisik di lapangan hingga dashboard web interaktif dengan alur data rendah latensi dan efisiensi daya.
                </p>
            </div>

            <!-- 4-Pillars Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
                <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-mono font-bold text-sm mb-3">01</div>
                    <h3 class="font-bold text-base mb-1">Edge &amp; Sensing</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        Akuisisi sinyal sensor (I2C/SPI/ADC) melalui mikrokontroler ESP32/STM32 dengan interrupt &amp; filter sinyal.
                    </p>
                </div>
                <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-mono font-bold text-sm mb-3">02</div>
                    <h3 class="font-bold text-base mb-1">Firmware Logic</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        Multitasking FreeRTOS, manajemen deep-sleep daya rendah, dan serialisasi payload biner/JSON.
                    </p>
                </div>
                <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-mono font-bold text-sm mb-3">03</div>
                    <h3 class="font-bold text-base mb-1">Transport &amp; Broker</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        Protokol MQTT over TLS, WebSocket broadcast, atau LoRa gateway untuk transmisi jarak jauh.
                    </p>
                </div>
                <div class="p-5 rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/30">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-mono font-bold text-sm mb-3">04</div>
                    <h3 class="font-bold text-base mb-1">API &amp; UI Telemetry</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 leading-relaxed">
                        Backend Laravel/Go, penyimpanan time-series, dan visualisasi grafik live kontrol aktuator.
                    </p>
                </div>
            </div>

            <!-- Mini Interactive Telemetry Widget -->
            <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-950 text-zinc-100 p-6 max-w-3xl mx-auto shadow-lg">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-zinc-800">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                        <span class="font-mono text-xs text-zinc-300">ESP32_NODE_01 [VIRTUAL SIMULATOR]</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="triggerPing()" class="px-3 py-1 text-xs font-mono rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-medium transition-colors">
                            ⚡ Send Sensor Ping
                        </button>
                        <button type="button" onclick="toggleRelay()" id="btn-relay" class="px-3 py-1 text-xs font-mono rounded-lg border border-zinc-700 hover:border-zinc-500 text-zinc-300 transition-colors">
                            Relay: OFF
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center mb-4">
                    <div class="p-3 rounded-xl bg-zinc-900/70 border border-zinc-800">
                        <div class="text-[10px] font-mono text-zinc-500">TEMPERATURE</div>
                        <div id="sim-temp" class="text-xl font-bold font-mono text-emerald-400 mt-1">28.4 °C</div>
                    </div>
                    <div class="p-3 rounded-xl bg-zinc-900/70 border border-zinc-800">
                        <div class="text-[10px] font-mono text-zinc-500">HUMIDITY</div>
                        <div id="sim-hum" class="text-xl font-bold font-mono text-sky-400 mt-1">62.8 %</div>
                    </div>
                    <div class="p-3 rounded-xl bg-zinc-900/70 border border-zinc-800">
                        <div class="text-[10px] font-mono text-zinc-500">PACKET LATENCY</div>
                        <div id="sim-lat" class="text-xl font-bold font-mono text-amber-400 mt-1">12 ms</div>
                    </div>
                    <div class="p-3 rounded-xl bg-zinc-900/70 border border-zinc-800">
                        <div class="text-[10px] font-mono text-zinc-500">SIGNAL (RSSI)</div>
                        <div id="sim-rssi" class="text-xl font-bold font-mono text-zinc-200 mt-1">-58 dBm</div>
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-zinc-900 font-mono text-[11px] text-zinc-400 overflow-x-auto">
                    <span class="text-zinc-600">// Latest MQTT Ingestion Payload:</span><br>
                    <span id="sim-payload" class="text-emerald-300">{"topic":"nodes/01/telemetry","temp":28.4,"hum":62.8,"relay":0,"latency_ms":12}</span>
                </div>
            </div>
        </section>

        <!-- 4B. Interactive GitHub Contributions Graph -->
        <section id="github-contributions" class="py-16 md:py-20 border-b border-zinc-200 dark:border-zinc-800">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="text-xs font-mono text-emerald-500 mb-2">// github_activity</div>
                    <h2 class="text-3xl font-bold tracking-tight">GitHub Contributions</h2>
                </div>
                @if($profile->github_username)
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <a href="https://github.com/{{ $profile->github_username }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:border-emerald-500 font-mono transition-colors">
                            <span>@{{ $profile->github_username }}</span>
                            <span>↗</span>
                        </a>
                        @if($profile->github_synced_at)
                            <span class="font-mono text-zinc-500 dark:text-zinc-400">
                                Synced {{ $profile->github_synced_at->diffForHumans() }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            @if($ghData && !empty($ghData['days']))
                <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/60 p-5 sm:p-6 space-y-5">
                    {{-- Controls + Stats --}}
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-1">
                            <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                                <div class="text-[11px] font-mono text-zinc-500 dark:text-zinc-400">CONTRIBUTIONS</div>
                                <div id="gh-stat-total" class="text-xl font-bold font-mono text-emerald-600 dark:text-emerald-400 mt-0.5">{{ $ghData['total'] ?? 0 }}</div>
                            </div>
                            <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                                <div class="text-[11px] font-mono text-zinc-500 dark:text-zinc-400">CURRENT STREAK</div>
                                <div class="text-xl font-bold font-mono mt-0.5">{{ $ghData['current_streak'] ?? 0 }}d</div>
                            </div>
                            <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                                <div class="text-[11px] font-mono text-zinc-500 dark:text-zinc-400">LONGEST STREAK</div>
                                <div class="text-xl font-bold font-mono mt-0.5">{{ $ghData['longest_streak'] ?? 0 }}d</div>
                            </div>
                            <div class="p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
                                <div class="text-[11px] font-mono text-zinc-500 dark:text-zinc-400">PEAK DAY</div>
                                <div class="text-sm font-bold font-mono mt-1.5 truncate">
                                    {{ !empty($ghData['best_day']) ? $ghData['best_day']['count'] . ' (' . $ghData['best_day']['date'] . ')' : '—' }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 self-start md:self-center shrink-0" role="group" aria-label="Filter rentang waktu">
                            <button type="button" data-gh-range="365" class="gh-range-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 cursor-pointer">1 Tahun</button>
                            <button type="button" data-gh-range="90" class="gh-range-btn px-3 py-1.5 rounded-lg text-xs font-medium border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-emerald-500 cursor-pointer">90 Hari</button>
                            <button type="button" data-gh-range="30" class="gh-range-btn px-3 py-1.5 rounded-lg text-xs font-medium border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-emerald-500 cursor-pointer">30 Hari</button>
                        </div>
                    </div>

                    {{-- Heatmap Grid --}}
                    <div class="overflow-x-auto pb-2">
                        <div class="inline-flex items-start gap-2 min-w-max">
                            <div class="grid grid-rows-7 gap-1 text-[10px] font-mono text-zinc-400 pt-0.5 pr-1 select-none">
                                <span class="h-3 leading-3"></span>
                                <span class="h-3 leading-3">Mon</span>
                                <span class="h-3 leading-3"></span>
                                <span class="h-3 leading-3">Wed</span>
                                <span class="h-3 leading-3"></span>
                                <span class="h-3 leading-3">Fri</span>
                                <span class="h-3 leading-3"></span>
                            </div>
                            <div id="gh-heatmap-grid" class="grid grid-flow-col grid-rows-7 gap-1" role="grid" aria-label="GitHub contribution heatmap"></div>
                        </div>
                    </div>

                    {{-- Interactive Inspector & Legend --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-zinc-200 dark:border-zinc-800 text-xs">
                        <div id="gh-inspector" class="font-mono text-zinc-600 dark:text-zinc-300">
                            Arahkan kursor atau klik kotak tanggal untuk melihat detail kontribusi.
                        </div>
                        <div class="flex items-center gap-1.5 text-[11px] text-zinc-500 dark:text-zinc-400 shrink-0">
                            <span>Less</span>
                            <button type="button" data-gh-level="0" title="Filter level 0" class="gh-legend-btn w-3.5 h-3.5 rounded-[3px] bg-zinc-200 dark:bg-zinc-800 border border-transparent cursor-pointer"></button>
                            <button type="button" data-gh-level="1" title="Filter level 1" class="gh-legend-btn w-3.5 h-3.5 rounded-[3px] bg-emerald-200 dark:bg-emerald-950 border border-transparent cursor-pointer"></button>
                            <button type="button" data-gh-level="2" title="Filter level 2" class="gh-legend-btn w-3.5 h-3.5 rounded-[3px] bg-emerald-400 dark:bg-emerald-700 border border-transparent cursor-pointer"></button>
                            <button type="button" data-gh-level="3" title="Filter level 3" class="gh-legend-btn w-3.5 h-3.5 rounded-[3px] bg-emerald-500 dark:bg-emerald-500 border border-transparent cursor-pointer"></button>
                            <button type="button" data-gh-level="4" title="Filter level 4" class="gh-legend-btn w-3.5 h-3.5 rounded-[3px] bg-emerald-600 dark:bg-emerald-400 border border-transparent cursor-pointer"></button>
                            <span>More</span>
                        </div>
                    </div>
                </div>

                <script>
                    (function () {
                        var allDays = @json($ghData['days']);
                        var grid = document.getElementById('gh-heatmap-grid');
                        var inspector = document.getElementById('gh-inspector');
                        var statTotal = document.getElementById('gh-stat-total');
                        var rangeBtns = document.querySelectorAll('.gh-range-btn');
                        var legendBtns = document.querySelectorAll('.gh-legend-btn');

                        var currentRange = 365;
                        var activeLevel = null;

                        var levelClasses = [
                            'bg-zinc-200 dark:bg-zinc-800',
                            'bg-emerald-200 dark:bg-emerald-950',
                            'bg-emerald-400 dark:bg-emerald-700',
                            'bg-emerald-500 dark:bg-emerald-500',
                            'bg-emerald-600 dark:bg-emerald-400'
                        ];
                        var levelNames = ['Tidak ada', 'Ringan', 'Sedang', 'Tinggi', 'Sangat Tinggi'];

                        function renderGrid() {
                            var slice = allDays.slice(-currentRange);
                            var sum = slice.reduce(function (acc, d) { return acc + (parseInt(d.count, 10) || 0); }, 0);
                            if (statTotal) statTotal.textContent = sum;

                            grid.innerHTML = '';
                            slice.forEach(function (day) {
                                var lvl = Math.max(0, Math.min(4, parseInt(day.level, 10) || 0));
                                var btn = document.createElement('button');
                                btn.type = 'button';
                                btn.dataset.level = String(lvl);
                                btn.className = 'w-3 h-3 rounded-[3px] transition-all duration-150 hover:scale-125 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 cursor-pointer ' + levelClasses[lvl];
                                if (activeLevel !== null && lvl !== activeLevel) {
                                    btn.classList.add('opacity-20');
                                }
                                btn.setAttribute('aria-label', day.count + ' kontribusi pada ' + day.date);

                                var showDetail = function () {
                                    inspector.textContent = day.date + ' — ' + day.count + ' kontribusi (Intensitas: ' + levelNames[lvl] + ')';
                                };
                                btn.addEventListener('mouseenter', showDetail);
                                btn.addEventListener('focus', showDetail);
                                btn.addEventListener('click', showDetail);

                                grid.appendChild(btn);
                            });
                        }

                        rangeBtns.forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                currentRange = parseInt(btn.dataset.ghRange, 10) || 365;
                                rangeBtns.forEach(function (b) {
                                    var on = b === btn;
                                    b.className = on
                                        ? 'gh-range-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 cursor-pointer'
                                        : 'gh-range-btn px-3 py-1.5 rounded-lg text-xs font-medium border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:border-emerald-500 cursor-pointer';
                                });
                                renderGrid();
                            });
                        });

                        legendBtns.forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                var lvl = parseInt(btn.dataset.ghLevel, 10);
                                activeLevel = activeLevel === lvl ? null : lvl;
                                legendBtns.forEach(function (b) {
                                    var isSelected = activeLevel !== null && parseInt(b.dataset.ghLevel, 10) === activeLevel;
                                    b.classList.toggle('ring-2', isSelected);
                                    b.classList.toggle('ring-emerald-500', isSelected);
                                });
                                inspector.textContent = activeLevel === null
                                    ? 'Menampilkan semua level intensitas.'
                                    : 'Filter aktif: hanya menampilkan hari dengan intensitas ' + levelNames[activeLevel] + ' (klik lagi untuk reset).';
                                renderGrid();
                            });
                        });

                        renderGrid();
                    })();
                </script>
            @else
                <div class="rounded-2xl border border-dashed border-zinc-300 dark:border-zinc-700 p-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                    Grafik kontribusi GitHub belum disinkronkan. Masukkan username GitHub Anda dan klik <strong>Sync GitHub</strong> melalui
                    <a href="/admin/profile" class="text-emerald-600 dark:text-emerald-400 underline font-medium">Admin Profil &amp; GitHub</a>.
                </div>
            @endif
        </section>

        <!-- 5. Licenses & Certifications (Data dari Database) -->
        <section class="py-16 md:py-20 border-b border-zinc-200 dark:border-zinc-800">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <div class="text-xs font-mono text-emerald-500 mb-2">// credentials</div>
                    <h2 class="text-3xl font-bold tracking-tight">Certifications &amp; Licenses</h2>
                </div>
                <a href="/certificates" class="text-sm font-semibold hover:text-emerald-500 transition-colors flex items-center gap-1">
                    All certificates <span class="text-emerald-500">→</span>
                </a>
            </div>

            @if($certificates->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($certificates as $cert)
                        <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 bg-white dark:bg-zinc-900/40 hover:border-emerald-500 transition-colors flex flex-col">
                            <div class="flex items-start gap-4 mb-4">
                                @if($cert->img)
                                    <img src="{{ $cert->img }}" alt="{{ $cert->name }}" class="w-12 h-12 object-cover rounded-xl border border-zinc-200 dark:border-zinc-800">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center font-mono font-bold text-sm">
                                        CERT
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-bold text-base leading-snug">{{ $cert->name }}</h3>
                                        @if($cert->category)
                                            <span class="shrink-0 text-[10px] font-medium px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">{{ $cert->category }}</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 font-medium">{{ $cert->issuer }}</div>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-between text-xs">
                                <span class="font-mono text-zinc-400">
                                    {{ $cert->date ? \Carbon\Carbon::parse($cert->date)->format('M Y') : 'Issued' }}
                                </span>
                                @if($cert->link)
                                    <a href="{{ $cert->link }}" target="_blank" rel="noopener" class="text-emerald-600 dark:text-emerald-400 font-semibold hover:underline flex items-center gap-1">
                                        Verify ↗
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-zinc-300 dark:border-zinc-700 p-8 text-center text-sm text-zinc-500">
                    Belum ada sertifikat yang dimasukkan. Anda dapat menambahkannya melalui <a href="/admin/certificates" class="text-emerald-500 underline font-medium">Dashboard Admin</a>.
                </div>
            @endif
        </section>

        <!-- 6. Experience & Academic Track (Timeline) -->
        <section class="py-16 md:py-20 border-b border-zinc-200 dark:border-zinc-800">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <div class="md:col-span-4">
                    <div class="text-xs font-mono text-emerald-500 mb-2">// track_record</div>
                    <h2 class="text-3xl font-bold tracking-tight mb-4">Experience &amp; Academics</h2>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed mb-6">
                        Kombinasi riset laboratorium, pencapaian akademik, dan praktik nyata dalam sistem tertanam.
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs font-medium">
                        <span class="px-3 py-1.5 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900">GPA 3.9 / 4.0</span>
                        <span class="px-3 py-1.5 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-900">Dean's List ×4</span>
                    </div>
                </div>

                <div class="md:col-span-8 space-y-6">
                    <!-- Item 1 -->
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900/40">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                            <div>
                                <h3 class="text-lg font-bold">Research Assistant — Robotics &amp; Distributed Systems Lab</h3>
                                <div class="text-xs text-emerald-600 dark:text-emerald-400 font-mono mt-0.5">Autonomous Systems &amp; Low-Latency Swarm</div>
                            </div>
                            <span class="text-xs font-mono px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500">2024 — Present</span>
                        </div>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                            Mengembangkan protokol komunikasi mesh berlatensi rendah untuk koordinasi armada drone berbasis ESP32 dan modul nRF24L01. Menguji keandalan transmisi di bawah interferensi frekuensi tinggi.
                        </p>
                    </div>

                    <!-- Item 2 -->
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900/40">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                            <div>
                                <h3 class="text-lg font-bold">B.S. in Computer Science</h3>
                                <div class="text-xs text-zinc-500 font-medium mt-0.5">University of Technology</div>
                            </div>
                            <span class="text-xs font-mono px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500">2024 — Present</span>
                        </div>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                            Fokus keahlian pada Sistem Tertanam, Jaringan Komputer, Struktur Data Lanjut, dan Rekayasa Perangkat Lunak Terdistribusi.
                        </p>
                    </div>

                    <!-- Item 3 -->
                    <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900/40">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                            <div>
                                <h3 class="text-lg font-bold">Laboratory Teaching Assistant</h3>
                                <div class="text-xs text-zinc-500 font-medium mt-0.5">Computer Science Department</div>
                            </div>
                            <span class="text-xs font-mono px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-500">2025 — Present</span>
                        </div>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                            Membimbing mahasiswa dalam praktikum Pemrograman C/C++, antarmuka mikrokontroler, dan arsitektur database relasional.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. Enhanced Contact Section -->
        <section id="contact" class="py-20 flex flex-col items-center">
            <div class="text-xs font-mono text-emerald-500 mb-2">// initiate_contact</div>
            <h2 class="text-4xl md:text-5xl font-bold tracking-tight mb-4 text-center">Start a project</h2>
            <p class="text-sm text-zinc-500 max-w-md text-center mb-10">
                Tertarik berdiskusi seputar peluang magang, proyek IoT, arsitektur software, atau kolaborasi riset? Kirim pesan langsung di bawah ini.
            </p>

            <form id="contact-form" class="flex flex-col gap-5 w-full max-w-xl" data-recipient="{{ $contactEmail }}">
                <input type="hidden" id="inquiry-type" name="inquiry_type" value="Internship / Work">
                <!-- Subject Pill Selector -->
                <div>
                    <label class="block text-xs font-mono text-zinc-400 mb-2">PROJECT INQUIRY TYPE</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs font-medium" id="inquiry-pills">
                        <button type="button" onclick="selectInquiry(this, 'Internship / Work')" class="inquiry-btn p-2 rounded-xl border border-emerald-500 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-center transition-all cursor-pointer font-semibold">
                            Work / Intern
                        </button>
                        <button type="button" onclick="selectInquiry(this, 'IoT & Hardware')" class="inquiry-btn p-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 text-center hover:border-emerald-500 transition-all cursor-pointer">
                            IoT System
                        </button>
                        <button type="button" onclick="selectInquiry(this, 'Web Application')" class="inquiry-btn p-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 text-center hover:border-emerald-500 transition-all cursor-pointer">
                            Web App
                        </button>
                        <button type="button" onclick="selectInquiry(this, 'Research Collab')" class="inquiry-btn p-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 text-center hover:border-emerald-500 transition-all cursor-pointer">
                            Research
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <input type="text" id="contact-name" placeholder="Your Name" required class="w-full rounded-xl border border-zinc-300 dark:border-zinc-700 bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                    <input type="email" id="contact-email" placeholder="Your Email" required class="w-full rounded-xl border border-zinc-300 dark:border-zinc-700 bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 transition-colors">
                </div>

                <textarea id="contact-message" rows="4" placeholder="Tell me about your requirements, timeline, or scope..." required class="w-full rounded-xl border border-zinc-300 dark:border-zinc-700 bg-transparent px-4 py-3 text-sm focus:outline-none focus:border-emerald-500 transition-colors resize-none"></textarea>

                <div id="contact-feedback" role="status" class="hidden px-4 py-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-xs leading-relaxed"></div>

                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold rounded-xl py-3.5 text-sm transition-colors shadow-lg shadow-emerald-500/20 cursor-pointer">
                    Send inquiry request →
                </button>
            </form>
        </section>

    </div>

    <!-- Simulator & Contact Scripts -->
    <script>
        var relayState = false;

        function triggerPing() {
            var temp = (27 + Math.random() * 3).toFixed(1);
            var hum = (60 + Math.random() * 8).toFixed(1);
            var lat = Math.floor(10 + Math.random() * 12);
            var rssi = -(50 + Math.floor(Math.random() * 18));

            document.getElementById('sim-temp').innerText = temp + ' °C';
            document.getElementById('sim-hum').innerText = hum + ' %';
            document.getElementById('sim-lat').innerText = lat + ' ms';
            document.getElementById('sim-rssi').innerText = rssi + ' dBm';

            var payload = {
                topic: "nodes/01/telemetry",
                temp: parseFloat(temp),
                hum: parseFloat(hum),
                relay: relayState ? 1 : 0,
                latency_ms: lat,
                timestamp: Math.floor(Date.now() / 1000)
            };
            document.getElementById('sim-payload').innerText = JSON.stringify(payload);
        }

        function toggleRelay() {
            relayState = !relayState;
            var btn = document.getElementById('btn-relay');
            if (relayState) {
                btn.innerText = "Relay: ON";
                btn.className = "px-3 py-1 text-xs font-mono rounded-lg bg-emerald-500 text-white font-medium transition-colors";
            } else {
                btn.innerText = "Relay: OFF";
                btn.className = "px-3 py-1 text-xs font-mono rounded-lg border border-zinc-700 hover:border-zinc-500 text-zinc-300 transition-colors";
            }
            triggerPing();
        }

        function selectInquiry(el, type) {
            var buttons = document.querySelectorAll('.inquiry-btn');
            buttons.forEach(function(b) {
                b.className = "inquiry-btn p-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 text-center hover:border-emerald-500 transition-all cursor-pointer";
            });
            el.className = "inquiry-btn p-2 rounded-xl border border-emerald-500 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-center transition-all cursor-pointer font-semibold";
            var typeInput = document.getElementById('inquiry-type');
            if (typeInput) typeInput.value = type;
        }

        (function () {
            var form = document.getElementById('contact-form');
            var feedback = document.getElementById('contact-feedback');
            if (!form || !feedback) return;

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var name = document.getElementById('contact-name').value.trim();
                var email = document.getElementById('contact-email').value.trim();
                var msg = document.getElementById('contact-message').value.trim();
                var type = document.getElementById('inquiry-type').value;
                var recipient = (form.dataset.recipient || '').trim();

                if (recipient) {
                    var subject = encodeURIComponent('[' + type + '] Inquiry from ' + name);
                    var body = encodeURIComponent('Name: ' + name + '\nEmail: ' + email + '\n\n' + msg);
                    window.location.href = 'mailto:' + recipient + '?subject=' + subject + '&body=' + body;
                    feedback.textContent = 'Aplikasi email Anda dibuka untuk mengirim pesan ke ' + recipient + '.';
                } else {
                    feedback.textContent = 'Terima kasih, ' + name + '. Form kontak siap digunakan—atur PORTFOLIO_EMAIL di .env agar pesan langsung membuka email tujuan.';
                }

                feedback.classList.remove('hidden');
                form.reset();
            });
        })();
    </script>
</x-layout>
