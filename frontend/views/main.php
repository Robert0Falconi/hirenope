<div class="container-max-850px d-flex flex-column align-items-center justify-content-center">
    <!-- ProgressBar -->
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


    <!-- Messaggio iniziale -->
    <h1 class="h1 text-center open-sans-bold red-hn mt-md-5" id="messaggio_iniziale">Seleziona due Paesi per ottenere
        il <span class="red-hn-accent">tasso di disoccupazione</span> in %:</h1>

    <!-- Messaggio step2 -->
    <h2 class="h1 text-center open-sans-bold red-hn mt-md-5 d-none" id="messaggio_step2">In relazione a quale periodo vuoi il confronto tra <span class="red-hn-accent">Paese1</span> e <span class="red-hn-accent">Paese2?</span></h2>

    <!-- Messaggio step3 -->
    <h2 class="h1 text-center open-sans-bold red-hn mt-md-5 d-none" id="messaggio_step3">Vuoi applicare dei filtri per il confronto tra Italia <span class="red-hn-accent">Paese1</span> e <span class="red-hn-accent">Paese2?</span></h2>

</div>
<div class="container-max-850px">
    <form action="/get-unemployment-rate" method="POST" class="d-flex flex-column align-items-center">

        <div class="row w-100 gx-4 mb-4 step-content active" data-step="1">

            <div class="col-12 col-md-6">
                <!-- Paese A -->
                <?php
                $command = escapeshellcmd("/percorso/assoluto/venv/bin/python3 /percorso/assoluto/hirenope/backend/logica_raccolta.py");
                $output = shell_exec($command);
                $countries = json_decode($output, true);

                $selectedCountry = $_POST['country1'] ?? '';
                ?>
                <select class="form-select" id="country1" name="country1" required>
                    <option value="" disabled <?= ($selectedCountry === '') ? 'selected' : '' ?>>Seleziona Paese</option>
                    <?php foreach ($countries as $code => $name): ?>
                        <option value="<?= htmlspecialchars($code) ?>" <?= ($selectedCountry === $code) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-6">
                <!-- Paese B -->
                <div class="mb-3 select-wrapper">

                    <select class="form-select" id="country2" name="country2" required>
                        <option value="" disabled selected>Paese B</option>
                        <option value="Italy">Italy</option>
                        <option value="Germany">Germany</option>
                        <option value="France">France</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="d-flex d-none w-100 gx-4 mb-4 step-content justify-content-center" data-step="2">



            <div class="d-flex align-items-end gap-3">

                <div class="min-w-fit-content mb-0 red-hn open-sans-regular pe-2">A partire da</div>

                <div class="select-wrapper">
                    <select class="form-select" id="mese_step2" name="mese_step2" required>
                        <option value="" disabled selected>Mese</option>
                        <option value="Gennaio">Gennaio</option>
                        <option value="Febbraio">Febbraio</option>
                        <option value="Marzo">Marzo</option>
                    </select>
                </div>

                <div class="select-wrapper">
                    <select class="form-select" id="anno_step2" name="anno_step2" required>
                        <option value="" disabled selected>Anno</option>
                        <option value="2020">2020</option>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                    </select>
                </div>

                <p class="min-w-fit-content mb-0 red-hn open-sans-regular px-4">fino a</p>

                <div class="select-wrapper">
                    <select class="form-select" id="mese_start_step2" name="mese_start_step2" required>
                        <option value="" disabled selected>Mese</option>
                        <option value="Gennaio">Gennaio</option>
                        <option value="Febbraio">Febbraio</option>
                        <option value="Marzo">Marzo</option>
                    </select>
                </div>

                <div class="select-wrapper">
                    <select class="form-select" id="anno_start_step2" name="anno_start_step2" required>
                        <option value="" disabled selected>Anno</option>
                        <option value="2020">2020</option>
                        <option value="2021">2021</option>
                        <option value="2022">2022</option>
                    </select>
                </div>

            </div>



        </div>

        <div class="d-flex d-none w-100 gx-4 mb-4 step-content justify-content-center" data-step="3">



            <div class="d-flex align-items-end gap-3">

                <div class="min-w-fit-content mb-0 red-hn open-sans-regular pe-2">step 3</div>

            </div>



        </div>

        <!-- Messaggio di errore Step1 -->
        <div class="alert d-none open-sans-thin red-hn mb-0" id="errorMessage" role="alert">
            <span class="open-sans-bold">AVVISO:</span> è necessario selezionare due paesi per procedere al confronto.
        </div>

        <!-- Messaggio di errore Step2 -->
        <div class="alert d-none open-sans-thin red-hn mb-0" id="errorMessage2" role="alert">
            <span class="open-sans-bold">AVVISO:</span> seleziona un periodo valido per procedere al confronto.
        </div>


        <!-- Avanti -->
        <a class="btn-inactive btn wave-btn mt-5 px-4 py-2 text-white open-sans-regular d-flex justify-content-space-between" href="#" style="width: 180px;"><span class="d-flex justify-content-space-between w-100" style="filter: brightness(0) invert(1);">Avanti <img class="d-flex rotate-next w-10px" src="/frontend/assets/icons/arrow.svg"></span></a>




    </form>
</div>