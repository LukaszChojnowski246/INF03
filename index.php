<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZGŁOSZENIA</title>
 <link rel="stylesheet" href="styl.css">
</head>
<body>
   <nav>
    <section id="naglowek">
    <h1>Zgłoszenia wydarzeń</h1>
    </section>
   </nav> 
   
    <main>
        <section id="glowne">
            
        <section class="lewy">
        <h2>Personel</h2>
        <form action="#">
            <label for="kropka">Policjant</label>
            <input type="radio" id="kropka" name="kropka"  checked>
            <label for="kropka2">Ratownik</label>
            <input type="radio" id="kropka2" name="kropka">
            <button>
                Pokaż

            </button>
        </form>
        <table>
            <th>Id</th>
            <th>Imię</th>
            <th>Nazwisko</th>
            <td>,</td>
            <td>.</td>
            <td>.</td>
        </table>
        </section>

        <section class="prawy">

        
        <h2>nowe zgłoszenie</h2>
        <ol>
            <li></li>
        </ol>
        <form action="#">
            <input type="email" name="email" id="email">
            <input type="number" name="number" id="number">
            <button>Dodaj zgłoszenie</button>
        </form>
        </section>
    </main>

    <footer>
        <section id="stopka"> 
        <p>Strone Wykonał:Łukasz Chojnowski</p>
        </section>
    </footer>
</body>
</html>

<?php

