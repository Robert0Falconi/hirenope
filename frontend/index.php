<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Prende i valori dal form
  $postData = [
    "country1" => $_POST["country1"] ?? "",
    "country2" => $_POST["country2"] ?? "",
    "start_year" => $_POST["start_year"] ?? "",
    "start_month" => $_POST["start_month"] ?? "",
    "end_year" => $_POST["end_year"] ?? "",
    "end_month" => $_POST["end_month"] ?? ""
  ];

  $url = "http://35.223.244.252:8001/unemployment-data";

  $options = [
    "http" => [
      "header" => "Content-type: application/x-www-form-urlencoded\r\n",
      "method" => "POST",
      "content" => http_build_query($postData)
    ]
  ];

  $context = stream_context_create($options);
  $response = file_get_contents($url, false, $context);

  if ($response === FALSE) {
    echo "Errore nella chiamata al backend Python";
  } else {
    $data = json_decode($response, true);
    echo "<pre>";
    print_r($data);
    echo "</pre>";
  }
}
?>


<!doctype html>
<html lang="it">

<head>
  <title>HireNope</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico" />

  <!-- Bootstrap CSS v5.3.2 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
  <link rel="stylesheet" href="/assets/css/style.css">

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

  <!-- JQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

  <!-- JavaScript -->
  <script src="/assets/js/inactive-btn.js" defer></script>
  <script src="/assets/js/form.js" defer></script>
  <script src="/assets/js/filtri.js" defer></script>

  <style>
    /* Loader overlay styling (minimal, can be moved to your main stylesheet) */
    #loader-overlay {
      background: rgba(255, 255, 255, 0.7);
      z-index: 2000;
    }
  </style>

</head>

