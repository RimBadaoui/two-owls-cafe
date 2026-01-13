<?php

$servername = "localhost"; 
$username = "ugu3rh6sfkohl";
$password = "rimbadaoui";
$dbname = "dbzizpryvpif5a";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error);
}

// include the header
include 'header.php';

// use echo to write html code for the form
echo "<form method='get' action='process_order.php' id='form' onsubmit='return validateForm()'>";
    // query to retrieve all data from the database
    $sql = "SELECT * FROM menu";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()){
        // variables for pieces of data
        $id = $row['itemID'];
        $item = $row['item'];
        $price = $row['price'];
        $desc = $row['description'];
        // create box for each item containing name, description, price, and image
        echo "<div style='display:flex; justify-content:space-between; border:1px solid black; border-radius:15px; padding:10px; max-width:80%; margin:0 auto;'>";
            echo "<div><h3>$item</h3></div>";
            echo "<div><p>$desc</p></div>";
            echo "<div><p>Price: $" . number_format($price, 2) . "</p></div>";
            echo "<div><label for='qty[$id]'><br>Quantity</label>";
            echo "<select name='qty[$id]'>";
            for ($i = 0; $i <= 10; $i++) {
                echo "<option value='$i'>$i</option>";
            }
            echo "</select></div>";
            echo "<img src='" . $row['image'] . "' style='height:100px; width:auto;'>";
        echo "</div><br>";
    } 
    // box for name and special intstructions followed by submit button
    echo "<div class='moreData' style='line-height: 3; display:flex; justify-content:space-between; border:1px solid black; border-radius:15px; padding:10px; max-width:80%; margin:0 auto;'>
            <label for='firstName'>First Name:</label>
            <input type='text' id='firstName' name='firstName'>

            <label for='lastName'>Last Name:</label>
            <input type='text' id='lastName' name='lastName'>

            <label for='specInst'>Special Instructions:</label>
            <textarea id='specInst' name='specInst'></textarea><br>

            <input type='hidden' name='pickup_time'>
          </div>

          <div style='text-align:center; margin-top:10px;'><button type='submit' value='Submit' name='submitBtn' id='submitBtn'>Submit Order</button></div>
          ";
echo "</form>";

$conn->close();
?>

<script>
    // function for validating the form before submitting
    function validateForm(){

        const form = document.getElementById("form");
        const selects = document.querySelectorAll("select");
        const first = document.getElementById("firstName").value.trim();
        const last = document.getElementById("lastName").value.trim();
        
        // ensure something was ordered
        let orderedSomething = false;
        selects.forEach(sel => {
            console.log(sel.name);
            if (parseInt(sel.value) > 0){
                orderedSomething = true;
            }
        });

        if (!orderedSomething){
            alert("Don't be shy, order what your heart desires!");
            return false;
        }
        
        //ensure full name given
        if (!first || !last){
            alert("Please enter both your first and last name.");
            return false;
        } 

        // set pickup time to 20 minutes after submission 
        const now = new Date();
        now.setMinutes(now.getMinutes() + 20);
        const pickupTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });;
        document.querySelector("input[name='pickup_time']").value = pickupTime;

        // if all necessary info given, submit
        return true;
    };
</script>


