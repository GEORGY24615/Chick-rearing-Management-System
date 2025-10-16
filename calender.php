<?php
session_start();
if (!isset($_SESSION['start_date']) || !isset($_SESSION['age'])) {
    header("Location: journey.php");
    exit;
}

$start_date = new DateTime($_SESSION['start_date']);
$age = (int)$_SESSION['age'];

// Example vaccination schedule (days after hatch)
$vaccinations = [
    "Newcastle Disease" => 7,
    "Infectious Bronchitis" => 14,
    "Gumboro" => 21,
    "Fowl Pox" => 28,
    "Newcastle Booster" => 35
];

echo "<h2>Your Poultry Journey Calendar</h2>";
echo "<p>Starting Date: " . $start_date->format("Y-m-d") . " | Age: {$age} days</p>";

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Vaccine</th><th>Due Date</th><th>Reminder Date</th></tr>";

foreach ($vaccinations as $vaccine => $day) {
    $due_date = clone $start_date;
    $due_date->modify("+" . ($day - $age) . " days");

    $reminder_date = clone $due_date;
    $reminder_date->modify("-2 days");

    echo "<tr>
        <td>{$vaccine}</td>
        <td>" . $due_date->format("Y-m-d") . "</td>
        <td>" . $reminder_date->format("Y-m-d") . "</td>
    </tr>";
}

echo "</table>";
?>