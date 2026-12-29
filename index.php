<?php
require("hidden.php");

$dsn = "mysql:dbname=$dbname;host=$host;charset=utf8";
$dbh = new PDO($dsn, $user, $password);

if (isset($_POST['dodkraj'], $_POST['nominal'], $_POST['nr_kat'], $_POST['dodstop'], $_POST['rok'])) {
    $stmt = $dbh->prepare("INSERT INTO dane (id_flagi,id_stopy,nominal,nr_kat, rok) VALUES (:dodkraj,:dodstop,:nominal,:kat,:rok)");
    $stmt->bindValue('dodkraj', $_POST['dodkraj'], PDO::PARAM_INT);
    $stmt->bindValue('dodstop', $_POST['dodstop'], PDO::PARAM_INT);
    $stmt->bindValue('nominal', $_POST['nominal'], PDO::PARAM_STR);
    $stmt->bindValue('kat', $_POST['nr_kat'], PDO::PARAM_STR);
    $stmt->bindValue('rok', $_POST['rok'], PDO::PARAM_INT);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
if (isset($_POST['rowId'])) {
    $stmt = $dbh->prepare("DELETE FROM dane WHERE id_dane = :rowId");
    $stmt->bindValue('rowId', $_POST['rowId'], PDO::PARAM_INT);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
if (isset($_GET['byKraj'])) {
    $condition = $_GET['byKraj'];
}

if (isset($_POST['aktkraj'], $_POST['aktnominal'], $_POST['aktnr_kat'], $_POST['aktstop'], $_POST['aktrok'], $_POST['aktid'])) {
    $stmt = $dbh->prepare("UPDATE dane SET id_flagi = :aktkraj, id_stopy = :aktstop, nominal = :aktnominal, nr_kat = :aktkat, rok = :aktrok WHERE id_dane = :id");
    $stmt->bindValue('aktkraj', $_POST['aktkraj'], PDO::PARAM_INT);
    $stmt->bindValue('aktstop', $_POST['aktstop'], PDO::PARAM_INT);
    $stmt->bindValue('aktnominal', $_POST['aktnominal'], PDO::PARAM_STR);
    $stmt->bindValue('aktkat', $_POST['aktnr_kat'], PDO::PARAM_STR);
    $stmt->bindValue('aktrok', $_POST['aktrok'], PDO::PARAM_INT);
    $stmt->bindValue('id', $_POST['aktid'], PDO::PARAM_INT);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

?>
<!DOCTYPE html>
<html lang="pl-PL">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monety</title>
    <style>
        img {
            width: 30px;
            height: 20px;
            margin-right: 10px;
        }

        td {
            border: 1px solid black;
            text-align: center;
            padding: 0.3em;
            margin: 0 auto;
        }

        #dodawanie td {
            padding: 0;
        }

        input {
            width: 80px;
        }

        button:hover {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Filtrowanie</h2>
    <form method="GET">
        <select name="byKraj">
            <option value="all">Wszystko</option>
            <?php
            $stmt = $dbh->query("SELECT * FROM flagi");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$row['id_flagi']}'>{$row['kraj']}</option>";
            }
            ?>
        </select>
        <button type="Submit">Szukaj</button>
    </form>

    <h2>Lista rekordów</h2>
    <table>
        <tr>
            <th>Kraj</th>
            <th>Nominał</th>
            <th>Nr katalogu</th>
            <th>Stop</th>
            <th>Rok</th>
            <th>Akcja</th>
        </tr>
        <?php
        $sql = "SELECT dane.id_dane, dane.nominal, dane.nr_kat, dane.rok, flagi.id_flagi,flagi.img AS zdj, flagi.kraj, stopy.id_stopu,stopy.stop
        FROM dane LEFT JOIN flagi on dane.id_flagi = flagi.id_flagi LEFT JOIN stopy ON dane.id_stopy = stopy.id_stopu";

        if (isset($condition) && $condition != 'all') {
            $sql .= " WHERE flagi.id_flagi = :cond";
            $stmt = $dbh->prepare($sql);
            $stmt->bindValue('cond', $condition, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $dbh->query($sql);
        }

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $formId = "Form" . $row['id_dane'];
            echo "<tr style='display: none;' id='akt" . htmlspecialchars($row['id_dane'], ENT_QUOTES, 'UTF-8') . "'>";
            echo "<td style='display: none;'><form method='Post' id='$formId'> <input type='hidden' name='aktid' value='{$row['id_dane']}'> </form></td>";
            echo "<td>";
            echo "<select name='aktkraj' form='$formId'>";
            $stmt2 = $dbh->query("SELECT * FROM flagi");
            while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                if ($row2['id_flagi'] != $row['id_flagi']) {
                    echo "<option value='{$row2['id_flagi']}'>{$row2['kraj']}</option>";
                } else {
                    echo "<option value='{$row2['id_flagi']}' selected>{$row2['kraj']}</option>";
                }
            }
            echo "</select>";
            echo "</td>";
            echo "<td>";
            echo "<input type='text'  name='aktnominal' value='{$row['nominal']}' required form='$formId'>";
            echo "</td>";
            echo "<td>";
            echo "<input type='text'  name='aktnr_kat' value='{$row['nr_kat']}' required form='$formId'>";
            echo "</td>";
            echo "<td>";
            echo "<select name='aktstop' required form='$formId'>";
            $stmt2 = $dbh->query("SELECT * FROM stopy");
            while ($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                if ($row2['id_stopu'] != $row['id_stopu']) {
                    echo "<option value='{$row2['id_stopu']}'>{$row2['stop']}</option>";
                } else {
                    echo "<option value='{$row2['id_stopu']}' selected>{$row2['stop']}</option>";
                }
            }
            echo "</select>";
            echo "</td>";
            echo "<td>";
            echo "<input type='number' name='aktrok' value='{$row['rok']}' required form='$formId'>";
            echo "</td>";
            echo "<td>";
            echo "<button type='submit' form='$formId' name='dodaj'><img src='gfx/faja.png' alt='Dodaj'></button>";
            echo "</td>";
            echo "</tr>";



            echo "<tr id='" . htmlspecialchars($row['id_dane'], ENT_QUOTES, 'UTF-8') . "'>";
            echo "<td><button style='border: none; background: white;' onClick='hid(" . htmlspecialchars($row['id_dane'], ENT_QUOTES, 'UTF-8') . ")'><img src=" . htmlspecialchars($row['zdj'], ENT_QUOTES, 'UTF-8') . " alt='flaga'></button> </td>";
            //echo "<td><img src=" . htmlspecialchars($row['zdj'], ENT_QUOTES, 'UTF-8') . " alt='obrazek'>" . htmlspecialchars($row['kraj'], ENT_QUOTES, 'UTF-8') . " </td>";
            echo "<td>" . htmlspecialchars($row['nominal'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['nr_kat'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['stop'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td>" . htmlspecialchars($row['rok'], ENT_QUOTES, 'UTF-8') . "</td>";
            echo "<td><form method='POST'><input type='hidden' name='rowId' value=" . htmlspecialchars($row['id_dane'], ENT_QUOTES, 'UTF-8') . "> <button type='Submit'>X</button></form></td>";
            echo "</tr>";
        }

        ?>
    </table>

    <div>
        <h1>Dodawanie rekordów</h1>
        <form method="POST">
            <table id="dodawanie">
                <tr>
                    <th>Kraj</th>
                    <th>Nominał</th>
                    <th>Nr katalogu</th>
                    <th>Stop</th>
                    <th>Rok</th>
                    <th>Zapisz</th>
                </tr>
                <tr>
                    <td>
                        <select name="dodkraj" required>
                            <?php
                            $stmt = $dbh->query("SELECT * FROM flagi");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['id_flagi']}'>{$row['kraj']}</option>";
                            }
                            ?>
                        </select>
                    </td>
                    <td>
                        <input type="text" id="Nominal" name="nominal" required>
                    </td>
                    <td>
                        <input type="text" id="nr_kat" name="nr_kat" required>
                    </td>
                    <td>
                        <select name="dodstop" required>
                            <?php
                            $stmt = $dbh->query("SELECT * FROM stopy");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['id_stopu']}'>{$row['stop']}</option>";
                            }
                            ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" id="rok" name="rok" required>
                    </td>
                    <td>
                        <button type="submit" name="dodaj"><img src="gfx/faja.png" alt="Dodaj"></button>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <script>
        function hid(id) {
            let ukrywane = document.getElementById(id)
            ukrywane.style = "display: none;"
            let odkrywane = document.getElementById('akt' + id)
            odkrywane.style = "display: table-row;"
        }

        function unhid(id) {
            let ukrywane = document.getElementById(id)
            ukrywane.style = "display: table-row;"
            let odkrywane = document.getElementById('akt' + id)
            odkrywane.style = "display: none;"
        }
    </script>
</body>

</html>
