// -----------------------------
// Inizializzazione
// -----------------------------
document.addEventListener("DOMContentLoaded", () => {
  button = document.querySelector(".wave-btn");
  err1 = document.getElementById("errorMessage");
  err2 = document.getElementById("errorMessage2");
  select1 = document.getElementById("country1");
  select2 = document.getElementById("country2");

  if (!button) return;

  button.classList.add("btn-inactive");
  err1?.classList.add("d-none");
  err2?.classList.add("d-none");

  select1?.addEventListener("change", checkStep1);
  select2?.addEventListener("change", checkStep1);

  button.addEventListener("click", buttonClickHandler);
});

// -----------------------------
// STEP 1: controlli paesi
// -----------------------------
function checkStep1() {
  if (!isStepVisible(1)) return;
  const v1 = select1.value;
  const v2 = select2.value;

  if (v1 && v2 && v1 !== v2) {
    button.classList.remove("btn-inactive");
    err1?.classList.add("d-none");
  } else {
    button.classList.add("btn-inactive");
    if (v1 && v1 === v2) err1?.classList.remove("d-none");
    else err1?.classList.add("d-none");
  }
}

// -----------------------------
// STEP 2: controlli periodo
// -----------------------------
function attachStep2Listeners() {
  if (step2ListenersAttached) return;

  const meseStart = document.getElementById("mese_step2");
  const annoStart = document.getElementById("anno_step2");
  const meseEnd = document.getElementById("mese_start_step2");
  const annoEnd = document.getElementById("anno_start_step2");

  if (!meseStart || !annoStart || !meseEnd || !annoEnd) return;

  [meseStart, annoStart, meseEnd, annoEnd].forEach((el) =>
    el.addEventListener("change", checkStep2)
  );
  step2ListenersAttached = true;

  checkStep2();
}

function checkStep2() {
  if (!isStepVisible(2)) return;

  const ms = document.getElementById("mese_step2")?.value;
  const ys = document.getElementById("anno_step2")?.value;
  const me = document.getElementById("mese_start_step2")?.value;
  const ye = document.getElementById("anno_start_step2")?.value;

  if (!ms || !ys || !me || !ye) {
    button.classList.add("btn-inactive");
    err2?.classList.add("d-none");
    return;
  }

  const startDate = new Date(parseInt(ys, 10), mesiMap[ms]);
  const endDate = new Date(parseInt(ye, 10), mesiMap[me]);

  if (endDate > startDate) {
    button.classList.remove("btn-inactive");
    err2?.classList.add("d-none");
  } else {
    button.classList.add("btn-inactive");
    err2?.classList.remove("d-none");
  }
}

// -----------------------------
// Click handler principale
// -----------------------------
function buttonClickHandler(e) {
  if (isStepVisible(1)) {
    if (button.classList.contains("btn-inactive")) {
      e.preventDefault();
      err1?.classList.remove("d-none");
      err2?.classList.add("d-none");
      return;
    }
    e.preventDefault();
    gotoStep(2);
    return;
  }

  if (isStepVisible(2)) {
    if (button.classList.contains("btn-inactive")) {
      e.preventDefault();
      err2?.classList.remove("d-none");
      err1?.classList.add("d-none");
      return;
    }
    e.preventDefault();
    gotoStep(3);
    return;
  }

  if (isStepVisible(3)) {
    // There is no validation logic for step 3. The button is always active.
    // Therefore, it will always proceed to the next step.
    e.preventDefault();
    gotoStep(4);
    return;
  }

  if (isStepVisible(4)) {
    // When on step 4, the button should submit the form.
    // The previous logic to hide the button and step indicator should happen here.
    // We don't need a preventDefault, as we want the form to submit.
    return;
  }
}

