// -----------------------------
// Variabili globali
// -----------------------------
let button, err1, err2;
let select1, select2;
let step2ListenersAttached = false;
const mesiMap = {
    "Gennaio": 0, "Febbraio": 1, "Marzo": 2
};

// -----------------------------
// Inizializzazione
// -----------------------------
document.addEventListener('DOMContentLoaded', () => {
    button = document.querySelector('.wave-btn');
    err1 = document.getElementById('errorMessage');
    err2 = document.getElementById('errorMessage2');
    select1 = document.getElementById('country1');
    select2 = document.getElementById('country2');

    if (!button) return;

    button.classList.add('btn-inactive');
    err1?.classList.add('d-none');
    err2?.classList.add('d-none');

    select1?.addEventListener('change', checkStep1);
    select2?.addEventListener('change', checkStep1);

    button.addEventListener('click', buttonClickHandler);
});

// -----------------------------
// STEP 1: controlli paesi
// -----------------------------
function checkStep1() {
    if (!isStepVisible(1)) return;
    const v1 = select1.value;
    const v2 = select2.value;

    if (v1 && v2 && v1 !== v2) {
        button.classList.remove('btn-inactive');
        err1?.classList.add('d-none');
    } else {
        button.classList.add('btn-inactive');
        if (v1 && v1 === v2) err1?.classList.remove('d-none');
        else err1?.classList.add('d-none');
    }
}

// -----------------------------
// STEP 2: controlli periodo
// -----------------------------
function attachStep2Listeners() {
    if (step2ListenersAttached) return;

    const meseStart = document.getElementById('mese_step2');
    const annoStart = document.getElementById('anno_step2');
    const meseEnd = document.getElementById('mese_start_step2');
    const annoEnd = document.getElementById('anno_start_step2');

    if (!meseStart || !annoStart || !meseEnd || !annoEnd) return;

    [meseStart, annoStart, meseEnd, annoEnd].forEach(el => el.addEventListener('change', checkStep2));
    step2ListenersAttached = true;

    checkStep2();
}

function checkStep2() {
    if (!isStepVisible(2)) return;

    const ms = document.getElementById('mese_step2')?.value;
    const ys = document.getElementById('anno_step2')?.value;
    const me = document.getElementById('mese_start_step2')?.value;
    const ye = document.getElementById('anno_start_step2')?.value;

    if (!ms || !ys || !me || !ye) {
        button.classList.add('btn-inactive');
        err2?.classList.add('d-none');
        return;
    }

    const startDate = new Date(parseInt(ys, 10), mesiMap[ms]);
    const endDate = new Date(parseInt(ye, 10), mesiMap[me]);

    if (endDate > startDate) {
        button.classList.remove('btn-inactive');
        err2?.classList.add('d-none');
    } else {
        button.classList.add('btn-inactive');
        err2?.classList.remove('d-none');
    }
}

// -----------------------------
// Click handler principale
// -----------------------------
function buttonClickHandler(e) {
    if (isStepVisible(1)) {
        if (button.classList.contains('btn-inactive')) {
            e.preventDefault();
            err1?.classList.remove('d-none');
            err2?.classList.add('d-none');
            return;
        }
        e.preventDefault();
        gotoStep(2);
        return;
    }

    if (isStepVisible(2)) {
        if (button.classList.contains('btn-inactive')) {
            e.preventDefault();
            err2?.classList.remove('d-none');
            err1?.classList.add('d-none');
            return;
        }
        e.preventDefault();
        gotoStep(3);
        return;
    }
}

// -----------------------------
// Funzione unica per step e progress bar
// -----------------------------
function gotoStep(stepNum) {
    // Nascondi tutti gli step
    document.querySelectorAll('.step-content').forEach(el => el.classList.add('d-none'));

    // Mostra solo lo step corrente
    const step = document.querySelector(`[data-step="${stepNum}"]`);
    if (step) step.classList.remove('d-none');

    // Aggiorna numero step
    const numeroStep = document.getElementById('numero_step');
    if (numeroStep) numeroStep.textContent = stepNum;

    // Aggiorna progress bar
    const pallini = ['primo', 'centro', 'terzo'];
    pallini.forEach((cls, index) => {
        const el = document.querySelector(`.${cls}`);
        if (!el) return;
        if (index < stepNum) {
            el.classList.add('bg-hn');
            el.classList.remove('bg-white');
        } else {
            el.classList.add('bg-white');
            el.classList.remove('bg-hn');
        }
    });

    // Attacca listener step2 se necessario
    if (stepNum === 2) {
        attachStep2Listeners();
        button.classList.add('btn-inactive');
    }

    // Step3: bottone attivo
    if (stepNum === 3) button.classList.remove('btn-inactive');

    // Nasconde alert
    err1?.classList.add('d-none');
    err2?.classList.add('d-none');
}

// -----------------------------
// Utility
// -----------------------------
function isStepVisible(stepNum) {
    const el = document.querySelector(`[data-step="${stepNum}"]`);
    return !!el && !el.classList.contains('d-none');
}

// Utility: restituisce il testo dell'opzione selezionata
function getSelectedText(selectEl) {
  if (!selectEl) return '';
  const idx = selectEl.selectedIndex;
  return (idx > -1 && selectEl.options[idx]) ? selectEl.options[idx].text.trim() : '';
}

// Utility: restituisce il testo dell'opzione selezionata
function getSelectedText(selectEl) {
  if (!selectEl) return '';
  const idx = selectEl.selectedIndex;
  return (idx > -1 && selectEl.options[idx]) ? selectEl.options[idx].text.trim() : '';
}
