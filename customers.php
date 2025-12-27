<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customers</title>
  <link rel="stylesheet" href="customers.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
  <div class="container">
    <h1>Our Valued Customers</h1>
    <div class="customer-grid">
      <?php
        $sql =  "SELECT first_name, last_name, email, city, created_at FROM final";
        $result = $conn->query($sql);

        if (!$result) {
            die("SQL Error: " . $conn->error);
        }

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $firstName = $row['first_name'];
                $lastName = $row['last_name'];
                $name = $firstName . " " . $lastName;
                $email = $row['email'];
                $city = $row['city'];
                $joined = $row['created_at'] ?? "Unknown";
                $firstLetter = strtoupper(substr($firstName, 0, 1));
                $gradientClass = 'bg-' . $firstLetter;

                echo "
                  <div class='card'>
                    <div class='card-inner'>
                      <div class='card-front'>
                        <div class='avatar $gradientClass' data-tooltip='$name'>
                          $firstLetter
                        </div>
                        <h2>$name</h2>
                      </div>
                      <div class='card-back'>
                        <h3>$name</h3>
                        <p>Email: $email</p>
                        <p>City: $city</p>
                        <p>Joined: $joined</p>
                      </div>
                    </div>
                  </div>
                ";
            }
        } else {
            echo "<p>No customers found.</p>";
        }

        $conn->close();
      ?>
    </div>
  </div>
</body>
</html>
