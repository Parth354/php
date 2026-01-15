<h1><?php
require("vendor/autoload.php");
echo ("Hello World!");
?></h1>

<!-- ALternative method -->
 <?= "Hello World without the echo shorthand"?>

 <!-- Name Variables -->
<?php 
$title = "Good Morning" ?>
<?= $title ?>
<p><?= gettype($title)?></p>

<!-- Type Casting -->
 <?=$title = (int)$title ?>
 <h1><?=gettype($title)?></h1>

 <!-- Type Juggling and coercion in php : when we accidentlfy 
  mix different data type php automatically fallbacks and 
  chooses a uniform data type -->

<?php 
$marks = 10*"10" 
?>
<?= $marks ?>
<br>
<?php 
$marks1 = 10+"10" ;
?>
<?= $marks1 ?>
<!-- String Concatenation -->
 <br>
<?php 
$marks2 = "10"."10";
?>
<?= $marks2 ?>

<?php 
$title="My Blog";
$posts = 10;
$posts .= " Posts"
?>
<h1><?= $title?></h1>
<h4><?= $posts?></h4>

<!-- String Interpolation -->
<!-- Only possible in the double quotes -->
<?php 
$movies = "$posts movies"
?>
<br>
<?= $movies ?>

<!-- Global constant : define statement is executed at the rurntime -->
<?php 
define("BEST_MOVIE","Avengers: Infinity War");
const WORST_MOVIE= "Thugs of Hindustan";
$hasMoreMovies=true;
?>
<br>
<?= BEST_MOVIE?>
<h3>
<?= WORST_MOVIE?>
</h3>
<?php
var_dump( $hasMoreMovies );
?>
<!-- Var dump do not require explicit echo to output
value and used in debugging -->

<!-- Conditionals in php -->

<?php 
if($hasMoreMovies) {
    echo "More Movies Available";
}elseif( $movies == "") {
    echo "";
}else{
    echo "";
}
?>

<br>
<?php if($hasMoreMovies):?>
    Hello this will execute all the commands within this angular brackets
    <br><br>
    <?php if (BEST_MOVIE === "Avengers Infinity War") :?>
        Watch End Game its available on our platform.
    <?php elseif (BEST_MOVIE === "") :?>
        MOre Movie Options are available
    <?php else: ?>
        Our Recommendation System is Under Examination and will recomend the best movies
    <?php endif?>    
<?php endif?>


<!-- Ternary Operator -->
 <br>
 <?php echo $hasMoreMovies ? "More Movies ":""?>

<!-- Switch Statements : Similar to cpp : switch don't do strict check-->
<!-- Match Statements : Does strict check-->
 <?php 
 $message =  match($marks) {
    10=>"Aur Padh",
    20=>"Sooja Jaakr",
    40,100=>"Pyaare bete tu thakta nhi",
    default=>"Kya baat kya baat"
 };
 ?>
 <br><br>
 <?= $message?>

 <!-- Creating the Arrays in PHP and forEach Statement -->
<?php 
$tags=["php", "docker","$marks1 maths"];
?>
<br>
<?php foreach($tags as $tag){
    echo " $tag <br>";
}
?>
<?php foreach($tags as $keys => $tag){
    echo "$keys => $tag <br>";
}
?>

<?php
$name ='My Blog';
$games =  [
    'name' => 'How to play basket in 2 mins',
    'content' => 'No shortcuts'
];
$movies =[
    [
        'name'=> 'Hey hey',
        'content'=> 'I want to go to USA'   
     ]
];
$totalGames = count($games);
?>
<h3><?= $games['name'] ?></h3>
<p><?= $games['content'] ?></p>

<!-- We can also have nested arrays -->

<!-- for loop -->
<?php 
 for($i = 0; $i < count($movies); $i++){
     var_dump($movies[$i]);
     if(str_contains($movies[$i]['name'],'Hey')){
        echo 'Break';
        break;
    }
 }
 ?>

 <!-- Creating a function in php : create the function in the top of the file -->
  <?php
  function getPosts()
  {
    // functions cannot access the variables outside the function and the variables inside the function cannot be accessed outside
    return [
        [
            'name'=> 'Post1',
            'content'=> 'Best Post'
        ],
        [
            'name'=> 'Post2',
            'content'=> 'Worst Post'
        ]
    ];
  };
// Type coercion
  function getSqaure(int $n):int{
    return $n * $n;
  };
  ?>
  
  <br>
  <?php 
  $posts = getPosts();
    foreach($posts as $key => $post):?>
    <h1><?= $post['name']?></h1>
    <p><?= $post['content']?></p>
  <?php endforeach?>

  <?= $square = getSqaure(10);?>


<!-- declare(strict_types =1 ) : it raises error if the required type is not recieved -->

<!-- Including and requiring file in php -->
 <!--  we have two ways to include the php files
   both are Language construct Include -->

<!-- Requires the file to exist where as include doesn't -->
<br><br>
<?php require('src/functions.php') ?>
<?= printFromDifferentFile() ?>

<!-- Create and instantiate classes in php -->
<!-- php 
require('Author.php') ;
use App\Author as Author;
?> -->
<?php
$author = new App\Author('Parth Bajaj',12);
?>

<!-- we php autoloader composer to autoload the files in the php -->