<!-- 
 David, John Paul S.
WD-201
January 22, 2026
-->
<?php
date_default_timezone_set("Asia/Manila");
$currentDateTime = date("F d, Y | h:i A");
$today = date("F d, Y");

$timeZones = [
    "Tokyo, Japan" => "Asia/Tokyo",
    "Seoul, South Korea" => "Asia/Seoul",
    "Singapore" => "Asia/Singapore",
    "Hong Kong" => "Asia/Hong_Kong",
    "Dubai, UAE" => "Asia/Dubai",
    "London, UK" => "Europe/London",
    "New York, USA" => "America/New_York"
];

/* Domestic flights */
$domesticFlights = [
["route" => "Manila → Cebu","depart" => "08:00","arrive" => "09:30","image" => "img/cebu.jpg"],
["route" => "Manila → Davao","depart" => "10:00","arrive" => "12:15","image" => "img/davao.jpg"],
["route" => "Manila → Iloilo","depart" => "13:00","arrive" => "14:10","image" => "img/iloilo.jpg"],
["route" => "Manila → Baguio","depart" => "15:30","arrive" => "16:45","image" => "img/baguio.jpg"],
["route" => "Manila → Puerto Princesa","depart" => "18:00","arrive" => "19:20","image" => "img/palawan.jpg"]
];

/* international flights */
$internationalFlights = [
["route" => "Manila → Tokyo","depart" => "06:30","arrive" => "11:45","image" => "img/tokyo.jpg"],
["route" => "Manila → Seoul","depart" => "09:00","arrive" => "13:50","image" => "img/seoul.jpg"],
["route" => "Manila → Singapore","depart" => "11:15","arrive" => "14:55","image" => "img/singapore.jpg"],
["route" => "Manila → Hong Kong","depart" => "14:00","arrive" => "16:30","image" => "img/hongkong.jpg"],
["route" => "Manila → Dubai","depart" => "22:30","arrive" => "04:10","image" => "img/dubai.jpg"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Schedules</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="page-title">Flight Schedules</h1>
    <p class="current-datetime"><?= $currentDateTime; ?></p>
    <h1 class="section-title">Domestic Flights – Philippines</h1>
<div class="flight-grid">

<?php foreach ($domesticFlights as $flight): ?>
<div class="flight-card">
<img src="<?= $flight['image']; ?>" alt="Destination">
<div class="flight-content">
<div class="flight-route"><?= $flight['route']; ?></div>

<div class="flight-info">
<span><strong>Date:</strong> <?= $today; ?></span>
<span><strong>Departure:</strong> <?= date("h:i A", strtotime($flight['depart'])); ?></span>
<span><strong>Arrival:</strong> <?= date("h:i A", strtotime($flight['arrive'])); ?></span>
</div>

<span class="flight-type domestic">Domestic</span>
</div>
</div>
<?php endforeach; ?>

</div>

<h1 class="section-title">International Flights</h1>
<div class="flight-grid">

<?php foreach ($internationalFlights as $flight): ?>
<div class="flight-card">
<img src="<?= $flight['image']; ?>" alt="Destination">
<div class="flight-content">
<div class="flight-route"><?= $flight['route']; ?></div>

<div class="flight-info">
<span><strong>Date:</strong> <?= $today; ?></span>
<span><strong>Departure:</strong> <?= date("h:i A", strtotime($flight['depart'])); ?></span>
<span><strong>Arrival:</strong> <?= date("h:i A", strtotime($flight['arrive'])); ?></span>
</div>

<span class="flight-type international">International</span>
</div>
</div>
<?php endforeach; ?>

</div>
<!-- displays other timezones around the world -->
<h1 class="section-title">Other Time Zones</h1>
<div class="flight-grid">
<?php foreach ($timeZones as $city => $zone): ?>
    <?php
        date_default_timezone_set($zone);
        $time = date("F d, Y | h:i A");
    ?>
    <div class="flight-card">
        <div class="flight-content">
            <div class="flight-route"><?= $city; ?></div>
            <div class="flight-info">
                <span><strong>Current Time:</strong> <?= $time; ?></span>
                <span><strong>Time Zone:</strong> <?= $zone; ?></span>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php
//reset timezone back to Manila
date_default_timezone_set("Asia/Manila");
?>
</body>
<?php include 'footer.php'; ?>
</html>