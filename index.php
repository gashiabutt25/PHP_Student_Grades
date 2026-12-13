<?php
include 'header.php';

// Students Array
$students = [
    ["name" => "Ali", "score" => 85],
    ["name" => "Sara", "score" => 75],
    ["name" => "Ahmed", "score" => 92],
    ["name" => "Ayesha", "score" => 65],
    ["name" => "Hamza", "score" => 55]
];

// Grade Function
function getGrade($score) {
    if ($score >= 90) {
        return "A";
    }
    elseif ($score >= 80) {
        return "B";
    }
    elseif ($score >= 70) {
        return "C";
    }
    elseif ($score >= 60) {
        return "D";
    }
    else {
        return "F";
    }
}

// Student Result Table
echo "<table border='1' cellpadding='10' align='center'>";
echo "<tr>
        <th>Student Name</th>
        <th>Marks</th>
        <th>Grade</th>
      </tr>";

$total = 0;

foreach ($students as $student) {
    $name = $student["name"];
    $score = $student["score"];
    $grade = getGrade($score);

    $total += $score;

    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$score</td>";
    echo "<td>$grade</td>";
    echo "</tr>";
}

echo "</table>";

// Class Average
$average = $total / count($students);

echo "<h3 align='center'>Class Average: $average</h3>";

include 'footer.php';
?>