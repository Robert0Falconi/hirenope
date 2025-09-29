<div class="container-max-850px d-flex flex-column align-items-center justify-content-center">
    <!-- ProgressBar -->
    <div id="stepIndicator">
        <div class="d-block mx-auto">
            <p class="text-center open-sans-bold mb-4 pb-2 red-hn">Step <span id="numero_step">1</span> di 3</p>
        </div>
        <div class="progress-bar-container mb-5">
            <div class="progress-bar position-relative overflow-visible">

                <!-- Primo pallino -->
                <div class="primo position-absolute translate-middle-y bg-hn border-red-hn rounded-5 w-30px h-30px bottom-50perc" style="left: -5px; z-index: 2;"></div>
                <!-- Secondo pallino -->
                <div class="centro position-absolute translate-middle-y bg-white border-red-hn rounded-5 w-30px h-30px bottom-50perc centro" style="z-index: 2;"></div>
                <!-- Terzo pallino -->
                <div class="terzo position-absolute translate-middle-y bg-white border-red-hn rounded-5 w-30px h-30px bottom-50perc" style="right: -5px; z-index: 2;"></div>
                <div class="progress-fill w-100 position-absolute" id="progressFill" style="
    bottom: -2%; z-index: 1;"></div>
            </div>
        </div>
    </div>


    <!-- Messaggio iniziale -->
    <h1 class="h1 text-center open-sans-bold red-hn mt-md-5 px-2" id="messaggio_iniziale">Seleziona due Paesi per ottenere
        il <span class="red-hn-accent">tasso di disoccupazione</span> in %:</h1>

    <!-- Messaggio step2 -->
    <h2 class="h1 text-center open-sans-bold red-hn mt-md-5 px-2 d-none" id="messaggio_step2">
        In relazione a quale periodo vuoi il confronto tra
        <span class="red-hn-accent paese1">Paese1</span> e
        <span class="red-hn-accent paese2">Paese2</span>?
    </h2>

    <!-- Messaggio step3 -->
    <h2 class="h1 text-center open-sans-bold red-hn mt-md-5 px-2 d-none" id="messaggio_step3">Vuoi applicare dei filtri per il confronto tra <span class="red-hn-accent paese1">Paese1</span> e <span class="red-hn-accent paese2">Paese2</span>?</h2>

    <!-- Messaggio step4 -->
    <div class="w-100 d-none" id="messaggio_step4">
        <p class="h1 text-center open-sans-bold red-hn mt-3 mt-sm-0">Ecco i risultati del confronto tra <span class="red-hn-accent paese1">Paese1</span> e <span class="red-hn-accent paese2">Unione Europea</span>.</p>
        <p class="text-center open-sans-regular red-hn mb-5 mt-3 mt-sm-5 px-2 px-sm-0">
            <!-- filtro sesso -->
            <span class="open-sans-regular" id="messaggio">I cittadini disoccupati</span>
            <!-- filtro età -->
            <span class="open-sans-regular" id="eta"></span>
            nel periodo compreso tra
            <!-- filtro mese/anno inizio -->
            <span class="red-hn-accent open-sans-bold periodo_start"></span>
            e
            <!-- filtro mese/anno fine -->
            <span class="red-hn-accent open-sans-bold periodo_end"></span>
            sono:
        </p>

        <div class="row">
            <div class="col-6 border-end-hn">
                <p class="red-hn h3 text-center open-sans-bold"><span class="red-hn-accent display-1 open-sans-bold me-1 me-sm-2">12</span><span class="h1 open-sans-bold">%</span> in <br><span class="paese1">Paese1</span></p>
            </div>

            <div class="col-6">
                <p class="red-hn h3 text-center open-sans-bold">
                    <span class="red-hn-accent display-1 open-sans-bold me-1 me-sm-2">9</span><span class="h1 open-sans-bold">%</span> in <br><span class="paese2">Paese2</span>
                </p>
            </div>
        </div>

        <p class="h4 text-center open-sans-bold red-hn my-5"><span class="red-hn-accent">Media europea</span> nello stesso periodo: <span class="red-hn-accent pe-1">9</span>%</p>

        <a class="btn wave-btn2 mt-5 px-4 py-2 text-white open-sans-regular d-block mx-auto mb-5 mb-sm-0" href="" style="width: fit-content;"><span class="d-flex justify-content-space-between w-100" style="filter: brightness(0) invert(1);">Confronta&nbsp;ancora <img class="d-flex w-20px ms-2" src="/frontend/assets/icons/rotate.svg"></span></a>
    </div>

