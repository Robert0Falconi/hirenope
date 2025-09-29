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

    $url = "http://127.0.0.1:5001/get-unemployment-rate";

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
    <link rel="icon" type="image/x-icon" href="/frontend/assets/img/favicon.ico" />

    <!-- Bootstrap CSS v5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="/frontend/assets/css/style.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- JavaScript -->
    <script src="/frontend/assets/js/inactive-btn.js" defer></script>
    <script src="/frontend/assets/js/form.js" defer></script>
    <script src="/frontend/assets/js/filtri.js" defer></script>

</head>

<body>
    <div class="bg-sky py-xxl-3 py-md-5">
        <div class="w-100">
            <a href="/frontend/index.php"><img src="/frontend/assets/img/HireNope_Logo.png" alt="HireNope Logo" class="logo"></a>
        </div>
        <div class="container d-flex justify-content-center" style="min-height: 70vh;">
            <div class="row justify-content-center position-relative">
                <?php include __DIR__ . '/views/main.php'; ?>
            </div>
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
</body>

</html>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const form = document.querySelector('form[action="/get-unemployment-rate"]');
  form.addEventListener("submit", async function (e) {
    e.preventDefault();

    // Leggi paesi
    const country1 = document.getElementById("country1").value;
    const country2 = document.getElementById("country2").value;

    // Step2: periodi (qui assumiamo che i select abbiano questi id)
    const start_month_name = document.getElementById("mese_step2").value;
    const start_year = document.getElementById("anno_step2").value;
    const end_month_name = document.getElementById("mese_start_step2").value;
    const end_year = document.getElementById("anno_start_step2").value;

    // Mappa nome mese -> numero (se i tuoi <option> hanno già value numerico, adattare)
    const mesiMap = {
      "Gennaio": 1, "Febbraio": 2, "Marzo": 3, "Aprile": 4, "Maggio": 5, "Giugno": 6,
      "Luglio": 7, "Agosto": 8, "Settembre": 9, "Ottobre": 10, "Novembre": 11, "Dicembre": 12
    };

    const start_month = mesiMap[start_month_name] || parseInt(start_month_name);
    const end_month = mesiMap[end_month_name] || parseInt(end_month_name);

    // Leggi filtri sesso e età: qui facciamo un semplice rilevamento di quale bottone ha classe 'active'
    function getActiveText(selectorBase, optionsIds) {
      for (const id of optionsIds) {
        const el = document.getElementById(id);
        if (el && el.classList.contains("active")) return el.textContent.trim();
      }
      return ""; // default
    }

    const sex = getActiveText(null, ["tutti", "uomini", "donne"]); // id usati nel markup
    // età
    const age_label = getActiveText(null, ["age_all", "age_25", "age_74"]);

    // Prepara payload
    const payload = {
      country1,
      country2,
      start_month,
      start_year,
      end_month,
      end_year,
      sex,
      age: age_label
    };

    try {
      const resp = await fetch("/get-unemployment-rate", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(payload)
      });

      if (!resp.ok) {
        const err = await resp.json();
        alert("Errore server: " + (err.error || resp.statusText));
        return;
      }

      const data = await resp.json();

      // dati_paese_A e dati_paese_B sono liste {period, value}
      const A = data.dati_paese_A;
      const B = data.dati_paese_B;

      // Es. mostra il primo periodo (o calcola media/ultimo) nella tua UI
      // Qui mostro l'ultimo valore disponibile per ciascun paese
      function lastAvailable(arr) {
        for (let i = arr.length - 1; i >= 0; i--) {
          if (arr[i].value !== null && arr[i].value !== undefined) return arr[i];
        }
        return null;
      }

      const lastA = lastAvailable(A);
      const lastB = lastAvailable(B);

      // Aggiorna DOM (usa gli elementi già presenti nel tuo HTML)
      document.querySelector("#messaggio_step4")?.classList.remove("d-none");
      document.getElementById("messaggio_iniziale")?.classList.add("d-none");
      // paesi
      document.querySelectorAll(".paese1").forEach(n => n.textContent = country1);
      document.querySelectorAll(".paese2").forEach(n => n.textContent = country2);
      // periodo start/end
      document.querySelectorAll(".periodo_start").forEach(n => n.textContent = `${start_month_name} ${start_year}`);
      document.querySelectorAll(".periodo_end").forEach(n => n.textContent = `${end_month_name} ${end_year}`);
      // eta e messaggio sesso
      document.getElementById("eta") && (document.getElementById("eta").textContent = (age_label || "").replace(/\s+/g, " "));

      // inserimento valori nelle parti giuste (es. i due grandi numeri)
      if (lastA) {
        document.querySelector(".paese1") && (document.querySelector(".paese1").textContent = country1);
        document.querySelector(".display-for-paese1")?.textContent = `${parseFloat(lastA.value).toFixed(1)}`;
      }
      if (lastB) {
        document.querySelector(".paese2") && (document.querySelector(".paese2").textContent = country2);
        document.querySelector(".display-for-paese2")?.textContent = `${parseFloat(lastB.value).toFixed(1)}`;
      }

      // Se il tuo markup non ha .display-for-paese1/.display-for-paese2 li aggiungiamo:
      const el1 = document.querySelector(".col-6:first-child .display-1") || document.querySelector(".col-6:first-child .red-hn-accent.display-1");
      const el2 = document.querySelector(".col-6:last-child .display-1") || document.querySelector(".col-6:last-child .red-hn-accent.display-1");
      if (el1 && lastA) el1.textContent = parseFloat(lastA.value).toFixed(0);
      if (el2 && lastB) el2.textContent = parseFloat(lastB.value).toFixed(0);

      // mostra media europea se presente
      if (data.eu_mean !== null && document.querySelector(".h4.text-center")) {
        document.querySelector(".h4.text-center").innerHTML = `<span class="red-hn-accent">Media europea</span> nello stesso periodo: <span class="red-hn-accent pe-1">${parseFloat(data.eu_mean).toFixed(1)}</span>%`;
      }

      // Se vuoi avere le due liste JS per uso futuro:
      window.dati_paese_A = A;
      window.dati_paese_B = B;

    } catch (err) {
      console.error(err);
      alert("Errore nella richiesta: " + err.message);
    }
  });

  // Se preferisci, attiva il submit tramite click del bottone "Avanti"
  const nextBtn = document.getElementById("nextStepButton");
  if (nextBtn) nextBtn.addEventListener("click", function (e) {
    e.preventDefault();
    form.requestSubmit(); // chiama submit() e quindi il nostro handler
  });
});
</script>
