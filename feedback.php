<?php
// Database connection
$host = "localhost";
$user = "root"; // change if your DB user is different
$pass = "";     // change if your DB password is set
$dbname = "missocc";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch PFC names for dropdown
$pfcOptions = "";
$sql = "SELECT pfc_id, pfc_name FROM PFC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $pfcOptions .= "<option value='" . $row['pfc_id'] . "'>" . $row['pfc_name'] . "</option>";
}

// Fetch ratings for dropdown
$ratingOptions = "";
$sql = "SELECT rating_id, rating_name FROM ratings";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $ratingOptions .= "<option value='" . $row['rating_id'] . "'>" . $row['rating_name'] . "</option>";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if rating_id is set before using it
    $pfc_id = $_POST['pfc_id'];
    $rating_id = isset($_POST['rating_id']) ? $_POST['rating_id'] : NULL; // Use NULL if rating_id is not set
    $firstname = $_POST['firstname'];
    $middlename = !empty($_POST['middlename']) ? $_POST['middlename'] : NULL;
    $lastname = $_POST['lastname'];
    $message = $_POST['message'];

    // Check if all required fields are filled
    if ($pfc_id && $firstname && $lastname && $message && $rating_id) {
        $stmt = $conn->prepare("INSERT INTO feedbacks (pfc_id, rating_id, firstname, middlename, lastname, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissss", $pfc_id, $rating_id, $firstname, $middlename, $lastname, $message);

        if ($stmt->execute()) {
            echo "<script>alert('Feedback submitted successfully!');</script>";
        } else {
            echo "<script>alert('Error submitting feedback.');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill in all the required fields.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback - Misamis Occidental Tourism</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('shesh.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      padding-top: 70px;
    }
    .form-container {
      background-color: rgba(0,0,0,0.7);
      padding: 30px;
      border-radius: 10px;
      color: white;
      width: 100%;
      max-width: 600px;
      margin: auto;
    }
    .back-button {
      margin-top: 20px;
      background-color: #6c757d; /* Gray background */
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      display: inline-block;
      width: 100%;
      text-align: center;
    }
    .back-button:hover {
      background-color: #5a6268; /* Darker gray when hovering */
    }
    .form-container h2 {
      margin-bottom: 20px;
      font-size: 1.8rem;
    }
    .form-control {
      border-radius: 5px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="form-container">
    <h2 class="text-center mb-4">Submit Feedback</h2>
    <form action="" method="POST">
      <div class="mb-3">
        <label for="pfc_id" class="form-label">Select Place, Food, or Culture</label>
        <select class="form-select" name="pfc_id" required>
          <option value="">-- Choose an option --</option>
          <?= $pfcOptions ?>
        </select>
      </div>
      <div class="mb-3">
        <label for="rating_id" class="form-label">Select Rating</label>
        <select class="form-select" name="rating_id" required>
          <option value="">-- Choose a rating --</option>
          <?= $ratingOptions ?>
        </select>
      </div>
      <div class="mb-3">
        <input type="text" name="firstname" class="form-control" placeholder="First Name" required>
      </div>
      <div class="mb-3">
        <input type="text" name="middlename" class="form-control" placeholder="Middle Name (optional)">
      </div>
      <div class="mb-3">
        <input type="text" name="lastname" class="form-control" placeholder="Last Name" required>
      </div>
      <div class="mb-3">
        <textarea name="message" class="form-control" placeholder="Your Feedback" rows="5" required></textarea>
      </div>
      <button type="submit" class="btn btn-success w-100 mb-3">Submit Feedback</button>
    </form>

    <!-- Back Button to index.html -->
    <a href="index.html" class="back-button">Back to Home</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
