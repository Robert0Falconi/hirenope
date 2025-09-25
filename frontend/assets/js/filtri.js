// gestione bottoni della prima riga
function toggle_bottone1() {
    $('.option-btn1riga').click(function(){
        $('.option-btn1riga').removeClass('active');
        $(this).addClass('active');
    });
}

// gestione bottoni della seconda riga
function toggle_bottone2() {
    $('.option-btn2riga').click(function(){
        $('.option-btn2riga').removeClass('active');
        $(this).addClass('active');
    });
}

// inizializzo
$(document).ready(function(){
    toggle_bottone1();
    toggle_bottone2();
});
