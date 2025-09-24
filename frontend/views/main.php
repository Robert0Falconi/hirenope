<div class="container d-flex flex-column align-items-center justify-content-center">
    <!-- ProgressBar -->
    <div class="d-block mx-auto">
        <p class="text-center open-sans-bold mb-4 pb-2 red-hn">Step 1 di 3</p>
    </div>
    <div class="progress-bar-container mb-5">
        <div class="progress-bar position-relative overflow-visible">

            <!-- Primo pallino -->
            <div class="position-absolute translate-middle-y bg-hn border-red-hn rounded-5 w-30px h-30px bottom-50perc" style="left: -5px; z-index: 2;"></div>
            <!-- Secondo pallino -->
            <div class="position-absolute translate-middle-y bg-white border-red-hn rounded-5 w-30px h-30px bottom-50perc centro" style="z-index: 2;"></div>
            <!-- Terzo pallino -->
            <div class="position-absolute translate-middle-y bg-white border-red-hn rounded-5 w-30px h-30px bottom-50perc" style="right: -5px; z-index: 2;"></div>
            <div class="progress-fill w-100 position-absolute" id="progressFill" style="
    bottom: -2%; z-index: 1;"></div>
        </div>
    </div>


    <!-- Messaggio iniziale -->
    <h1 class="text-center open-sans-bold red-hn mt-md-5">Seleziona due Paesi per ottenere
        il <span class="red-hn-accent">tasso di disoccupazione</span> in %:</h1>
</div>
<div class="container">


    <form action="/get-unemployment-rate" method="POST" class="d-flex flex-column align-items-center">

        <div class="row w-100 gx-4 mb-4">

            <div class="col-12 col-md-6">
                <!-- Paese A -->
                <div class="mb-3 select-wrapper">

                    <select class="form-select" id="country1" name="country1" required>
                        <option value="" disabled selected>Paese A</option>
                        <option value="Italy">Italy</option>
                        <option value="Germany">Germany</option>
                        <option value="France">France</option>
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <!-- Paese B -->
                <div class="mb-3 select-wrapper">

                    <select class="form-select" id="country2" name="country2" required>
                        <option value="" disabled selected>Paese A</option>
                        <option value="Italy">Italy</option>
                        <option value="Germany">Germany</option>
                        <option value="France">France</option>
                    </select>
                </div>
            </div>
        </div>


        <!-- Messaggio di errore -->
        <div class="alert d-none open-sans-thin red-hn mb-0" id="errorMessage" role="alert">
            <span class="open-sans-bold">AVVISO:</span> è necessario selezionare due paesi per procedere al confronto.
        </div>


        <!-- Avanti -->
        <a class="btn-inactive btn wave-btn mt-5 px-4 py-2 text-white open-sans-regular d-flex justify-content-space-between" href="#" style="width: 180px;"><span class="d-flex justify-content-space-between w-100" style="filter: brightness(0) invert(1);">Avanti <img class="d-flex rotate-next w-10px" src="/frontend/assets/icons/arrow.svg"></span></a>



    </form>

</div>