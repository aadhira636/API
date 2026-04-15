<?php
$sno = $_REQUEST["sno"];
$sname = $_REQUEST["sname"];
$smark1 = $_REQUEST["m1"];
$smark2 = $_REQUEST["m2"];
$smark3 = $_REQUEST["m3"];
$smark4 = $_REQUEST["m4"];

$total = $smark1 + $smark2 + $smark3 + $smark4;
$average = $total / 4;

echo "Sno : " . $sno;
echo "<br> Sname : " . $sname;
echo "<br> Mark1 : " . $smark1;
echo "<br> Mark2 : " . $smark2;
echo "<br> Mark3 : " . $smark3;
echo "<br> Mark4 : " . $smark4;
echo "<br> Total Marks : " . $total ;
echo "<br> Average : " . $average ;

$isPass = "Pass";

if ($smark1 < 40 || $smark2 < 40 || $smark3 < 40 || $smark4 < 40) {
	$isPass = "Fail";
}

$grade = ' ';
if ($isPass == "Pass"){
	if ($average >= 75) {
       	$grade = 'Distinction';
    	} elseif ($average >= 60) {
       	$grade = 'First Class';
   	} elseif ($average >= 50) {
       	$grade = 'Second Class';
   	} elseif ($average >= 40) {
       	$grade = 'Third Class';
    	} else {
       	$grade = 'Fail';
    	}
} else {
	$grade = 'Fail';
}

echo "<br> Pass / Fail : " . $isPass;
echo "<br> Grade : " . $grade;

?>