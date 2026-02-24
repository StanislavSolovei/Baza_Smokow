const blok1 = document.getElementById("blok1");
const blok2 = document.getElementById("blok2");
const blok3 = document.getElementById("blok3");

const sekcja1 = document.getElementById("sekcja1");
const sekcja2 = document.getElementById("sekcja2");
const sekcja3 = document.getElementById("sekcja3");

function zmianaKoloru1() {
    blok1.style.backgroundColor = 'MistyRose';
    blok2.style.backgroundColor = '#FFAEA5';
    blok3.style.backgroundColor = '#FFAEA5';

    sekcja1.style.display = 'block';
    sekcja2.style.display = 'none';
    sekcja3.style.display = 'none';
}

function zmianaKoloru2() {
    blok1.style.backgroundColor = '#FFAEA5';
    blok2.style.backgroundColor = 'MistyRose';
    blok3.style.backgroundColor = '#FFAEA5';

    sekcja1.style.display = 'none';
    sekcja2.style.display = 'block';
    sekcja3.style.display = 'none';
}

function zmianaKoloru3() {
    blok1.style.backgroundColor = '#FFAEA5';
    blok2.style.backgroundColor = '#FFAEA5';
    blok3.style.backgroundColor = 'MistyRose';

    sekcja1.style.display = 'none';
    sekcja2.style.display = 'none';
    sekcja3.style.display = 'block';
}

