<?php
    session_start();
    
    // --- DATABASE CONFIGURATION ---
    $servername = "localhost";
    $username = "root";
    $password = "root"; 
    $dbname = "testimonials_db";
    $tableName = "testimonials"; 

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // [REMOVED AUTO-CREATE TABLE LOGIC]

    $message = '';
    $message_type = '';

    // --- DETERMINE CURRENT ACTION (View, Create, or Update) ---
    // If no action is set, default to 'view' (The button page)
    $action = $_GET['action'] ?? 'view';

    // =========================================================
    //  HANDLE FORM SUBMISSIONS (POST)
    // =========================================================
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        // --- LOGIC FOR CREATING NEW TESTIMONIAL ---
        if (isset($_POST['create_testimonial'])) {
            // Anti-Spam check
            if (isset($_SESSION['last_submit_time']) && (time() - $_SESSION['last_submit_time']) < 2) {
                $message = 'Please wait a moment before submitting again.';
                $message_type = 'error';
            } else {
                $name = $conn->real_escape_string(trim($_POST['name']));
                $statement = $conn->real_escape_string(trim($_POST['statement']));

                if (empty($name) || empty($statement)) {
                    $message = 'Please fill in all fields.';
                    $message_type = 'error';
                } else {
                    // Duplicate Check
                    $check = $conn->query("SELECT id FROM $tableName WHERE name = '$name' AND statement = '$statement'");
                    if ($check && $check->num_rows > 0) {
                        $message = 'This testimonial already exists.';
                        $message_type = 'error';
                    } else {
                        // Insert
                        $sql = "INSERT INTO $tableName (name, statement) VALUES ('$name', '$statement')";
                        if ($conn->query($sql)) {
                            $_SESSION['success_message'] = 'Thank you! Your testimonial has been posted.';
                            // Redirect back to the MAIN LIST view
                            header("Location: " . strtok($_SERVER["REQUEST_URI"], '?') . "?page=testimonials");
                            exit();
                        } else {
                            $message = 'Error: ' . $conn->error;
                            $message_type = 'error';
                        }
                    }
                }
            }
        }

        // --- LOGIC FOR UPDATING EXISTING TESTIMONIAL ---
        if (isset($_POST['update_testimonial'])) {
            $name = $conn->real_escape_string(trim($_POST['name']));
            $new_statement = $conn->real_escape_string(trim($_POST['statement']));

            if (empty($name) || empty($new_statement)) {
                $message = 'Please fill in all fields.';
                $message_type = 'error';
            } else {
                // Verify user exists first by Name
                $check = $conn->query("SELECT id FROM $tableName WHERE name = '$name'");
                if ($check && $check->num_rows > 0) {
                    // Update the statement for this Name
                    $update_sql = "UPDATE $tableName SET statement = '$new_statement' WHERE name = '$name'";
                    if ($conn->query($update_sql)) {
                        $_SESSION['success_message'] = 'Your testimonial has been updated successfully!';
                        // Redirect back to the MAIN LIST view
                        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?') . "?page=testimonials");
                        exit();
                    } else {
                        $message = 'Error updating record: ' . $conn->error;
                        $message_type = 'error';
                    }
                } else {
                    $message = 'Sorry, we could not find a testimonial under that name.';
                    $message_type = 'error';
                }
            }
        }
    }

    // Display Success Message from redirect
    if (isset($_SESSION['success_message'])) {
        $message = $_SESSION['success_message'];
        $message_type = 'success';
        unset($_SESSION['success_message']);
    }

    // Retrieve Data for the List View
    $db_testimonials = $conn->query("SELECT name, statement FROM $tableName ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Testimonials</title>
    <style>
        /* --- GENERAL STYLES --- */
        .content { max-width: 1200px; margin: 0 auto; padding: 20px; font-family: 'Poppins', sans-serif; }
        h2 { text-align: center; color: #72bfb6; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 40px; }
        
        /* --- MESSAGES --- */
        .success-message { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .error-message { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center; }

        /* --- ACTION BUTTONS (The two big buttons) --- */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-bottom: 60px;
        }
        .action-btn {
            background-color: #f3b9b0; /* Peachy Pink */
            color: #000;
            border: none;
            padding: 20px 40px;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s, background-color 0.2s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .action-btn:hover {
            transform: translateY(-3px);
            background-color: #f7c5be;
        }

        /* --- FORMS (Create & Update) --- */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        .form-group { margin-bottom: 20px; }
        input[type="text"], textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box; 
        }
        .submit-btn {
            background-color: #72bfb6; /* Teal */
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
        }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #777; text-decoration: none; }

        /* --- TESTIMONIAL GRID (2 Columns) --- */
        .testimonials-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 Columns */
            gap: 20px;
        }
        .testimonial-card {
            background-color: #ffe4e6; /* Light Pink background */
            padding: 25px;
            border-left: 5px solid #72bfb6; /* Teal accent */
            border-radius: 8px;
            position: relative;
        }
        .testimonial-text {
            font-style: italic;
            color: #555;
            margin-bottom: 15px;
            display: block;
        }
        .testimonial-author {
            display: block;
            text-align: right;
            font-weight: bold;
            color: #72bfb6;
        }

        /* Responsive: Stack columns on mobile */
        @media (max-width: 768px) {
            .testimonials-grid { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; align-items: center; gap: 20px; }
        }
    </style>
</head>
<body>

<section class="content">
    
    <?php if ($message): ?>
        <div class="<?php echo $message_type == 'success' ? 'success-message' : 'error-message'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($action == 'create'): ?>
        <h2>Share Your Story</h2>
        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <textarea name="statement" placeholder="Write your experience here..." rows="6" required></textarea>
                </div>
                <button type="submit" name="create_testimonial" class="submit-btn">Submit Testimonial</button>
            </form>
            <a href="?page=testimonials" class="back-link">← Back to Testimonials</a>
        </div>

    <?php elseif ($action == 'update'): ?>
        <h2>Update Your Story</h2>
        <div class="form-container">
            <div style="background-color: #fff3cd; padding: 10px; margin-bottom: 20px; border-radius: 5px; font-size: 14px;">
                <strong>Note:</strong> Enter the name you used previously to find and update your testimonial.
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Enter Your Name (to find your post)" required>
                </div>
                <div class="form-group">
                    <textarea name="statement" placeholder="Write your NEW updated experience..." rows="6" required></textarea>
                </div>
                <button type="submit" name="update_testimonial" class="submit-btn">Update Testimonial</button>
            </form>
            <a href="?page=testimonials" class="back-link">← Back to Testimonials</a>
        </div>

    <?php else: ?>
        <h2>Client's Testimonials</h2>

        <div class="action-buttons">
            <a href="?page=testimonials&action=create" class="action-btn">Tell us your experience!</a>
            <a href="?page=testimonials&action=update" class="action-btn">Update us on your experience!</a>
        </div>

        <div class="testimonials-grid">
            
            <?php
            if ($db_testimonials && $db_testimonials->num_rows > 0) {
                while ($row = $db_testimonials->fetch_assoc()) {
                    echo '<div class="testimonial-card">';
                    echo '<span class="testimonial-text">"' . htmlspecialchars($row['statement']) . '"</span>';
                    echo '<span class="testimonial-author">- ' . htmlspecialchars($row['name']) . '</span>';
                    echo '</div>';
                }
            }
            ?>

            <div class="testimonial-card">
                <span class="testimonial-text">"Wow! This must be more reliable than other services"</span>
                <span class="testimonial-author">- Diwata Paris</span>
            </div>
            
            <div class="testimonial-card">
                <span class="testimonial-text">"Hello! If you're reading this, I must say that you land to the right website. This owner helps me to get my new Himalayan Bag"</span>
                <span class="testimonial-author">- Ashanti</span>
            </div>

            <div class="testimonial-card">
                <span class="testimonial-text">"this is the best feeling"</span>
                <span class="testimonial-author">- RARA</span>
            </div>

            <div class="testimonial-card">
                <span class="testimonial-text">"Love the service!"</span>
                <span class="testimonial-author">- deru</span>
            </div>

            <div class="testimonial-card">
                <span class="testimonial-text">"The service is okay and never dissapoints me as a client! Kudos to daev"</span>
                <span class="testimonial-author">- Anonymous</span>
            </div>

             <div class="testimonial-card">
                <span class="testimonial-text">"Daev helped me redefine my wardrobe — I've never felt more confident in my style!"</span>
                <span class="testimonial-author">- Andrea P.</span>
            </div>

        </div>
    <?php endif; ?>

</section>

<?php $conn->close(); ?>
</body>
</html>