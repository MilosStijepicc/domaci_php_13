<?php

    $baza = mysqli_connect("localhost", "root", "", "prvi_cas");

    if(mysqli_connect_error()){
        die ("Desila se greska prilikom konektovanja na bazu podataka");
    }



    if(!isset($_POST['ime_proizvoda']) or empty($_POST['ime_proizvoda'])){
        die ("Niste unijeli ime proizvoda!");
    }
    if(!isset($_POST['opis']) or empty($_POST['opis'])){
        die ("Niste unijeli opis proizvoda!");
    }
    if(!isset($_POST['cijena']) or empty($_POST['cijena'])){
        die ("Niste unijeli cijenu proizvoda!");
    }
    if(!isset($_POST['kolicina']) or empty($_POST['kolicina'])){
        die ("Niste unijeli koiicinu proizvoda!");
    }
    if(!isset($_POST['datum_nabavke']) or empty($_POST['datum_nabavke'])){
        die ("Niste unijeli datum nabavke proizvoda!");
    }

    $ime = $_POST['ime_proizvoda'];
    $opis = $_POST['opis'];
    $cijena = $_POST['cijena'];
    $kolicina = $_POST['kolicina'];
    $datumNabavke = $_POST['datum_nabavke'];

    $q = "INSERT INTO proizvodi (ime,opis,cijena,kolicina,dan_nabavke) VALUES ('$ime', '$opis', $cijena, $kolicina, '$datumNabavke') ";
    $baza -> query($q);

?>