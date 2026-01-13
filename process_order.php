<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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
    
    include 'header.php';
    //GET data from form submission
    $firstName = trim($_GET['firstName']);
    $lastName = trim($_GET['lastName']);
    $specInst = trim($_GET['specInst']);
    $pickupTime = $_GET['pickup_time'];
    $qtyData = $_GET['qty']; //associative array of select elements where itemID is mapped to quantity of item

    echo "<h1>Order Summary</h1>";

    $subtotal = 0.0;
    $products = []; //array of all available food items
    $sql = "SELECT itemID, item, price FROM menu"; // retreive necessary data from DB
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        $products[$row['itemID']] = $row; // associative array where id is mapped to other data about the item in DB
    }

    foreach($qtyData as $id => $qty){
        if($qty == 0) continue; // skip items not ordered
        // create variables for things we need to display
        $itemName = $products[$id]['item'];
        $unitPrice = $products[$id]['price'];
        $itemTotal = (float)$unitPrice * $qty;
        $subtotal += $itemTotal;
        //display data
        echo "<h2>$itemName </h2>";
        echo "<p>Quantity: $qty </p>";
        echo "<p>Unit price: $" . number_format($unitPrice, 2) . "</p>";
        echo "<p>Line total: $" . number_format($itemTotal, 2) . "</p>";
    }

    $taxRate = 0.0625;
    $tax   = $subtotal * $taxRate;
    $total = $subtotal + $tax;

    echo "<h2>Order Totals</h2>";
    echo "<p>Subtotal: $" . number_format($subtotal, 2) . "</p>";
    echo "<p>Tax (6.25%): $" . number_format($tax, 2) . "</p>";
    echo "<p><strong>Total: $" . number_format($total, 2) . "</strong></p>";


    echo "<h2>Pickup Details</h2>";
    echo "<p>Pickup time: " . htmlspecialchars($pickupTime) . "</p>";

    echo "<p>Name: " . htmlspecialchars($firstName . " " . $lastName) . "</p>";

    
    echo "<p>Special Instructions:</p>";
    if(!$specInst) echo "<p>none</p>";
    else echo "<p>" . nl2br(htmlspecialchars($specInst)) . "</p>";

    $conn->close();






    
    
    ?>
</body>
</html>