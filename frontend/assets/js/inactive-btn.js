// Se il bottone con classe btn-inactive viene cliccato viene mostrato allora si toglie il d-none alla classe alert
bottone_inattivo();

function bottone_inattivo() {
    const button = document.querySelector('.wave-btn'); 
    if (button) {
        button.addEventListener('click', function(event) {
            if (button.classList.contains('btn-inactive')) {
                event.preventDefault();
                const errorMessage = document.getElementById('errorMessage');
                if (errorMessage) {
                    errorMessage.classList.remove('d-none');
                }
            }
        });
    }
}


// Se <option value !="" disabled allora al bottone con classe wave-btn viene rimossa la classe btn-inactive e viene aggiunto il d-none alla classe alert
abilita_bottone();

abilita_bottone();

function abilita_bottone() {
    const select1 = document.getElementById('country1');
    const select2 = document.getElementById('country2');
    const button = document.querySelector('.wave-btn'); 

    if (select1 && select2 && button) {
        select1.addEventListener('change', checkSelections);
        select2.addEventListener('change', checkSelections);
    }

    function checkSelections() {
        if (select1.value !== "" && select2.value !== "") {
            button.classList.remove('btn-inactive'); 
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                errorMessage.classList.add('d-none'); 
            }
        } else {
            button.classList.add('btn-inactive'); 
        }

        // 👇 qui controllo anche l’uguaglianza
        equalSelections();
    }

    function equalSelections() {
        if (select1.value === select2.value && select1.value !== "") {
            button.classList.add('btn-inactive');
            const errorMessage = document.getElementById('errorMessage');
            if (errorMessage) {
                errorMessage.classList.remove('d-none');
            }
        }
    }
}
