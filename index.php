<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><strong>Learning PHP</strong></h1>
        
  <!---form--->

<form action="" method="post">
    <label form="">Username:</label>
    <input type="text" placeholder="Enter username" name="username">
    <button type="submit">Submit</button>
<br>

    <?php
    echo "Hello Students<br>";
    
    echo "Be composed!!!!<br>";

    //Handling form submission

    $username = $_POST['username'];
    echo $username;
     
    //control statements

    $age = 20;

      //else statements

      if($age >= 18){
        echo "Age is" . $age.".That is an adult";

      }else{
        echo "That is a minor";
      }
    ?>

</body>
</html>