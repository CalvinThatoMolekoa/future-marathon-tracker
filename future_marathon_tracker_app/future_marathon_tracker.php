<?php
function calculateAverageSpeed($distance, $time) {
    if ($time <= 0) return 0;
    return $distance / $time;
}

function calculateRequiredSpeed($remainingDistance, $remainingTime) {
    if ($remainingTime <= 0) return 0;
    return $remainingDistance / $remainingTime;
}

function saveToFile($data, $filename = "future_race_data.txt") {
    $file = fopen($filename, "a");
    fwrite($file, $data . PHP_EOL);
    fclose($file);
}

function loadFromFile($filename = "future_race_data.txt") {
    $history = [];
    if (file_exists($filename)) {
        $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $parts = explode("|", $line);
            $history[] = $parts;
        }
    }
    return $history;
}

// MAIN 
$totalDistance = 50; // marathon distance
$results = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $covered = floatval($_POST['covered']);
    $elapsed = floatval($_POST['elapsed']);
    $target = floatval($_POST['target']);

    // VALIDATION
    if ($covered <= 0 || $elapsed <= 0 || $target <= 0) {
        $errors[] = "All values must be positive numbers.";
    }
    if ($covered > $totalDistance) {
        $errors[] = "Covered distance cannot exceed total marathon distance.";
    }
    if ($elapsed > $target) {
        $errors[] = "Elapsed time cannot exceed target time.";
    }

    // IF VALID 
    if (empty($errors)) {
        $avgSpeed = calculateAverageSpeed($covered, $elapsed);
        $remainingDistance = $totalDistance - $covered;
        $remainingTime = $target - $elapsed;
        $reqSpeed = calculateRequiredSpeed($remainingDistance, $remainingTime);

        $results = "
        <div class='result-card'>
            <h3>Results</h3>
            <p>Average Speed: <span>" . number_format($avgSpeed, 2) . " km/h</span></p>
            <p>Required Speed: <span>" . number_format($reqSpeed, 2) . " km/h</span></p>
        </div>
        ";

        // Save race data as structured string
        $record = "Covered: {$covered}km | Elapsed: {$elapsed}h | AvgSpeed:" 
                . number_format($avgSpeed, 2) . " km/h | ReqSpeed:" 
                . number_format($reqSpeed, 2) . " km/h";
        saveToFile($record);
    }
}

// Load history for display
$history = loadFromFile();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Future Marathon Tracker</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
            text-align: center;
        }
        h2 {
            margin-top: 30px;
            font-size: 2.5em;
            letter-spacing: 2px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        form {
            margin: 30px auto;
            padding: 20px;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            backdrop-filter: blur(8px);
            box-shadow: 0px 4px 20px rgba(0,0,0,0.3);
            transition: transform 0.3s ease-in-out;
        }
        form:hover {
            transform: scale(1.03);
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 1em;
        }
        button {
            padding: 10px 20px;
            font-size: 1.1em;
            border: none;
            border-radius: 25px;
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            background: linear-gradient(45deg, #0072ff, #00c6ff);
            transform: translateY(-3px);
            box-shadow: 0px 4px 15px rgba(0,0,0,0.3);
        }
        .error {
            color: #ff8080;
            margin: 10px 0;
        }
        .result-card {
            margin: 20px auto;
            padding: 20px;
            max-width: 400px;
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0,255,255,0.4);
            border-radius: 15px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.5);
            transition: all 0.4s ease;
        }
        .result-card:hover {
            transform: scale(1.05);
            background: rgba(0, 255, 255, 0.2);
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 30px auto;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        table, th, td {
            border: 1px solid rgba(255,255,255,0.2);
        }
        th, td {
            padding: 12px;
        }
        th {
            background: rgba(0, 0, 0, 0.3);
        }
        td {
            transition: background 0.3s ease;
        }
        td:hover {
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
    <h2>Future Marathon Tracker</h2>
    <form method="post">
        <input type="number" step="0.1" name="covered" placeholder="Distance Covered (km)" required><br>
        <input type="number" step="0.1" name="elapsed" placeholder="Elapsed Time (hours)" required><br>
        <input type="number" step="0.1" name="target" placeholder="Target Time (hours)" required><br>
        <button type="submit">Calculate</button>
    </form>

    <?php
    // Display possible errors 
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p class='error'>$err</p>";
        }
    }

    // Display results
    echo $results;

    // Display history table
    if (!empty($history)) {
        echo "<h3>Historical Race Data</h3>";
        echo "<table>";
        echo "<tr><th>Covered Distance</th><th>Elapsed Time</th><th>Average Speed</th><th>Required Speed</th></tr>";
        foreach ($history as $entry) {
            echo "<tr>";
            foreach ($entry as $field) {
                echo "<td>" . htmlspecialchars(trim($field)) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</body>
</html>
