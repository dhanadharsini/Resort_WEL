<?php
$errors = [];
$bookingDone = false;

if (isset($_POST['submit'])) {

    // Fetch inputs safely
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age = trim($_POST['age']);
    $roomType = $_POST['roomType'];
    $noOfRooms = trim($_POST['noOfRooms']);

    /* ---------------- Name Validation ---------------- */
    if (empty($name)) {
        $errors[] = "Name is required";
    } else {
        for ($i = 0; $i < strlen($name); $i++) {
            $c = ord($name[$i]);
            if (!(($c >= 65 && $c <= 90) || ($c >= 97 && $c <= 122) || $c == 32)) {
                $errors[] = "Name must contain only alphabets and spaces";
                break;
            }
        }
    }

    /* ---------------- Email Validation ---------------- */
    if (empty($email)) {
        $errors[] = "Email is required";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    /* ---------------- Age Validation ---------------- */
    if (empty($age)) {
        $errors[] = "Age is required";
    } else if (!ctype_digit($age) || $age <= 0 || $age > 120) {
        $errors[] = "Age must be a valid positive number";
    }

    /* ---------------- Room Type Validation ---------------- */
    $allowedRooms = ["Deluxe", "Luxury", "Suite"];
    if (!in_array($roomType, $allowedRooms)) {
        $errors[] = "Invalid room type selected";
    }

    /* ---------------- Number of Rooms Validation ---------------- */
    if (empty($noOfRooms)) {
        $errors[] = "Number of rooms is required";
    } else if (!ctype_digit($noOfRooms) || $noOfRooms <= 0 || $noOfRooms > 10) {
        $errors[] = "Number of rooms must be between 1 and 10";
    }

    /* ---------------- If No Errors, Save Data ---------------- */
    if (count($errors) == 0) {
        $data = "Name: $name\nEmail: $email\nAge: $age\nRoom Type: $roomType\nNo of Rooms: $noOfRooms\n---\n";
        file_put_contents("data/bookings.txt", $data, FILE_APPEND);
        $bookingDone = true;
    }
}
?>

<?php include "includes/header.php"; ?>

<h2>Room Booking</h2>

<!-- Show Errors -->
<?php if (!empty($errors)): ?>
    <div style="color:red;">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Success Message -->
<?php if ($bookingDone): ?>
    <p style="color:green;">Room booked successfully!</p>
<?php endif; ?>

<form method="post">
    Name:<br>
    <input type="text" name="name" value="<?php echo isset($name) ? $name : ''; ?>"><br><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo isset($email) ? $email : ''; ?>"><br><br>

    Age:<br>
    <input type="text" name="age" value="<?php echo isset($age) ? $age : ''; ?>"><br><br>

    Room Type:<br>
    <select name="roomType">
        <option value="Deluxe">Deluxe</option>
        <option value="Luxury">Luxury</option>
        <option value="Suite">Suite</option>
    </select><br><br>

    Number of Rooms:<br>
    <input type="text" name="noOfRooms" value="<?php echo isset($noOfRooms) ? $noOfRooms : ''; ?>"><br><br>

    <input type="submit" name="submit" value="Book Room">
</form>

<?php include "includes/footer.php"; ?>