</div>
<div class="container-max-850px">
    <form action="/get-unemployment-rate" method="POST" class="d-flex flex-column align-items-center">

        <!-- Step 1 -->
        <div class="row w-100 gx-4 mb-4 step-content active" data-step="1">

            <div class="col-12 col-md-6 mb-4 mb-sm-0 mt-4 mt-sm-0">
                <!-- Paese A -->
                <div class="mb-3 select-wrapper">
                    <select class="form-select" id="country1" name="country1" required>
                        <option value="" disabled selected>Paese A</option>
                        <option value="European Union">Unione Europea</option>
                        <option value="Euro area">Euro Area</option>
                        <option value="Belgium">Belgio</option>
                        <option value="Bulgaria">Bulgaria</option>
                        <option value="Czechia">Repubblica Ceca</option>
                        <option value="Denmark">Danimarca</option>
                        <option value="Germany">Germania</option>
                        <option value="Estonia">Estonia</option>
                        <option value="Ireland">Irlanda</option>
                        <option value="Greece">Grecia</option>
                        <option value="Spain">Spagna</option>
                        <option value="France">Francia</option>
                        <option value="Croatia">Croazia</option>
                        <option value="Italy">Italia</option>
                        <option value="Cyprus">Cipro</option>
                        <option value="Latvia">Lettonia</option>
                        <option value="Lithuania">Lituania</option>
                        <option value="Luxembourg">Lussemburgo</option>
                        <option value="Hungary">Ungheria</option>
                        <option value="Malta">Malta</option>
                        <option value="Netherlands">Paesi Bassi</option>
                        <option value="Austria">Austria</option>
                        <option value="Poland">Polonia</option>
                        <option value="Portugal">Portogallo</option>
                        <option value="Romania">Romania</option>
                        <option value="Slovenia">Slovenia</option>
                        <option value="Slovakia">Slovacchia</option>
                        <option value="Finland">Finlandia</option>
                        <option value="Sweden">Svezia</option>
                        <option value="Iceland">Islanda</option>
                        <option value="Norway">Norvegia</option>
                        <option value="Switzerland">Svizzera</option>
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <!-- Paese B -->
                <div class="mb-3 select-wrapper">
                    <select class="form-select" id="country2" name="country2" required>
                        <option value="" disabled selected>Paese B</option>
                        <option value="European Union">Unione Europea</option>
                        <option value="Euro area">Euro Area</option>
                        <option value="Belgium">Belgio</option>
                        <option value="Bulgaria">Bulgaria</option>
                        <option value="Czechia">Repubblica Ceca</option>
                        <option value="Denmark">Danimarca</option>
                        <option value="Germany">Germania</option>
                        <option value="Estonia">Estonia</option>
                        <option value="Ireland">Irlanda</option>
                        <option value="Greece">Grecia</option>
                        <option value="Spain">Spagna</option>
                        <option value="France">Francia</option>
                        <option value="Croatia">Croazia</option>
                        <option value="Italy">Italia</option>
                        <option value="Cyprus">Cipro</option>
                        <option value="Latvia">Lettonia</option>
                        <option value="Lithuania">Lituania</option>
                        <option value="Luxembourg">Lussemburgo</option>
                        <option value="Hungary">Ungheria</option>
                        <option value="Malta">Malta</option>
                        <option value="Netherlands">Paesi Bassi</option>
                        <option value="Austria">Austria</option>
                        <option value="Poland">Polonia</option>
                        <option value="Portugal">Portogallo</option>
                        <option value="Romania">Romania</option>
                        <option value="Slovenia">Slovenia</option>
                        <option value="Slovakia">Slovacchia</option>
                        <option value="Finland">Finlandia</option>
                        <option value="Sweden">Svezia</option>
                        <option value="Iceland">Islanda</option>
                        <option value="Norway">Norvegia</option>
                        <option value="Switzerland">Svizzera</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="d-flex d-none w-100 gx-4 mb-4 step-content justify-content-center px-3 px-md-0" data-step="2">
            <div class="row align-items-end gap-3 justify-content-space-between">

                <div class="col-12 col-md-5 d-flex align-items-end gap-3 mb-4 mb-sm-0 mt-4 mt-sm-0">

                    <div class="min-w-fit-content mb-0 red-hn open-sans-regular pe-2">A partire da</div>

                    <div class="select-wrapper">
                        <select class="form-select" id="mese_step2" name="mese_step2" required="">
                            <option value="" disabled="" selected="">Mese</option>
                            <!-- var mesiMap -->
                            <?php

                            $mesiMap = [
                                "Gennaio" => 1,
                                "Febbraio" => 2,
                                "Marzo" => 3,
                                "Aprile" => 4,
                                "Maggio" => 5,
                                "Giugno" => 6,
                                "Luglio" => 7,
                                "Agosto" => 8,
                                "Settembre" => 9,
                                "Ottobre" => 10,
                                "Novembre" => 11,
                                "Dicembre" => 12,
                            ];

                            foreach (array_keys($mesiMap) as $mese) {
                                echo "<option value=\"$mese\">$mese</option>";
                            } ?>

                        </select>
                    </div>

                    <div class="select-wrapper">
                        <select class="form-select" id="anno_step2" name="anno_step2" required="">
                            <option value="" disabled="" selected="">Anno</option>
                            <option value="2020">2020</option>
                            <option value="2021">2021</option>
                            <option value="2022">2022</option>
                        </select>
                    </div>
                </div>
                <div class="col-12 col-md-5 d-flex align-items-end gap-3 mb-3 mb-sm-0">

                    <p class="min-w-fit-content mb-0 red-hn open-sans-regular pe-2">fino a</p>

                    <div class="select-wrapper">
                        <select class="form-select" id="mese_start_step2" name="mese_start_step2" required="">
                            <option value="" disabled="" selected="">Mese</option>

                            <!-- var mesiMap -->
                            <?php
                            foreach (array_keys($mesiMap) as $mese) {
                                echo "<option value=\"$mese\">$mese</option>";
                            } ?>

                        </select>
                    </div>

                    <div class="select-wrapper">
                        <select class="form-select" id="anno_start_step2" name="anno_start_step2" required="">
                            <option value="" disabled="" selected="">Anno</option>
                            <option value="2020">2020</option>
                            <option value="2021">2021</option>
                            <option value="2022">2022</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="d-flex d-none flex-column w-100 gx-4 mb-4 step-content justify-content-center" data-step="3">
            <div class="row container align-items-center mx-auto">
                <div class="col-12 col-md-3 mb-4 mb-md-0">
                    <div class="min-w-fit-content mb-0 red-hn open-sans-bold pe-2 justify-content-center text-center mt-4 mt-sm-0">Genere</div>
                </div>
                <div class="col-4 col-md-3 px-1 px-sm-2">
                    <div class="btn option-btn1riga px-4 py-2 open-sans-regular d-flex justify-content-center rounded-5 active" href="#" id="tutti" value="T">Tutti</div>
                </div>
                <div class="col-4 col-md-3 px-1 px-sm-2">
                    <div class="btn option-btn1riga px-4 py-2 open-sans-regular d-flex justify-content-center rounded-5" href="#" id="uomini" value="M"><img class="d-flex w-20px me-1 me-sm-2 filtro-hn" src="/frontend/assets/icons/mars.svg">Uomini</div>
                </div>
                <div class="col-4 col-md-3 px-1 px-sm-2">
                    <div class="btn option-btn1riga px-4 py-2 open-sans-regular d-flex justify-content-center rounded-5" href="#" id="donne" value="F"><img class="d-flex w-20px me-1 me-sm-2 filtro-hn" src="/frontend/assets/icons/venus.svg">Donne</div>
                </div>
            </div>
            <div class="row container align-items-center mt-4 mx-auto">
                <div class="col-12 col-md-3 my-4 my-md-0">
                    <div class="min-w-fit-content mb-0 red-hn open-sans-bold pe-2 justify-content-center text-center">Età (anni)</div>
                </div>
                <div class="col-4 col-md-3 px-1 px-sm-2">
                    <div class="btn option-btn2riga px-4 py-2 open-sans-regular d-flex justify-content-center rounded-5 active" href="#" id="age_all" value="TOTAL">Tutti</div>
                </div>
                <div class="col-4 col-md-3 px-1 px-sm-2">
                    <div class="btn option-btn2riga px-4 py-2 open-sans-regular d-flex justify-content-center rounded-5" href="#" id="age_25" value="Y_LT25">meno&nbsp;di&nbsp;25</div>
                </div>
                <div class="col-4 col-md-3 px-1 px-sm-2">
                    <div class="btn option-btn2riga px-4 py-2 open-sans-regular d-flex justify-content-center rounded-5" id="age_74" value="Y25-74" href="#">da&nbsp;25&nbsp;a&nbsp;74</div>
                </div>
            </div>
        </div>


        <!-- Messaggio di errore Step1 -->
        <div class="alert d-none open-sans-thin red-hn mb-0" id="errorMessage" role="alert">
            <span class="open-sans-bold mt-n2">AVVISO:</span> è necessario selezionare due paesi per procedere al confronto.
        </div>

        <!-- Messaggio di errore Step2 -->
        <div class="alert d-none open-sans-thin red-hn mb-0" id="errorMessage2" role="alert">
            <span class="open-sans-bold">AVVISO:</span> seleziona un periodo valido per procedere al confronto.
        </div>


        <!-- Avanti -->
        <a id="nextStepButton" class="btn-inactive btn wave-btn mb-5 mb-sm-0 mt-3 mt-sm-5 px-4 py-2 text-white open-sans-regular d-flex justify-content-space-between" href="#" style="width: 180px;"><span class="d-flex justify-content-space-between w-100" style="filter: brightness(0) invert(1);">Avanti <img class="d-flex rotate-next w-10px" src="/frontend/assets/icons/arrow.svg"></span></a>

        <!-- Avanti (finale)-->
        <!-- <a id="lastStepButton" type="submit" class="btn mb-5 mb-sm-0 mt-3 mt-sm-5 px-4 py-2 text-white open-sans-regular d-flex justify-content-space-between" href="#" style="width: 180px;"><span class="d-flex justify-content-space-between w-100" style="filter: brightness(0) invert(1);">Avanti <img class="d-flex rotate-next w-10px" src="/frontend/assets/icons/arrow.svg"></span></a> -->


    </form>