<body>
  <div class="bg-sky py-xxl-3 py-md-5">
    <div class="w-100">
      <a href="/"><img src="/assets/img/HireNope_Logo.png" alt="HireNope Logo" class="logo"></a>
    </div>
    <div class="container d-flex justify-content-center" style="min-height: 70vh;">
      <div class="row justify-content-center position-relative">
        <!-- Array -->
        <?php include __DIR__ . '/array/array.php'; ?>
        <!-- Main -->
        <?php include __DIR__ . '/views/main.php'; ?>
      </div>
    </div>
  </div>

  <!-- Loader overlay (Bootstrap spinner) -->
  <div id="loader-overlay" class="d-none position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" aria-hidden="true">
    <div class="text-center">
      <div class="spinner-border" role="status" aria-hidden="true">
        <span class="h4 visually-hidden red-hn open-sans-bold px-5">Caricamento...</span>
      </div>
      <div class="h4 mt-2 red-hn open-sans-bold px-5">Sto prendendo i dati da <span class="red-hn-accent">Eurostat</span>...</div>
    </div>
  </div>

  <footer>
    <div class="bg-hn w-100 p-4">
      <p class="text-white text-center mb-0 text-mobile-small">©2025 | HireNope - Let’s check the unopportunity.</p>
    </div>
  </footer>
  <!-- Bootstrap JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
    crossorigin="anonymous"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const form = document.querySelector('form[action="/get-unemployment-rate"]');
      const loader = document.getElementById('loader-overlay');

      const mesiMap = {
        "Gennaio": 1,
        "Febbraio": 2,
        "Marzo": 3,
        "Aprile": 4,
        "Maggio": 5,
        "Giugno": 6,
        "Luglio": 7,
        "Agosto": 8,
        "Settembre": 9,
        "Ottobre": 10,
        "Novembre": 11,
        "Dicembre": 12
      };

      function getActiveValue(ids) {
        for (const id of ids) {
          const el = document.getElementById(id);
          if (el && el.classList.contains("active")) {
            return el.getAttribute("value") || el.textContent.trim();
          }
        }
        return "";
      }

      function pad2(n) {
        n = parseInt(n, 10);
        return isNaN(n) ? "" : (n < 10 ? "0" + n : "" + n);
      }

      function setFormDisabled(state) {
        if (!form) return;
        form.querySelectorAll('input, button, select, textarea').forEach(el => {
          el.disabled = state;
        });
      }

      // Helper to show/hide loader
      function showLoader() {
        if (loader) {
          loader.classList.remove('d-none');
          loader.setAttribute('aria-hidden', 'false');
        }
      }
      function hideLoader() {
        if (loader) {
          loader.classList.add('d-none');
          loader.setAttribute('aria-hidden', 'true');
        }
      }

      // === Fetch submit handler ===
      form && form.addEventListener("submit", async function(e) {
        e.preventDefault();

        // Paesi
        const paeseA = document.getElementById("country1").value;
        const paeseB = document.getElementById("country2").value;

        // Periodi
        const start_month_name = document.getElementById("mese_step2").value;
        const start_year = document.getElementById("anno_step2").value;
        const end_month_name = document.getElementById("mese_start_step2").value;
        const end_year = document.getElementById("anno_start_step2").value;

        const start_month_num = mesiMap[start_month_name] || parseInt(start_month_name);
        const end_month_num = mesiMap[end_month_name] || parseInt(end_month_name);

        const periodo_start = `${start_year}-${pad2(start_month_num)}`;
        const periodo_end = `${end_year}-${pad2(end_month_num)}`;

        // Filtri
        const sex = getActiveValue(["tutti", "uomini", "donne"]);
        const age = getActiveValue(["age_all", "age_25", "age_74"]);

        // Payload
        const payload = {
          country1: paeseA,
          country2: paeseB,
          periodo_start,
          periodo_end,
          sex,
          age
        };

        try {
          // Mostra loader e disabilita il form
          showLoader();
          setFormDisabled(true);

          const url = "http://35.223.244.252:8001/unemployment-data";
          console.log("🌐 Chiamata fetch a:", url);

          const resp = await fetch(url, {
            method: "POST",
            headers: {
              "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
          });
          console.log("➡️ Payload pronto da inviare a FastAPI:", payload);

          console.log("📡 Risposta fetch:", resp.status, resp.statusText);

          if (!resp.ok) {
            const err = await resp.json().catch(() => ({}));
            console.error("❌ Errore dal backend:", err);
            alert("Errore server: " + (err.detail || resp.statusText));
            return;
          }

          const data = await resp.json();
          console.log("✅ Dati ricevuti dal backend:", data);

          // === UI update ===
          document.querySelector("#messaggio_step3")?.classList.add("d-none");
          document.querySelector("#messaggio_step4")?.classList.remove("d-none");
          document.getElementById("messaggio_iniziale")?.classList.add("d-none");

          document.querySelectorAll(".periodo_start").forEach(n => n.textContent = periodo_start);
          document.querySelectorAll(".periodo_end").forEach(n => n.textContent = periodo_end);

          // Filtra i dati per ciascun paese
          const datiPaeseA = (data.data || []).filter(d => d.country === paeseA);
          const datiPaeseB = (data.data || []).filter(d => d.country === paeseB);

          // Prendi l'ultimo valore per ciascun paese
          const ultimoPaeseA = datiPaeseA.slice(-1)[0];
          const ultimoPaeseB = datiPaeseB.slice(-1)[0];

          function calcolaMedia(arr) {
            if (!arr.length) return "-";
            const somma = arr.reduce((acc, d) => acc + Number(d.obs_value), 0);
            return (somma / arr.length).toFixed(1);
          }

          const mediaA = calcolaMedia(datiPaeseA);
          const mediaB = calcolaMedia(datiPaeseB);

          // Calcola la media per l'Unione Europea
          const datiEU = (data.data || []).filter(d => d.country === "European Union - 27 countries (from 2020)");
          const mediaEU = calcolaMedia(datiEU);

          // Aggiorna la UI
          const elA = document.querySelector(".display-1.paeseA");
          if (elA) elA.textContent = `${mediaA}`;

          const elB = document.querySelector(".display-1.paeseB");
          if (elB) elB.textContent = `${mediaB}`;

          // Mostra la media per ciascun paese
          const meanElA = document.querySelector(".media-paeseA");
          if (meanElA) meanElA.innerHTML = `<span class="red-hn-accent">Media</span> ${paeseA}: <span class="red-hn-accent pe-1">${mediaA}</span>%`;

          const meanElB = document.querySelector(".media-paeseB");
          if (meanElB) meanElB.innerHTML = `<span class="red-hn-accent">Media</span> ${paeseB}: <span class="red-hn-accent pe-1">${mediaB}</span>%`;


          // Mostra la media dell'Unione Europea
          const meanElEU = document.querySelector(".mediaEU");
          if (meanElEU) meanElEU.textContent = mediaEU !== "-" ? `${mediaEU}` : "-";


        } catch (err) {
          console.error("⚠️ Errore nella fetch:", err);
          alert("Errore nella richiesta: " + err.message);
        } finally {
          // Nascondi loader e riabilita il form indipendentemente dall'esito
          hideLoader();
          setFormDisabled(false);
        }
      });
      //

      // Submit anche da "Avanti"
      const nextBtn = document.getElementById("nextStepButton");
      if (nextBtn) nextBtn.addEventListener("click", function(e) {
        e.preventDefault();

        // Verifica lo step attivo
        const step2 = document.querySelector("#messaggio_step2");
        const step3 = document.querySelector("#messaggio_step3");

        // Se sei nello step 2, mostra solo lo step 3
        if (step2 && !step2.classList.contains("d-none")) {
          step2.classList.add("d-none");
          step3.classList.remove("d-none");
          return; // NON inviare il form!
        }

        // Se sei nello step 3, invia il form (mostrerà lo step 4 dopo la fetch)
        if (step3 && !step3.classList.contains("d-none")) {
          form.requestSubmit();
        }
      });
    });
  </script>

</body>

</html>