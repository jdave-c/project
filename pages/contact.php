<?php
    session_start();

    // --- DATABASE CONFIGURATION ---
    $servername = "localhost";
    $username = "root";
    $password = "root"; 
    $dbname = "contacts_db"; 
    $tableName = "contact_messages"; 

    // Create Connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $message = '';
    $message_type = '';

    // --- HANDLE FORM SUBMISSION ---
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
        
        // 1. Sanitize Inputs
        $name = $conn->real_escape_string(trim($_POST['name']));
        $email = $conn->real_escape_string(trim($_POST['email']));
        $phone = $conn->real_escape_string(trim($_POST['phone']));
        $msg_content = $conn->real_escape_string(trim($_POST['message']));

        // 2. Validate
        if (empty($name) || empty($email) || empty($phone) || empty($msg_content)) {
            $message = "Please fill in all fields.";
            $message_type = "error";
        } else {
            // 3. Insert into Database
            $sql = "INSERT INTO $tableName (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$msg_content')";

            if ($conn->query($sql) === TRUE) {
                $message = "Message sent successfully! We will contact you shortly.";
                $message_type = "success";
                
                // Clear form inputs
                $name = $email = $phone = $msg_content = "";
            } else {
                $message = "Error: " . $conn->error;
                $message_type = "error";
            }
        }
    }
?>

  
  <style>
      .success-message { color: #155724; background-color: #d4edda; padding: 10px; margin-bottom: 15px; border: 1px solid #c3e6cb; border-radius: 4px; }
      .error-message { color: #721c24; background-color: #f8d7da; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb; border-radius: 4px; }
  </style>
</head>
<body>


  <section class="content">
    <h2>Get in Touch</h2>
    
    <?php if ($message): ?>
        <div class="<?php echo $message_type == 'success' ? 'success-message' : 'error-message'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="contact-section">
      <div class="contact-info">
        <p><strong>Location:</strong> Iloilo City, Philippines</p>
        <p><strong>Phone:</strong> +63 912 345 6789</p>
        <p><strong>Email:</strong> daev.ps@gmail.com</p>
      </div>

      <form id="contactForm" method="POST" action="">
        <input type="text" name="name" id="name" placeholder="Your Name" required value="<?php echo isset($name) && $message_type != 'success' ? htmlspecialchars($name) : ''; ?>">
        <input type="email" name="email" id="email" placeholder="Your Email" required value="<?php echo isset($email) && $message_type != 'success' ? htmlspecialchars($email) : ''; ?>">
        <input type="text" name="phone" id="phone" placeholder="Your Contact Number" required value="<?php echo isset($phone) && $message_type != 'success' ? htmlspecialchars($phone) : ''; ?>">
        <textarea name="message" id="message" placeholder="Your Message" required><?php echo isset($msg_content) && $message_type != 'success' ? htmlspecialchars($msg_content) : ''; ?></textarea>
        
        <button type="submit" name="send_message" class="btn">Send Message</button>
      </form>
    </div>
  </section>

  <?php $conn->close(); ?>
</body>
</html>