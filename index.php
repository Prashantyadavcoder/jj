 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Food Order — Fast & Fresh</title>

  <style>
    :root{
      --bg:#0f1115;
      --card:#181a1f;
      --accent:#ff9f1c;
      --accent2:#ff6b6b;
      --text-muted:#b0b3b8;
      --radius:16px;
    }

    *{box-sizing:border-box;}
    body{
      margin:0;
      background:var(--bg);
      font-family:"Poppins",Arial,Helvetica,sans-serif;
      color:#fff;
    }

    .wrapper{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:40px;
    }

    .card{
      display:grid;
      grid-template-columns: 1fr 500px;
      background:var(--card);
      border-radius:var(--radius);
      overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.6);
      width:min(1200px, 96%);
    }

    /* Left content */
    .left{
      padding:60px;
      display:flex;
      flex-direction:column;
      justify-content:center;
      gap:20px;
      background:linear-gradient(160deg,rgba(255,159,28,0.07),rgba(255,107,107,0.05));
    }
    .left h1{
      font-size:42px;
      margin:0;
      line-height:1.1;
    }
    .left p{
      font-size:18px;
      color:var(--text-muted);
      margin:0;
      max-width:48ch;
    }

    /* Right form */
    .right{
      padding:60px;
      display:flex;
      align-items:center;
      justify-content:center;
      background:linear-gradient(180deg,rgba(255,255,255,0.01),transparent);
    }

    form{
      width:100%;
      max-width:420px;
    }

    label{
      font-size:14px;
      font-weight:600;
      color:var(--text-muted);
      display:block;
      margin-bottom:6px;
    }

    input, textarea{
      width:100%;
      padding:14px 16px;
      margin-bottom:16px;
      border:none;
      border-radius:10px;
      background:#22252b;
      color:#fff;
      font-size:16px;
      outline:none;
      transition:all .2s ease;
    }
    input:focus, textarea:focus{
      background:#2a2e36;
      transform:translateY(-2px);
      box-shadow:0 6px 20px rgba(0,0,0,0.5),0 0 0 2px rgba(255,159,28,0.3);
    }

    textarea{min-height:120px;resize:vertical;}

    .btn{
      width:100%;
      padding:16px;
      background:linear-gradient(90deg,var(--accent),var(--accent2));
      color:#000;
      font-size:17px;
      font-weight:700;
      border:none;
      border-radius:12px;
      cursor:pointer;
      transition:transform .25s ease,box-shadow .25s ease;
    }
    .btn:hover{
      transform:translateY(-5px);
      box-shadow:0 15px 40px rgba(255,159,28,0.2);
    }

    @media(max-width:900px){
      .card{grid-template-columns:1fr;}
      .left,.right{padding:40px;}
      .left h1{font-size:32px;}
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">
      <!-- Left section -->
      <div class="left">
        <h1>Order Your Food<br><span style="color:var(--accent)">Fast & Easy</span></h1>
        <p>Hungry? Place your order in seconds. Simply enter your name, phone number, and describe your food order. We’ll save it in our system instantly.</p>
        <p style="color:var(--text-muted);font-size:15px;">Tip: You can mention dish names, quantity, and any special instructions (e.g. “extra cheese” or “less spicy”).</p>
      </div>

      <!-- Right section -->
      <div class="right">
        <form action="order.php" method="POST">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="username" placeholder="Enter your full name" required>

          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="+91 9876543210" required>

          <label for="order">Your Order</label>
          <textarea id="order" name="order_text" placeholder="Example: the royal thali, 1x Coke (medium)" required></textarea>

          <button type="submit" class="btn">Place Order</button>
        </form>
      </div>
    </div>
  </div>
 <?php
$servername = "localhost";
$username = "root";
$password = prashantyadavcoder@9675;
$dbname = "food_order_db";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = trim($_POST['username'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$order = trim($_POST['order_text'] ?? '');

// Validation
if($name==="" || $phone==="" || $order===""){
    echo "Please fill all required fields.";
    exit;
}

// Insert with prepared statement
$stmt = $conn->prepare("INSERT INTO orders (username, phone, order_text) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $phone, $order);

if($stmt->execute()){
    echo "<h2 style='text-align:center;color:green;'>✅ Order placed successfully!</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Place another order</a></p>";
}else{
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

</body>
</html>