</div>

<script>
async function getUnemploymentData(paese, periodoStart, periodoEnd, sex, age) {
    try {
        const response = await fetch(`${API_BASE_URL}/unemployment-data`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                paese: paese,
                periodo_start: periodoStart,
                periodo_end: periodoEnd,
                sex: sex,
                age: age
            })
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Errore nella chiamata API:', error);
        throw error;
    }
}
</script>


<!-- metti questo script in fondo al body o dentro DOMContentLoaded -->
<script>
    // Utility: restituisce il testo dell'opzione selezionata
    function getSelectedText(selectEl) {
        if (!selectEl) return '';
        const idx = selectEl.selectedIndex;
        return (idx > -1 && selectEl.options[idx]) ? selectEl.options[idx].text.trim() : '';
    }

    // Aggiorna gli span .paese1 e .paese2
    function updatePaesi() {
        const sel1 = document.getElementById('country1');
        const sel2 = document.getElementById('country2');
        const messaggio = document.getElementById('messaggio_step3');

        // se i select non esistono, esci silenziosamente
        if (!sel1 || !sel2 || !messaggio) return false;

        const text1 = getSelectedText(sel1);
        const text2 = getSelectedText(sel2);

        // aggiorna tutti gli span (in caso ce ne siano più di uno)
        document.querySelectorAll('.paese1').forEach(el => el.textContent = text1);
        document.querySelectorAll('.paese2').forEach(el => el.textContent = text2);

        return true;
    }

    // hook: al click sul pulsante "Avanti"
    document.getElementById('nextStepButton')?.addEventListener('click', function(e) {
        e.preventDefault(); // evita navigazione di default
        const ok = updatePaesi();

        if (!ok) {
            // comportamento a scelta: mostra un messaggio di errore o evidenzia i select
            // qui un esempio semplice:
            if (!document.getElementById('country1').value) document.getElementById('country1').focus();
            else if (!document.getElementById('country2').value) document.getElementById('country2').focus();
            return;
        }

        // Se hai un sistema di wizard, qui puoi procedere allo step successivo.
        // Es: apri la sezione successiva, rimuovi la classe active, ecc.
        // Se non vuoi che il codice faccia altro, rimuovi o commenta la riga seguente.
        // goToStep(3); // esempio: funzione tua che cambia step
    });

    // Aggiorna in tempo reale quando l'utente modifica i select (utile se passi di tab)
    ['country1', 'country2'].forEach(id => {
        const sel = document.getElementById(id);
        if (sel) sel.addEventListener('change', updatePaesi);
    });

    // opzionale: prova ad aggiornare al caricamento della pagina (se i select sono pre-selezionati)
    document.addEventListener('DOMContentLoaded', updatePaesi);


    // Nuova
    (function() {
        // Mapper mesi italiano -> numero
        const MONTH_MAP = {
            'gennaio': '01',
            'febbraio': '02',
            'marzo': '03',
            'aprile': '04',
            'maggio': '05',
            'giugno': '06',
            'luglio': '07',
            'agosto': '08',
            'settembre': '09',
            'ottobre': '10',
            'novembre': '11',
            'dicembre': '12'
        };

        function normalize(s) {
            return s ? s.toString().trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '') : '';
        }

        function getSelectedTextSafe(sel) {
            if (!sel) return '';
            const i = sel.selectedIndex;
            return (i > -1 && sel.options[i]) ? sel.options[i].text.trim() : '';
        }

        function monthNumberFromSelect(sel) {
            if (!sel) return '';
            const v = (sel.value || '').toString().trim();
            if (/^\d{1,2}$/.test(v)) {
                const n = parseInt(v, 10);
                if (n >= 1 && n <= 12) return n < 10 ? '0' + n : '' + n;
            }
            const txt = normalize(getSelectedTextSafe(sel));
            if (MONTH_MAP[txt]) return MONTH_MAP[txt];
            const vtxt = normalize(v);
            if (MONTH_MAP[vtxt]) return MONTH_MAP[vtxt];
            return '';
        }

        function isYearSelect(sel) {
            if (!sel) return false;
            for (let i = 0; i < sel.options.length; i++) {
                if (/^\d{4}$/.test(sel.options[i].text.trim())) return true;
            }
            for (let i = 0; i < sel.options.length; i++) {
                if (/^\d{4}$/.test((sel.options[i].value || '').toString().trim())) return true;
            }
            return false;
        }

        // Funzione principale (esposta su window per compatibilità)
        window.updatePeriodo = function updatePeriodo() {
            try {
                const messaggio_periodo = document.getElementById('messaggio_step4');
                if (!messaggio_periodo) {
                    console.debug('updatePeriodo: messaggio_step4 non trovato');
                    return false;
                }

                const step2 = document.querySelector('.step-content[data-step="2"]');
                let startMonth = document.getElementById('mese_start_step2') || document.getElementById('mese_step2') || null;
                let startYear = document.getElementById('anno_start_step2') || document.getElementById('anno_step2') || null;
                let endMonth = document.getElementById('mese_end_step2') || document.getElementById('mese_start_step2') || document.getElementById('mese_step2') || null;
                let endYear = document.getElementById('anno_end_step2') || document.getElementById('anno_start_step2') || document.getElementById('anno_step2') || null;

                if (step2) {
                    const selects = Array.from(step2.querySelectorAll('select'));
                    if (selects.length >= 4) {
                        // Usa l'ordine DOM quando ci sono 4 select (evita ambiguità)
                        startMonth = selects[0];
                        startYear = selects[1];
                        endMonth = selects[2];
                        endYear = selects[3];
                        console.debug('updatePeriodo: mapping by DOM order (4 selects):', startMonth.id, startYear.id, endMonth.id, endYear.id);
                    } else {
                        console.debug('updatePeriodo: selects in step2 <4, using explicit id mapping or detection');
                        // Se meno di 4, proviamo a inferire con isYearSelect
                        if (selects.length > 0) {
                            // separa in anni e mesi
                            const months = selects.filter(s => !isYearSelect(s));
                            const years = selects.filter(s => isYearSelect(s));
                            if (months.length > 0 && !startMonth) startMonth = months[0];
                            if (months.length > 1 && !endMonth) endMonth = months[1];
                            if (years.length > 0 && !startYear) startYear = years[0];
                            if (years.length > 1 && !endYear) endYear = years[1];
                            console.debug('updatePeriodo: inferred selects:', months.map(s => s.id || s.name || s.tagName), years.map(s => s.id || s.name || s.tagName));
                        }
                    }
                } else {
                    console.debug('updatePeriodo: step2 non trovato, using explicit id mapping');
                }

                // se non abbiamo proprio nulla, esci
                if (!startMonth && !endMonth && !startYear && !endYear) {
                    console.debug('updatePeriodo: nessun select periodo trovato');
                    return false;
                }

                // ottieni i testi per .mese_*/.anno_*
                const textStartMonth = getSelectedTextSafe(startMonth) || '';
                const textEndMonth = getSelectedTextSafe(endMonth) || '';
                const textStartYear = getSelectedTextSafe(startYear) || '';
                const textEndYear = getSelectedTextSafe(endYear) || '';

                // aggiorna i vecchi span (se presenti)
                document.querySelectorAll('.anno_start').forEach(el => el.textContent = textStartYear);
                document.querySelectorAll('.anno_end').forEach(el => el.textContent = textEndYear);
                document.querySelectorAll('.mese_start').forEach(el => el.textContent = textStartMonth);
                document.querySelectorAll('.mese_end').forEach(el => el.textContent = textEndMonth);

                // costruisci stringhe di visualizzazione
                const mmStart = monthNumberFromSelect(startMonth);
                const mmEnd = monthNumberFromSelect(endMonth);

                const startDateStr = (mmStart && textStartYear) ?
                    `${textStartYear}-${String(mmStart).padStart(2,'0')}` :
                    ((textStartMonth && textStartYear) ?
                        `${textStartYear}-${textStartMonth}` :
                        'AAAA-MM');

                const endDateStr = (mmEnd && textEndYear) ?
                    `${textEndYear}-${String(mmEnd).padStart(2,'0')}` :
                    ((textEndMonth && textEndYear) ?
                        `${textEndYear}-${textEndMonth}` :
                        'AAAA-MM');


                // aggiorna i due span nel paragrafo
                document.querySelectorAll('.periodo_start').forEach(el => el.textContent = startDateStr);
                document.querySelectorAll('.periodo_end').forEach(el => el.textContent = endDateStr);

                console.debug('updatePeriodo: risultato', {
                    startDateStr,
                    endDateStr
                });
                return true;
            } catch (err) {
                console.error('updatePeriodo: errore', err);
                return false;
            }
        };

        // attach listeners ai select dentro step2 (evita doppie attaccature)
        function attachStep2Listeners() {
            const step2 = document.querySelector('.step-content[data-step="2"]');
            if (!step2) return;
            const selects = Array.from(step2.querySelectorAll('select'));
            selects.forEach(s => {
                if (!s.__updatePeriodoAttached) {
                    s.addEventListener('change', window.updatePeriodo);
                    s.__updatePeriodoAttached = true;
                }
            });
        }

        // MutationObserver per catturare select aggiunti dinamicamente
        function observeStep2() {
            const step2 = document.querySelector('.step-content[data-step="2"]');
            if (!step2) return;
            const mo = new MutationObserver(() => {
                attachStep2Listeners();
                // chiamala subito nel caso i valori siano preimpostati
                window.updatePeriodo();
            });
            mo.observe(step2, {
                childList: true,
                subtree: true
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            attachStep2Listeners();
            observeStep2();
            window.updatePeriodo(); // esegui subito per sincronizzare
        });

    })();

    // Mappa ID -> testo da mostrare
    const messaggi = {
        tutti: "I cittadini disoccupati",
        donne: "Le donne disoccupate",
        uomini: "Gli uomini disoccupati"
    };

    // Seleziona tutti i bottoni
    const bottoni = document.querySelectorAll(".option-btn1riga");
    const messaggio = document.getElementById("messaggio");

    bottoni.forEach(bottone => {
        bottone.addEventListener("click", () => {
            // aggiorna il testo
            messaggio.textContent = messaggi[bottone.id];

            // gestisci la classe "active"
            bottoni.forEach(btn => btn.classList.remove("active"));
            bottone.classList.add("active");
        });
    });

    // Mappa ID -> testo da mostrare
    const etaMessaggi = {
        age_all: "",
        age_25: "di età inferiore ai 25 anni e",
        age_74: "di età compresa tra i 25 e i 74 anni e"
    };

    const bottoniEta = document.querySelectorAll(".option-btn2riga");
    const eta = document.getElementById("eta");

    bottoniEta.forEach(bottone => {
        bottone.addEventListener("click", () => {
            // aggiorna il testo nello span
            eta.textContent = etaMessaggi[bottone.id];

            // gestisci la classe "active"
            bottoniEta.forEach(btn => btn.classList.remove("active"));
            bottone.classList.add("active");
        });
    });
</script>