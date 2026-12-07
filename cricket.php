<html>
<head>
<title>Cricketers Name</title>
</head>
<body>
<center>
<?php
$cricketers = array("Sachin", "Virat", "Rohit");

echo '<table border="1">';
echo '<tr><th>Name of Cricketer</th></tr>';

echo '<tr>';
echo '<td>' . $cricketers[0] . '</td>';
echo '</tr>';

echo '<tr>';
echo '<td>' . $cricketers[1] . '</td>';
echo '</tr>';

echo '<tr>';
echo '<td>' . $cricketers[2] . '</td>';
echo '</tr>';

echo '</table>';
?>
</center>
</body>
</html>