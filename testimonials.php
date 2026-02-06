<?php include "includes/header.php"; ?>

<h2>Guest Testimonials</h2>

<?php
$file = fopen("data/testimonials.txt", "r");

while (($line = fgets($file)) !== false) {
    list($name, $feedback) = explode("|", $line);
    echo "<p><strong>$name</strong>: $feedback</p>";
}

fclose($file);
?>

<?php include "includes/footer.php"; ?>

