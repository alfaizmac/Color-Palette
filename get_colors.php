<?php
header('Content-Type: application/json');

if (file_exists(__DIR__ . '/.env')) {
    // Manual .env parsing (if you can't use composer)
    $envFile = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envFile as $line) {
        if (strpos(trim($line), '#') === 0)
            continue; // Skip comments
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Remove quotes if present
            if (preg_match('/^"([^"]+)"$/', $value, $matches)) {
                $value = $matches[1];
            } elseif (preg_match("/^'([^']+)'$/", $value, $matches)) {
                $value = $matches[1];
            }

            putenv("$key=$value");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

// Get environment variables with fallback values
$servername = getenv('ADDRESS');
$username = getenv('USERNAME');
$password = getenv('PASSWORD');
$dbname = getenv('DBNAME');

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT ColorName, Manufacturer, Red, Green, Blue FROM allgels";
$result = $conn->query($sql);

$colors = array();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Improved color family classification based on hue
        $r = $row['Red'] / 255;
        $g = $row['Green'] / 255;
        $b = $row['Blue'] / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $delta = $max - $min;

        if ($delta == 0) {
            $hue = 0;
        } else if ($max == $r) {
            $hue = 60 * fmod(($g - $b) / $delta, 6);
        } else if ($max == $g) {
            $hue = 60 * (($b - $r) / $delta + 2);
        } else {
            $hue = 60 * (($r - $g) / $delta + 4);
        }

        if ($hue < 0)
            $hue += 360;

        // Classify based on hue ranges
        if ($delta < 0.1) {
            $family = "neutral";
        } else if ($hue >= 345 || $hue < 15) {
            $family = "red";
        } else if ($hue >= 15 && $hue < 45) {
            $family = "red-orange";
        } else if ($hue >= 45 && $hue < 75) {
            $family = "orange";
        } else if ($hue >= 75 && $hue < 105) {
            $family = "yellow-orange";
        } else if ($hue >= 105 && $hue < 135) {
            $family = "yellow";
        } else if ($hue >= 135 && $hue < 165) {
            $family = "yellow-green";
        } else if ($hue >= 165 && $hue < 195) {
            $family = "green";
        } else if ($hue >= 195 && $hue < 225) {
            $family = "blue-green";
        } else if ($hue >= 225 && $hue < 255) {
            $family = "blue";
        } else if ($hue >= 255 && $hue < 285) {
            $family = "blue-violet";
        } else if ($hue >= 285 && $hue < 315) {
            $family = "violet";
        } else if ($hue >= 315 && $hue < 345) {
            $family = "red-violet";
        } else {
            $family = "other";
        }

        // Convert RGB to HEX
        $hex = sprintf("#%02x%02x%02x", $row['Red'], $row['Green'], $row['Blue']);

        $colors[] = array(
            'colorName' => $row['ColorName'],
            'manufacturer' => $row['Manufacturer'],
            'hex' => $hex,
            'red' => $row['Red'],
            'green' => $row['Green'],
            'blue' => $row['Blue'],
            'family' => $family
        );
    }
}

$conn->close();

echo json_encode($colors);
?>