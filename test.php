<?php
$name = "Nanu";
$address = "123 Main St";

echo "My Name is : $name<br>";
echo "My Address is : $address<br>";
var_dump($name);
var_dump($address);
echo "<br>";

$a = 10;
echo "Step 1: " . $a . "<br>";   // 10

$a = $a + 5;
echo "Step 2: " . $a . "<br>";   // 15

$a += 5;
echo "Step 3: " . $a . "<br>";

$name = "Nanu";
echo "My Name is $name<br>";
echo 'My Name is $name<br>';

$a = 10;
$b = 12;
$a = $a + 5; $a += 5; 
$total = $a + $b;
var_dump($a);
echo "<br>";
var_dump($b);
echo "<br>";
var_dump("Total: " . $total);

echo "Length of Name: " . strlen($name) . "<br>";
echo "Uppercase Name: " . strtoupper($name) . "<br>";
echo "Lowercase Name: " . strtolower($name) . "<br>";
echo "First Letter Uppercase: " . ucfirst($name) . "<br>";
echo "Uppercase Words: " . ucwords($name . " " . $address) . "<br>";
echo "Lowercase First Letter: " . lcfirst($name) . "<br>";

$job = "wordpress developer";

echo str_replace("developer", "engineer", $job) . "<br>";
echo trim($job) . "<br>";
echo strlen($job) . "<br>";

echo date("d-m-Y"); 
echo PHP_EOL;
echo date("l, d F Y") . "<br>";

// WordPress load karne ke liye zaroori hai
require('wp-load.php');

$post = get_post(1);
var_dump($post);