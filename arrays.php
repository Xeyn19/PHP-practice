<?php 
//INDEXED ARRAY
$fruits = ["Apple", "Banana", "Orange"];
echo $fruits[0] . "<br>";
$fruits[3] = "PineApple";
echo "<pre>";
var_dump($fruits);
echo "</pre>";

//Mixed Array 
$mixedArray = [15, "Apple" , true];
echo "<pre>";
var_dump($mixedArray);
echo "</pre>";

//ASSOCIATIVE ARRAY
$user = [
    "name" => "Edgar",
    "age" => 21,
    "hobbies" => ['Coding', "Basketball", "Growtopia"],
];
echo $user["name"] === "Edgar" ?  "Name Found! <br> Name: {$user['name']}" : "Name Not Found!";
echo "<br>";

echo $user["hobbies"][0] === "Coding"
?  "Hobbies Found! <br> Name: {$user['hobbies'][0]}" 
: "Hobbies Not Found!";

echo "<br>";
//FOR LOOP ARRAY
$fruitss = ["Apple", "Banana", "Cherry"];
foreach($fruitss as $fruit){
    echo $fruit . " ";
}
?>