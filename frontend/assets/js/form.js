// -----------------------------
// Variabili globali
// -----------------------------
let button, err1, err2;
let select1, select2;
let step2ListenersAttached = false;

// mappa mesi per Date
const mesiMap = {
    "Gennaio": 0, "Febbraio": 1, "Marzo": 2, "Aprile": 3,
    "Maggio": 4, "Giugno": 5, "Luglio": 6, "Agosto": 7,
    "Settembre": 8, "Ottobre": 9, "Novembre": 10, "Dicembre": 11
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

    // stato iniziale
    button.classList.add('btn-inactive');
    err1?.classList.add('d-none');
    err2?.classList.add('d-none');

    // step1: attach listener
    select1?.addEventListener('change', checkStep1);
    select2?.addEventListener('change', checkStep1);

    // bottone click
    button.addEventListener('click', buttonClickHandler);
});

// -----------------------------
// Controllo step1
// -----------------------------
function checkStep1() {
    if (!isStepVisible(1)) return;
    if (!select1 || !select2 || !button) return;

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
// Controllo step2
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
    const meseStart = document.getElementById('mese_step2');
    const annoStart = document.getElementById('anno_step2');
    const meseEnd = document.getElementById('mese_start_step2');
    const annoEnd = document.getElementById('anno_start_step2');

    if (!meseStart || !annoStart || !meseEnd || !annoEnd) return button.classList.add('btn-inactive');

    const ms = meseStart.value;
    const ys = annoStart.value;
    const me = meseEnd.value;
    const ye = annoEnd.value;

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
        gotoStep2();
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
        gotoStep3();
        return;
    }
}

// -----------------------------
// Navigazione step
// -----------------------------
function gotoStep2() {
    document.querySelector('[data-step="1"]')?.classList.add('d-none');
    const step2 = document.querySelector('[data-step="2"]');
    if (step2) {
        step2.classList.remove('d-none');
        step2.classList.add('d-flex');
    }
    button.classList.add('btn-inactive');
    err1?.classList.add('d-none');
    err2?.classList.add('d-none');

    // progress bar
    document.querySelector('.progress-bar .centro')?.classList.replace('bg-white', 'bg-hn');

    attachStep2Listeners();
}

function gotoStep3() {
    document.querySelector('[data-step="2"]')?.classList.add('d-none');
    document.querySelector('[data-step="3"]')?.classList.remove('d-none');
    err2?.classList.add('d-none');

    // aggiorna progress bar terzo pallino (aggiungi classe .terzo al markup)
    document.querySelector('.progress-bar .terzo')?.classList.replace('bg-white', 'bg-hn');
}

// -----------------------------
// Utility
// -----------------------------
function isStepVisible(stepNum) {
    const el = document.querySelector(`[data-step="${stepNum}"]`);
    return !!el && !el.classList.contains('d-none');
}
