    <?php 
    $language = "PHP programming";
    
    echo "PHP is Great !!";
    echo $language;
        echo "<br>";

    // DATA TYPES
    //INTEGER
    $a = 5;
    echo "Integer: ";
    echo $a;
    echo "<br>";
    
    //FLOAT
    $a = 5.7;
    echo "Float: ";
    echo $a; 
    echo "<br>";

    // STRING
    $strings = "Xeyn In Da House!";
    echo "Strings: ";
    echo $strings;
    echo "<br>";

    //BOOLEAN 
    $boolean = true;
    echo "Boleean: ";
    echo $boolean;
    echo "<br>";

    //array
    $array = array(1, 2, "three");
    echo "Array: ";
    print_r($array);
    echo "<br>";
    echo "First Element : ";
    echo $array[0];
    echo "<br>";

    //ASSOCIATIVE ARRAY
    $associative_array = array("Name" => "Edgar" , "Age" => 21);
    echo "* Associative Array *";
    echo "<br>";
    echo "Name: ";
    echo $associative_array['Name'];
    echo "<br>";
    echo "Age: ";
    echo $associative_array['Age'];
    echo "<br>";
    echo "<br>";

    //OBJECTS
    class Video {
        public $title = "PHP practice!";
    }
    $my_practice = new Video;
    echo "*OBJECT* ";
    echo  "<br>";
    echo $my_practice -> title;

    //RESOURCE 
    $file_handle = fopen("hi.txt", "r");
    if (is_resource($file_handle)){
        echo "filehandle is resource";
    } 
  
    
    //TYPES OF CHECKING FOR DATA TYPES
    $string = "String to";
    $number = 23;
    if (is_string($string)) {
        echo "This is String: {$string}";
    }

    echo "<br>";

    if (is_int($number)){
        echo "This is Number: {$number}";
    }
    echo "<br>";
    echo "<br>";
    
    // IF else statement 
    echo "* IF ELSE STATEMENT *";
    echo "<br>";
    $chatgpt = "AI";
    if($chatgpt !== "AI"){
        echo "HINDI SYA AI TNGA!";
    } 
    else {
        echo "VALUE: {$chatgpt}";
        echo  "<br>";
        echo "AI PRE LUPIT!";
    }
    
    // SWTICH STATEMENT
    echo  "<br>";
    echo  "SWITCH STATEMENT";
    echo  "<br>";
    $number = 1;
    switch( $number === 1){
        case 1 : 
            echo "One!";
            break;
        case 2 :
            echo "Two!";
            break;
        default: 
            echo "IDK BRO!";
    }

    //while LOOP
    echo  "<br>";
    echo  "*WHILE LOOP*";
    echo  "<br>";
    echo  "*COUNT 1-10*";
    echo  "<br>";
    $number = 1;
    while($number !== 11){
            echo "$number <br>";
            $number ++;
    }
    echo "FINISH! <br>";
    
    // FOR LOOP
    echo "*FOR LOOP *<br>";
    for($n = 1; $n !== 5; $n++){
        echo "HELLO : {$n}! <br>";
    }
    echo "<br>";

    //FOR EACH LOOP 
    echo "*FOR EACH LOOP *<br>";
    $array_tol = array("Hi!", "Im", "a", "PROGRAMMER", "with", "3 Years Experiences");
    foreach($array_tol as $save_array){
        echo "$save_array <br> <br>";
    }
    echo"DONE! <br>";
    

    // FUNCTION 
    echo "<br>*Function* <br>";
    function bye ($name){
        echo "BYE {$name} <br> ";
    }
    bye("EVERYONE!");


    // Variable checking functions
    $name = "edgar";
    var_dump(is_string($name) ? "{$name} - string" : "Nah");
    echo "<br>";
    
    //check if variable exist using (isset).
    var_dump(isset($name));
    echo "<br>";
    
    // using if-else
    if(isset($name)){
        echo "variable exist!";
    }else{
        echo "variable not exist!";
    }
    echo "<br>";
   
    //using ternary operator
    echo isset($country) 
    ? "exist variable! <br>" 
    : "variable  not exist! <br>"
    ;


    var_dump(isset($country));
    echo "<br>";
    //OUTPUT : FALSE 
    //

    
    ?>
<!Doctype Html>

<head>
    <title>PHP First try</title>
</head>
<body>

</body>
</html>