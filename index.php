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
    
    echo "Niko classss!!!!<br>";

    //Handling form submission

    $username = $_POST['username'];
    echo $username;
    
    ?>
</body>
</html>