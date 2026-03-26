<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="POST" target="_blank">
        <label>Podaj imie</label> <input type="text" name="imie" required><br>
        <label>Podaj nazwisko</label> <input type="text" name="nazwisko" required><br>
        <label>Podaj pesel</label> <input type="text" name="pesel"><br>
        <input type="reset" value="KASUJ"> <input type="submit" value="dodaj">
    </form>

<?php
$pol= new mysqli('localhost', 'root', '', 'xxx');

$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$pesel = $_POST['pesel'];

$dodaj = "INSERT INTO yyy(imie, nazwisko, pesel) VALUES ('$imie', '$nazwisko', '$pesel')";
mysqli_query($pol,$dodaj);
echo "Dodano nowy wpis";

?>


</body>
</html>