// -----------------------------
// Funzione unica per step e progress bar corretta
// -----------------------------
function gotoStep(stepNum) {
  // Nascondi tutti gli step
  document
    .querySelectorAll(".step-content")
    .forEach((el) => el.classList.add("d-none"));

  // Mostra solo lo step corrente
  const step = document.querySelector(`[data-step="${stepNum}"]`);
  if (step) step.classList.remove("d-none");

  // Aggiorna numero step
  const numeroStep = document.getElementById("numero_step");
  if (numeroStep) numeroStep.textContent = stepNum;

  // Aggiorna progress bar
  const pallini = ["primo", "centro", "terzo"];
  pallini.forEach((cls, index) => {
    const el = document.querySelector(`.${cls}`);
    if (!el) return;
    if (index < stepNum) {
      el.classList.add("bg-hn");
      el.classList.remove("bg-white");
    } else {
      el.classList.add("bg-white");
      el.classList.remove("bg-hn");
    }
  });

  // Attacca listener step2 se necessario
  if (stepNum === 2) {
    attachStep2Listeners();
    button.classList.add("btn-inactive");
  }

  // Step3: bottone attivo
  if (stepNum === 3) button.classList.remove("btn-inactive");

  // Step4: Nasconde il pulsante e l'indicatore dello step
  if (stepNum === 4) {
    document.getElementById("stepIndicator")?.classList.add("d-none");
    document.querySelector(".wave-btn")?.classList.add("d-none");
  } else {
    // Assicurati che siano visibili per gli altri step
    document.getElementById("stepIndicator")?.classList.remove("d-none");
    document.querySelector(".wave-btn")?.classList.remove("d-none");
  }
    // --- Mostra il messaggio dello step ---
    document.getElementById("messaggio_iniziale")?.classList.add("d-none");
    document.getElementById("messaggio_step2")?.classList.add("d-none");
    document.getElementById("messaggio_step3")?.classList.add("d-none");
    document.getElementById("messaggio_step4")?.classList.add("d-none");
    
  if (stepNum === 1)
    document.getElementById("messaggio_iniziale")?.classList.remove("d-none");
    if (stepNum === 2)
    document.getElementById("messaggio_step2")?.classList.remove("d-none");
    if (stepNum === 3)
    document.getElementById("messaggio_step3")?.classList.remove("d-none");
    if (stepNum === 4)
    document.getElementById("messaggio_step4")?.classList.remove("d-none");
}

function isStepVisible(stepNum) {
  const step = document.querySelector(`[data-step="${stepNum}"]`);
  return step && !step.classList.contains("d-none");
}

// -----------------------------
// Funzioni obsolete (mantenute per compatibilità)
// -----------------------------
function gotoStep2() {
    document.querySelector('[data-step="1"]')?.classList.add('d-none');
    const step2 = document.querySelector('[data-step="2"]');
    if (step2) step2.classList.remove('d-none');
    
    button.classList.add('btn-inactive');
    err1?.classList.add('d-none');
    err2?.classList.add('d-none');

    // Aggiorna numero step
    document.getElementById('numero_step').textContent = "2";

    // Progress bar
    document.querySelector('.progress-bar .centro')?.classList.replace('bg-white', 'bg-hn');

    // Attacca listener step2
    attachStep2Listeners();

    // --- Mostra il messaggio dello step ---
    document.getElementById('messaggio_iniziale')?.classList.add('d-none');
    document.getElementById('messaggio_step2')?.classList.remove('d-none');
    document.getElementById('messaggio_step3')?.classList.add('d-none');
}

function gotoStep3() {
    document.querySelector('[data-step="2"]')?.classList.add('d-none');
    const step3 = document.querySelector('[data-step="3"]');
    if (step3) step3.classList.remove('d-none');

    err2?.classList.add('d-none');

    // Aggiorna numero step
    document.getElementById('numero_step').textContent = "3";

    // Progress bar
    document.querySelector('.progress-bar .centro')?.classList.replace('bg-white', 'bg-hn');
    document.querySelector('.progress-bar .terzo')?.classList.replace('bg-white', 'bg-hn');

    // --- Mostra il messaggio dello step ---
    document.getElementById('messaggio_iniziale')?.classList.add('d-none');
    document.getElementById('messaggio_step2')?.classList.add('d-none');
    document.getElementById('messaggio_step3')?.classList.remove('d-none');
}   