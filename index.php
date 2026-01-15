<?php

    $baza = mysqli_connect("localhost", "root", "", "prvi_cas");

    if(mysqli_connect_error()){
        die ("Desila se greska prilikom konektovanja na bazu podataka");
    }

   // mysqli_query($baza, "INSERT INTO korisnici (email, lozinka, datum_rodjenja) VALUES ('test2@admin.com', 'admin123', '2006-11-15')");

    //OOP - Objektno orijentisano programiranje

    $ime = "Crveni krompir";
    $opis = "Crveni krompir najboljeg kvaliteta";
    $cijena = 150;
    $datumNabavke = "2026-01-01";
    $kolicina = 80;

    $baza->query("INSERT INTO proizvodi (ime, opis, cijena, dan_nabavke, kolicina) VALUES ('$ime', '$opis', $cijena, '$datumNabavke', $kolicina) ");

?>