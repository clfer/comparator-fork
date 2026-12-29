<?php // php case.php <checkout> <case>; prints ms per comparison and peak bytes of one comparison
require $argv[1].'/vendor/autoload.php';
$s=fn($n=20)=>array_map(fn($i)=>(object)['id'=>$i,'tags'=>['a','b',$i]],range(0,$n-1));
$o=fn($n,$d)=>array_map(fn($i)=>(object)['id'=>$i+$d],range(0,$n-1));
[$n,$a,$b]=match($argv[2]){
 'small'=>[300,$s(),$s()], 'string'=>[10,[1,$x=str_repeat('x',5_000_000)],['1',$x]], 'differ'=>[1,$o(10000,0),$o(10000,1)]};
$f=SebastianBergmann\Comparator\Factory::getInstance();
$run=function($a,$b) use($f){ try{$f->getComparatorFor($a,$b)->assertEquals($a,$b);}catch(SebastianBergmann\Comparator\ComparisonFailure){} };
$run($s(2),$s(2)); $run($o(2,0),$o(2,1)); $run([1],['1']); // load every class first
gc_collect_cycles(); memory_reset_peak_usage(); $m=memory_get_usage(); $t=hrtime(true); $run($a,$b); $one=hrtime(true)-$t; $peak=memory_get_peak_usage()-$m;
$t=hrtime(true); for($i=1;$i<$n;$i++) $run($a,$b); $all=$one+hrtime(true)-$t;
printf("%.6f %d\n",$all/1e6/$n,$peak);
