<!DOCTYPE html>
<html>
<head>
    <title>PHP Loops Assignment</title>
</head>
<body>

<h2>1. For Loop: Numbers 1 to 18</h2>
<?php
for ($i = 1; $i <= 18; $i++) {
    echo $i . " ";
}
?>

<br><br>

<h2>2. While Loop: Numbers 1 to 27</h2>
<?php
$num = 1;

while ($num <= 27) {
    echo $num . " ";
    $num++;
}
?>

<br><br>

<h2>3. Do-While Loop: Numbers 1 to 15</h2>
<?php
$n = 1;

do {
    echo $n . " ";
    $n++;
} while ($n <= 15);
?>

<br><br>

<h2>4. Sum of Odd Numbers from 2 to 21</h2>
<?php
$sum = 0;

for ($i = 2; $i <= 21; $i++) {
    if ($i % 2 != 0) {
        $sum += $i;
    }
}

echo "Sum = " . $sum;
?>

<br><br>

<h2>5. Product of Even Numbers from 3 to 17</h2>
<?php
$product = 1;

for ($i = 3; $i <= 17; $i++) {
    if ($i % 2 == 0) {
        $product *= $i;
    }
}

echo "Product = " . $product;
?>

<br><br>

<a href="coursework.html">
<button>Back to Course Work</button>
</a>

</body>
</html>