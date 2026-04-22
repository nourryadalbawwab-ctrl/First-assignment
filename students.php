<?php
$student = array(
    array("name" => "noor","grade" => "90","age" => "20"),
    array("name" => "lama","grade" => "85","age" => "22"),
    array("name" => "sara","grade" => "76","age" => "21"),
    array("name" => "maha","grade" => "73","age" => "23"),
    array("name" => "ala","grade" => "66","age" => "25"),
);
function calculateStatus($grade){
    if($grade >= 0 && $grade <= 100){
        if($grade >= 90){
            echo "excellent";
        }elseif($grade >= 80){
            echo "very good";
        }elseif($grade >= 70){
            echo "good";
        }elseif($grade >= 60){
            echo "acceptable";
        }else{
            echo "Failed";
        }
    }else{
        echo "invalid value";
    }
}
$max = $student[0]["grade"];
$min = $student[0]["grade"];
$total = 0;
$passed = 0;
foreach($student as $students){
    $grade = $students["grade"];
    $total += $grade;
    if($grade > $max){
        $max = $grade;
    }
    if($grade < $min){
        $min = $grade;

    }
    
    if($grade >= 60 ){
        $passed++;
    }
}
$average = $total / count($student);

?>
<!--part two -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php and html</title>
</head>
<body>
    <table border = 2px>
        <tr>
            <th>name</th>
            <th>grade</th>
            <th>age</th>
            <th>Status</th>
        </tr>
        <?php
        foreach($student as $students){?>
            <tr>
                <td><?php echo $students["name"]?></td>
                <td><?php echo $students["grade"]?></td>
                <td><?php echo $students["age"]?></td>
                <td><?php echo calculateStatus($students["grade"]); ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
    <br>
            <div>
            <p><span style = "color:blue">Highest grade: </span><?php echo $max;?></p>
            <p><span style = "color:blue">Lowest grade: </span><?php echo $min;?></p>
            <p><span style = "color:blue">Averag grade: </span><?php echo $average?></p>
            <p><span style = "color:blue">Number of successful students: </span> <?php echo $passed;?></p>
            </div>
</body>
</html>