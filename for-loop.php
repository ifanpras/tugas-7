<!DOCTYPE html>
<html>
<head>
    <title>For Loop Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 300px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<h3>Daftar Nama</h3>

<?php
// Data nama
$nama = ["Ifan", "Anam", "Riski"];

echo "<table>";
echo "<tr><th>No</th><th>Nama</th></tr>";

for ($i = 0; $i < count($nama); $i++) {
    $no = $i + 1;
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>{$nama[$i]}</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>
