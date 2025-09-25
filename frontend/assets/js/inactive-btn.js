// inactive-btn.js

// Variabili globali file-scope
var button;
var err1;
var err2;
var select1;
var select2;
var step2ListenersAttached = false;

// Mappa mesi per new Date (0-11)
var mesiMap = {
    "Gennaio": 0, "Febbraio": 1, "Marzo": 2, "Aprile": 3,
    "Maggio": 4, "Giugno": 5, "Luglio": 6, "Agosto": 7,
    "Settembre": 8, "Ottobre": 9, "Novembre": 10, "Dicembre": 11
};

// -----------------------------
// Inizializzazione
// -----------------------------
function domContentLoadedHandler() {
    init();
}

function init() {
    // elementi principali
    button = document.querySelector('.wave-btn');
    err1 = document.getElementById('errorMessage');
    err2 = document.getElementById('errorMessage2');
    select1 = document.getElementById('country1');
    select2 = document.getElementById('country2');

    if (!button) {
        // niente da fare
        return;
    }

    // stato iniziale
    button.classList.add('btn-inactive');
    if (err1) err1.classList.add('d-none');
    if (err2) err2.classList.add('d-none');

    // step1: attach listeners (solo qui, eseguiti subito)
    if (select1) select1.addEventListener('change', checkSelections);
    if (select2) select2.addEventListener('change', checkSelections);

    // bottone click (unico handler)
    button.addEventListener('click', buttonClickHandler);
}

// -----------------------------
// Utility: verifica visibilità step
// -----------------------------
function isStepVisible(stepNum) {
    var el = document.querySelector('[data-step="' + stepNum + '"]');
    return !!el && !el.classList.contains('d-none');
}

// -----------------------------
// STEP1: controlli selezione paesi
// -----------------------------
function checkSelections() {
    // esegui solo se siamo nello step1
    if (!isStepVisible(1)) return;
    if (!select1 || !select2 || !button) return;

    var v1 = select1.value;
    var v2 = select2.value;

    if (v1 !== "" && v2 !== "" && v1 !== v2) {
        button.classList.remove('btn-inactive');
        if (err1) err1.classList.add('d-none');
    } else {
        button.classList.add('btn-inactive');
        if (v1 !== "" && v1 === v2) {
            if (err1) err1.classList.remove('d-none');
        } else {
            if (err1) err1.classList.add('d-none');
        }
    }
}

// -----------------------------
// STEP2: controllo periodo
// NOTE: per robustezza rileggiamo i select dentro attach/controllo
// -----------------------------
function attachStep2Listeners() {
    // attacca i listener per step2 solo una volta
    if (step2ListenersAttached) return;

    var meseStart = document.getElementById('mese_step2');
    var annoStart = document.getElementById('anno_step2');
    var meseEnd   = document.getElementById('mese_start_step2');
    var annoEnd   = document.getElementById('anno_start_step2');

    if (!meseStart || !annoStart || !meseEnd || !annoEnd) {
        // se mancano elementi, non attaccare ora (verrà chiamato di nuovo in gotoStep2)
        return;
    }

    meseStart.addEventListener('change', checkPeriodo);
    annoStart.addEventListener('change', checkPeriodo);
    meseEnd.addEventListener('change', checkPeriodo);
    annoEnd.addEventListener('change', checkPeriodo);

    step2ListenersAttached = true;

    // esegui un primo controllo per impostare lo stato del bottone
    checkPeriodo();
}

function checkPeriodo() {
    // esegui solo se siamo nello step2
    if (!isStepVisible(2)) return;
    if (!button) return;

    var meseStart = document.getElementById('mese_step2');
    var annoStart = document.getElementById('anno_step2');
    var meseEnd   = document.getElementById('mese_start_step2');
    var annoEnd   = document.getElementById('anno_start_step2');

    // se i select non sono presenti -> disabilita bottone
    if (!meseStart || !annoStart || !meseEnd || !annoEnd) {
        button.classList.add('btn-inactive');
        return;
    }

    var ms = meseStart.value;
    var ys = annoStart.value;
    var me = meseEnd.value;
    var ye = annoEnd.value;

    // se manca un valore -> disabilita (alert non mostrato live; verrà mostrato al click)
    if (ms === "" || ys === "" || me === "" || ye === "") {
        button.classList.add('btn-inactive');
        // nascondo alert live per non confondere (mostriamo alert solo al click)
        if (err2) err2.classList.add('d-none');
        return;
    }

    // costruisci date (attenzione mesi 0-11)
    var startDate = new Date(parseInt(ys, 10), mesiMap[ms]);
    var endDate = new Date(parseInt(ye, 10), mesiMap[me]);

    if (endDate > startDate) {
        button.classList.remove('btn-inactive');
        if (err2) err2.classList.add('d-none');
    } else {
        button.classList.add('btn-inactive');
        // non mostrare alert live se preferisci; qui lo mostriamo per dare feedback immediato
        if (err2) err2.classList.remove('d-none');
    }
}

// -----------------------------
// Click handler principale (funzione dichiarata)
// -----------------------------
function buttonClickHandler(event) {
    // Step1 attivo
    if (isStepVisible(1)) {
        if (button.classList.contains('btn-inactive')) {
            event.preventDefault();
            if (err1) {
                err1.classList.remove('d-none'); // mostra solo err1
            }
            if (err2) {
                err2.classList.add('d-none');
            }
            return;
        }
        event.preventDefault();
        gotoStep2();
        return;
    }

    // Step2 attivo
    if (isStepVisible(2)) {
        if (button.classList.contains('btn-inactive')) {
            event.preventDefault();
            if (err2) {
                err2.classList.remove('d-none'); // mostra solo err2
            }
            if (err1) {
                err1.classList.add('d-none');
            }
            return;
        }
        event.preventDefault();
        gotoStep3();
        return;
    }

    // altri step: lascia comportamento default (o aggiungi logica)
}

// -----------------------------
// Navigazione dichiarata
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

function gotoStep4() {
    document.querySelector('[data-step="3"]')?.classList.add('d-none');
    const step4 = document.querySelector('[data-step="4"]');
    if (step4) step4.classList.remove('d-none');

    err2?.classList.add('d-none');

    // Nasconde numero step
    document.getElementById('stepIndicator')?.classList.add('d-none');

    // Nasconde Avanti
    document.querySelector('.wave-btn')?.classList.add('d-none');

    // --- Mostra il messaggio dello step ---
    document.getElementById('messaggio_step3')?.classList.add('d-none');
    document.getElementById('messaggio_step4')?.classList.remove('d-none');
}


// -----------------------------
// Avvio
// -----------------------------
document.addEventListener('DOMContentLoaded', domContentLoadedHandler);
