<div>

    <div class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8">
        
        <!-- Controles de Selección (Se ocultan al imprimir) -->
        <div class="no-print bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-xl rounded-2xl p-6 mb-8 border border-gray-100 dark:border-gray-700">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-cyan-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Consulta tu Programa de Examen
            </h2>
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">1. Selecciona tu Clase</label>
                    <select wire:model.live="ageGroup" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-cyan-brand focus:ring-cyan-brand dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-base p-3 transition-colors">
                        <option value="">-- Elige una opción --</option>
                        <option value="iniciacion">Infantil (17:30)</option>
                        <option value="cadete">Precadete y Cadete — con medios cinturones</option>
                        <option value="junior_adulto">Junior y Senior — cinturones enteros</option>
                    </select>
                </div>

                @if(count($availableBelts) > 0)
                <div class="animate-fade-in">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">2. ¿De qué grado te examinas?</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5">
                        @foreach($availableBelts as $belt)
                            @php $isSelected = $selectedBelt === $belt; @endphp
                            <button
                                type="button"
                                wire:click="selectBelt('{{ $belt }}')"
                                class="group flex flex-col items-center justify-center gap-2 p-3 rounded-xl border text-center transition-all cursor-pointer {{ $isSelected ? 'border-cyan-brand ring-2 ring-cyan-brand/30 bg-cyan-50/70 dark:bg-cyan-900/30 shadow-md -translate-y-0.5' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700/60 hover:border-cyan-brand/60 hover:shadow-sm' }}"
                            >
                                <span
                                    class="w-full h-3.5 rounded-full border border-black/15 shadow-inner block"
                                    style="background: {{ $this->getBeltStyle($belt) }};"
                                ></span>
                                <span class="text-xs sm:text-sm font-semibold leading-tight {{ $isSelected ? 'text-cyan-brand dark:text-cyan-300' : 'text-gray-700 dark:text-gray-200 group-hover:text-cyan-brand' }}">
                                    {{ $belt }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            @if($currentExam)
            <div class="mt-6 pt-5 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                @if($this->previousExam && $this->newItemsCount > 0)
                    <button
                        type="button"
                        wire:click="$toggle('onlyNew')"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border transition-all cursor-pointer {{ $onlyNew ? 'bg-amber-500 hover:bg-amber-600 text-white border-amber-500 shadow-md' : 'bg-amber-50 hover:bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-900/30 dark:text-amber-200 dark:border-amber-700' }}"
                    >
                        <span>✨</span>
                        @if($onlyNew)
                            <span>Mostrando solo novedades · Ver todo el temario</span>
                        @else
                            <span>Ver solo lo nuevo de este grado ({{ $this->newItemsCount }})</span>
                        @endif
                    </button>
                @else
                    <div></div>
                @endif

                <a href="{{ route('examenes.pdf', ['ageGroup' => $ageGroup, 'belt' => $currentExam['belt']]) }}" target="_blank" class="inline-flex items-center justify-center gap-2 bg-cyan-brand hover:bg-[#007bb5] text-white font-semibold py-2 px-6 rounded-xl transition-all shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Descargar / Imprimir Temario (PDF)
                </a>
            </div>
            @endif
        </div>

        <!-- Ficha de Examen (Visible siempre, optimizada para imprimir) -->
        @if($currentExam)
        @php
            $physicalItems = $this->parsePhysical($currentExam['physical'] ?? null);
            $stanceItems = $this->parseTechniques($currentExam['stances'] ?? null, 'stances');
            $defenseItems = $this->parseTechniques($currentExam['defenses'] ?? null, 'defenses');
            $attackItems = $this->parseTechniques($currentExam['attacks'] ?? null, 'attacks');
            $kickItems = $this->parseTechniques($currentExam['kicks'] ?? null, 'kicks');
            $hasTechItems = !empty($stanceItems) || !empty($defenseItems) || !empty($attackItems) || !empty($kickItems);

            $appKickItems = $this->parseTechniques($currentExam['application_kicks'] ?? null, 'application_kicks');
            $appCombItems = $this->parseTechniques($currentExam['application_combination'] ?? null, 'application_combination');
            $appKyorugiItems = $this->parseTechniques($currentExam['application_kyorugi'] ?? null, 'application_kyorugi');
            $hasAppItems = !empty($appKickItems) || !empty($appCombItems) || !empty($appKyorugiItems);
        @endphp
        <div class="exam-card bg-white dark:bg-gray-800 shadow-2xl rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 transition-all duration-300">
            <!-- Franja de color real del cinturón -->
            <div class="h-3 w-full" style="background: {{ $this->getBeltStyle($currentExam['belt']) }}; -webkit-print-color-adjust: exact; print-color-adjust: exact;"></div>

            <!-- Header -->
            <div class="bg-gradient-to-r from-cyan-brand to-[#004f74] p-6 md:p-8 text-center" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                <div class="flex justify-center mb-4">
                    <img src="/storage/img/logo.png" alt="Taekwondo Fabra" class="h-16 w-auto drop-shadow-md">
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-2">
                    Examen: {{ $currentExam['belt'] }}
                </h1>
                <p class="text-cyan-100 text-lg font-medium">
                    Clase: {{ 
                        $ageGroup == 'iniciacion' ? 'Infantil (17:30)' : 
                        ($ageGroup == 'cadete' ? 'Precadete y Cadete — con medios cinturones' : 'Junior y Senior — cinturones enteros') 
                    }}
                </p>
                @if($onlyNew && $this->previousExam)
                    <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider bg-amber-400/20 text-amber-100 border border-amber-300/40 px-3 py-1 rounded-full">
                        ✨ Mostrando solo novedades respecto a {{ $this->previousExam['belt'] }}
                    </p>
                @endif
            </div>

            <!-- Body -->
            <div class="p-8 space-y-8 print:p-4 print:space-y-4">
                
                @if(!empty($physicalItems))
                <div class="exam-section">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white print:text-black border-b-2 border-cyan-100 dark:border-gray-600 pb-2 mb-4 flex items-center gap-2">
                        <span class="bg-cyan-100 text-cyan-800 p-1.5 rounded-lg">💪</span> 1. Físico
                    </h3>
                    <ul class="text-gray-600 dark:text-gray-300 print:text-black space-y-3 leading-relaxed">
                        @foreach($physicalItems as $fis)
                            <li class="flex items-start gap-2 {{ $fis['is_new'] ? 'bg-amber-50/70 dark:bg-amber-900/20 px-3 py-2 rounded-lg border border-amber-200 dark:border-amber-700/50' : '' }}">
                                <svg class="w-5 h-5 text-cyan-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span class="flex-1">{{ $fis['text'] }}</span>
                                @if($fis['is_new'])
                                    <span class="no-print shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                                        Nuevo
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if($hasTechItems)
                <div class="exam-section">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white print:text-black border-b-2 border-cyan-100 dark:border-gray-600 pb-2 mb-4 flex items-center gap-2">
                        <span class="bg-cyan-100 text-cyan-800 p-1.5 rounded-lg">🥋</span> 2. Técnica
                    </h3>
                    <div class="grid grid-cols-1 gap-6 print:gap-4">
                        <x-technique-list title="Posiciones" :items="$stanceItems" />
                        <x-technique-list title="Defensas" :items="$defenseItems" />
                        <x-technique-list title="Ataques" :items="$attackItems" />
                        <x-technique-list title="Patadas" :items="$kickItems" />
                    </div>
                </div>
                @endif

                @if(isset($currentExam['poomsae']) && $currentExam['poomsae'] !== '-' && $currentExam['poomsae'] !== 'No procede' && (count($this->primaryPoomsaeVideos) > 0 || count($this->previousPoomsaeVideos) > 0))
                <div class="exam-section">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white print:text-black border-b-2 border-cyan-100 dark:border-gray-600 pb-2 mb-4 flex items-center gap-2">
                        <span class="bg-cyan-100 text-cyan-800 p-1.5 rounded-lg">☯️</span> 3. Poomsae
                    </h3>

                    @if(count($this->primaryPoomsaeVideos) > 0)
                    <div class="mb-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-cyan-brand mb-3">
                            Principal de este examen
                        </p>
                        <div class="grid grid-cols-1 {{ count($this->primaryPoomsaeVideos) > 1 ? 'sm:grid-cols-2' : 'max-w-xl' }} gap-4 no-print">
                            @foreach($this->primaryPoomsaeVideos as $video)
                            <div class="p-4 rounded-xl border-2 shadow-sm {{ !empty($video['is_new']) ? 'bg-amber-50/70 dark:bg-amber-900/20 border-amber-300 dark:border-amber-600/70' : 'bg-cyan-50/50 dark:bg-gray-700/60 border-cyan-200 dark:border-cyan-700' }}">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <h4 class="font-bold text-base text-cyan-brand flex items-center gap-2">
                                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>
                                        <span>{{ $video['title'] }}</span>
                                    </h4>
                                    @if(!empty($video['is_new']))
                                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                                            Nuevo
                                        </span>
                                    @endif
                                </div>
                                <div class="aspect-video w-full rounded-lg overflow-hidden bg-black shadow-sm">
                                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $video['id'] }}" title="{{ $video['title'] }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                @if(!empty($video['detail_url']))
                                <div class="mt-2.5 flex justify-end">
                                    <a href="{{ $video['detail_url'] }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-cyan-brand hover:text-[#007bb5] hover:underline transition-colors">
                                        <span>Ver paso a paso</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <div class="hidden print:block text-black whitespace-pre-line mb-2">
                            {{ $currentExam['poomsae'] }}
                        </div>
                    </div>
                    @endif

                    @if(count($this->previousPoomsaeVideos) > 0)
                    <details class="no-print mt-6 bg-gray-50/80 dark:bg-gray-700/30 rounded-xl border border-gray-200 dark:border-gray-600 p-4 group">
                        <summary class="cursor-pointer list-none flex flex-col sm:flex-row sm:items-center justify-between gap-2 select-none">
                            <div>
                                <span class="text-sm font-bold text-gray-700 dark:text-gray-200">
                                    Poomsaes anteriores · repaso acumulativo ({{ count($this->previousPoomsaeVideos) }})
                                </span>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    {{ collect($this->previousPoomsaeVideos)->pluck('title')->implode(', ') }}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-cyan-brand shrink-0">
                                <span class="group-open:hidden">Ver vídeos</span>
                                <span class="hidden group-open:inline">Ocultar vídeos</span>
                                <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </span>
                        </summary>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                            @foreach($this->previousPoomsaeVideos as $video)
                            <div class="p-3 rounded-xl border bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-600">
                                <h4 class="font-bold text-sm text-gray-700 dark:text-gray-200 mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>
                                    <span>{{ $video['title'] }}</span>
                                </h4>
                                <div class="aspect-video w-full rounded-lg overflow-hidden bg-black shadow-sm">
                                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $video['id'] }}" title="{{ $video['title'] }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                @if(!empty($video['detail_url']))
                                <div class="mt-2 flex justify-end">
                                    <a href="{{ $video['detail_url'] }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-cyan-brand hover:text-[#007bb5] hover:underline transition-colors">
                                        <span>Ver paso a paso</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </details>
                    @endif
                </div>
                @endif

                @if($hasAppItems)
                <div class="exam-section">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white print:text-black border-b-2 border-cyan-100 dark:border-gray-600 pb-2 mb-4 flex items-center gap-2">
                        <span class="bg-cyan-100 text-cyan-800 p-1.5 rounded-lg">🎯</span> 4. Aplicación
                    </h3>
                    <div class="grid grid-cols-1 gap-6 print:gap-4">
                        <x-technique-list title="Patadas en Pao" :items="$appKickItems" />
                        <x-technique-list title="Combinación" :items="$appCombItems" />
                        <x-technique-list title="Kyorugi" :items="$appKyorugiItems" />
                    </div>
                </div>
                @endif

            </div>
            
            <div class="bg-gray-50 dark:bg-gray-900 p-4 text-center text-sm text-gray-500 border-t border-gray-200 dark:border-gray-700" style="-webkit-print-color-adjust: exact; print-color-adjust: exact;">
                <strong class="text-cyan-brand">taekwondofabra.com</strong> - Estudia y prepárate bien. ¡Tú puedes!
            </div>
        </div>
        @else
        <!-- Placeholder Empty State -->
        <div class="no-print text-center py-16 bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-700">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Ningún examen seleccionado</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Selecciona tu clase y el grado del que te examinas para ver el temario.</p>
        </div>
        @endif
        
    </div>
</div>
