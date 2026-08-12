<?php
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58],
];

function evaluate($score)
{
    /**
     * 引数に与えられたスコアから評価を返す
     * 
     * @param int 成績
     * @return string 評価
     */
    if ($score >= 90) {
        return "評価A";
    } else if ($score >= 80) {
        return "評価B";
    } else if ($score >= 70) {
        return "評価C";
    } else if ($score >= 60) {
        return "評価D";
    } else {
        return "評価F";
    }
}

function printIndividualResults($students)
{
    /**
     * 個人成績をHTML表示する
     * 
     * @param array 生徒データ
     */

    echo "<h2>【個別成績】</h2>";

    foreach ($students as $student) {
        echo $student["name"] . ": " . $student["score"] . "点" . " - " . evaluate($student["score"]);
        echo "<br>";
    }
}

function printTotalInfomation($students)
{
    /**
     * 統計情報をHTML表示する
     * 
     * @param array 生徒データ
     */

    $safe_count = 0;
    $fail_count = 0;
    $average = 0.0;
    foreach ($students as $student) {
        $score = $student["score"];
        if ($score >= 60) {
            $safe_count += 1;
        } else {
            $fail_count += 1;
        }
        $average += $score;
    }
    $average /= count($students);

    echo "<h2>【統計情報】</h2>";
    echo "合格者数:" . $safe_count . "人<br>";
    echo "不合格者数:" . $fail_count . "人<br>";
    echo "平均点:" . $average . "点<br>";
}


echo "<h1>成績判定システム</h1>";
printIndividualResults($students);
printTotalInfomation($students);

?>