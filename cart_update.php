<?php

    require("PHPMailer-master/src/PHPMailer.php");
require("PHPMailer-master/src/Exception.php");

require("PHPMailer-master/src/SMTP.php");
if($_SERVER["REQUEST_METHOD"] == "POST"){

    session_start();
 
    // Check if the user is logged in, if not then redirect him to login page
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
        $logediin=false;
    }else{
        $logediin=true;
    }

    if($logediin==false){
        echo "login";

    }else{
                require_once "database/config.php";

                switch ($_POST['task']) {
                    case 'delete':
                        //============================================================================DELETE=============================================================================
                        $CartID = $_POST['ID'];
            
                        $sql = "DELETE FROM cart WHERE ID = $CartID";
                        mysqli_query($link, $sql);
                        echo mysqli_error($link);
        
                        $sql = "SELECT products.Image, products.Price, products.Name, products.ID, cart.Quantity, cart.ID AS cart FROM cart INNER JOIN products ON cart.ProductID = products.ID where cart.CustomerEmail = '$_SESSION[email]'
                        UNION
                        SELECT custompc.Image, custompc.Price, custompc.Name, custompc.ID, cart.Quantity, cart.ID AS cart FROM cart INNER JOIN custompc ON cart.ProductID = custompc.ID where cart.CustomerEmail = '$_SESSION[email]';
                        ";

                        $result = mysqli_query($link, $sql);
                    
                        if($result = mysqli_query($link, $sql)) {
                            if(mysqli_num_rows($result)>0){
                                $output = '';
                                while($row = mysqli_fetch_assoc($result)){
                                    $output .='  
                                            <div class="row border shadow p-3 mb-3 bg-white rounded" >
                                            <div class="col-3 bg-light">
                                                <img src="'.$row['Image'].'" alt="" width="100%">
                                            </div>
                                            <div class="col-6">
                                                <p class="card-text">'.$row['Name'].'</p><h6>Quantity 
                                                <select name="'.$row['ID'].'" id="'.$row['cart'].'" onchange="cartUpdate(this)" disabled>
                                                    <option value="'.$row['Quantity'].'" disabled selected>'.$row['Quantity'].'</option>
                                                    <option value=1>1</option>
                                                    <option value=2>2</option>
                                                    <option value=3>3</option>
                                                </select>
                                                </h6><h5>RS:'.$row['Price'].'</h5>
                                            </div>
                                            <div class="col-3">
                                                <button type="button" class="btn btn-warning mb-2" value="'.$row['cart'].'" onclick="cartEnable(this)">Edit</button><br>
                                                <button type="button" class="btn btn-danger mb-2" value="'.$row['cart'].'" onclick="cartDelete(this)">Delete</button>
                                                <button type="button" class="btn btn-success mb-2" value="'.$row['ID'].'&&'.$row['Name'].'&&'.$row['Price'].'&&'.$row['cart'].'" onclick="cartBuy(this)">Proceed to Checkout</button>
                                            </div>
                                        </div>
                                        ';
                                }
                                echo $output;
                            }
                            else{
                                echo "nothing";
                            }
                        }
                        else{
                            echo mysqli_error($link);
                        }
                      break;
                    case 'order':
                        echo 'ATTTTTTTTTTTT Start';
                       $cart_id = $_POST['id'];  // or use POST

                        // 1. Fetch product_id and quantity from cart table
                        $cart_sql = "SELECT productid, quantity, customeremail 
                                    FROM cart 
                                    WHERE id = '$cart_id' LIMIT 1";

                        $cart_result = mysqli_query($link, $cart_sql);

                        if (!$cart_result || mysqli_num_rows($cart_result) == 0) {
                            die("Cart item not found.");
                        }

                        $cart_row = mysqli_fetch_assoc($cart_result);
                        $product_id = $cart_row['productid'];
                        $quantity   = $cart_row['quantity'];
                        $email      = $cart_row['customeremail'];


                        // 2. Fetch product details from products table
                        $product_sql = "SELECT name, price, category 
                                        FROM products 
                                        WHERE id = '$product_id' LIMIT 1";

                        $product_result = mysqli_query($link, $product_sql);

                        if (!$product_result || mysqli_num_rows($product_result) == 0) {
                            die("Product not found.");
                        }

                        $product_row   = mysqli_fetch_assoc($product_result);
                        $product_name  = $product_row['name'];
                        $product_price = $product_row['price'];
                        $category      = $product_row['category'];


                        // 3. Calculate total amount
                        $total_amount = $product_price * $quantity;


                        // 4. Insert into orders table
                        $order_sql = "INSERT INTO orders (ItemID, Quantity, TotalAmount, CustomerEmail, DeliveryState, Date)
                                    VALUES ('$product_id', '$quantity', '$total_amount', '$email', 'pending', NOW())";

                        $order_result = mysqli_query($link, $order_sql);
                        $mail = new PHPMailer\PHPMailer\PHPMailer();
                        $mail->isSMTP(); 
                        $mail->SMTPDebug = 0; // 0 = off (for production use) - 1 = client messages - 2 = client and server messages
                        $mail->Host = "smtp.gmail.com"; // use $mail->Host = gethostbyname('smtp.gmail.com'); // if your network does not support SMTP over IPv6
                        $mail->Port = 587; // TLS only
                        $mail->SMTPSecure = 'tls'; // ssl is deprecated
                        $mail->SMTPAuth = true;
                        $mail->Username = 'bhanwarpreetkaur002@algomau.ca'; // email
                        $mail->Password = 'hlrttbljscqnxntm'; // password
                        $mail->setFrom('bhanwarpreetkaur002@algomau.ca', 'Algoma Computers'); // From email and name
                        $mail->addAddress($_SESSION["email"], 'Order Booked'); // to email and name
                        $mail->Subject = 'Order booked';
                        $mail->msgHTML("Your Order has been booked"); //$mail->msgHTML(file_get_contents('contents.html'), __DIR__); //Read an HTML message body from an external file, convert referenced images to embedded,
                        $mail->AltBody = 'HTML messaging not supported'; // If html emails is not supported by the receiver, show this body
                        // $mail->addAttachment('images/phpmailer_mini.png'); //Attach an image file
                        $mail->SMTPOptions = array(
                                            'ssl' => array(
                                                'verify_peer' => false,
                                                'verify_peer_name' => false,
                                                'allow_self_signed' => true
                                            )
                                        );
                        if(!$mail->send()){
                            echo '<script>alert("invalid email address...")</script>';
                        }else{
                            echo '<script>alert("Yor order has been booked...")</script>';
                            echo "Message sent!";
                            header("location: index.php");
                                    }

                        break;
                    case 'update':
                      //============================================================================DELETE=============================================================================
                        $quantity = $_POST["quantity"];
                        $productID = $_POST["ID"];
                        $sql = "UPDATE cart SET Quantity='$quantity' WHERE CustomerEmail='$_SESSION[email]' AND ProductID='$productID' ; ";
                
                        if(mysqli_query($link, $sql)) {
                            echo "Successfully Updated";
                        }
                        else{
                            echo mysqli_error($link);
                        }
                      break;
                    case 'userUpdate':
                    //============================================================================DELETE=============================================================================
                        $address = $_POST['address'];
                        $address2 = $_POST['address2'];
                        $city = $_POST['city'];
                        $phone = $_POST['phone'];

                
                        $sql = "UPDATE users SET AddressLine1='$address',AddressLine2='$address2', City='$city', Phone=$phone WHERE Email='$_SESSION[email]'";
                
                        if(mysqli_query($link, $sql)) {
                            echo "Updated successfully";
                        }
                        else{
                            echo mysqli_error($link);
                        }
                    break;
                  }

    }


}

?>