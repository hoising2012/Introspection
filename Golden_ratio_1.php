<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?php
$a = 1;
$b = 2;
$Arr = [];
$Arr[] = $a;
$Arr[] = $b;
for($i=1; $i<=20; $i++){	
	$P = $a + $b;
	$Q = $P/$b;
	$Arr[] = round($Q,3);
	$a = $b; 
	$b = $P;
}
sort($Arr);
$Arr = array_unique($Arr);
$last_val = end($Arr);
echo "Finding the Golden ratio: ";
echo "<br \>";
foreach ($Arr as $value) {
    if ($value == $last_val) {
        echo $value;
    } elseif($value === 1) {
	echo $value."<"; 
	} else {
	$x = float2rat($value);
        if($value == 1.618){
		echo "Φ<";
	}
	else
	{
		echo $x."<";
	}
    }
}
function float2rat($n, $tolerance = 1.e-6) {
    $h1=1; $h2=0;
    $k1=0; $k2=1;
    $b = 1/$n;
    do {
        $b = 1/$b;
        $a = floor($b);
        $aux = $h1; $h1 = $a*$h1+$h2; $h2 = $aux;
        $aux = $k1; $k1 = $a*$k1+$k2; $k2 = $aux;
        $b = $b-$a;
    } while (abs($n-$h1/$k1) > $n*$tolerance);

    return "$h1/$k1";
}
?>
</body>
</html>