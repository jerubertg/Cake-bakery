<?php
// Include the FPDF library (make sure the path is correct)
require('fpdf/fpdf.php'); // Adjust the path if necessary

// Database connection (replace with your actual database details)
$servername = "localhost";
$username = "root";  // Your DB username
$password = "";  // Your DB password
$dbname = "cakebakery1";  // Your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the "Save as PDF" button is clicked
if (isset($_POST['save_pdf'])) {
    // Fetch feedback from the database
    $sql = "SELECT * FROM feedback ORDER BY submitted_at DESC";
    $result = $conn->query($sql);

    // Initialize FPDF document
    $pdf = new FPDF('l');
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);

    // Set the title
    $pdf->Cell(200, 10, 'Feedbacks', 0, 1, 'C');
    $pdf->Ln(10);

    // Add table headers
    $pdf->Cell(30, 10, 'ID', 1);
    $pdf->Cell(60, 10, 'Name', 1);
    $pdf->Cell(30, 10, 'Mood', 1);
    $pdf->Cell(60, 10, 'Feedback', 1);
    $pdf->Cell(40, 10, 'Date Submitted', 1);
    $pdf->Ln();

    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(30, 10, $row["id"], 1);
        $pdf->Cell(60, 10, $row["name"], 1);
        $pdf->Cell(30, 10, $row["mood"], 1);
        $pdf->Cell(60, 10, $row["feedback"], 1);
        $pdf->Cell(40, 10, $row["submitted_at"], 1);
        $pdf->Ln();
    }

    // Output the PDF as a file (downloadable)
    $pdf->Output('D', 'feedbacks.pdf');
    exit(); // Ensures no further script execution
}

// Fetch feedback from the database
$sql = "SELECT * FROM feedback ORDER BY submitted_at DESC";
$result = $conn->query($sql);

// Check if there are any results
if ($result->num_rows > 0) {
    echo "<style>
        h1 {
            font-family: 'Arial', sans-serif;
            padding: 100px;
            background-color: #f7a6b8;
            color: #f54f6d;
            align-items: center;
            display: flex;
        }
        table {
            font-family: 'Arial', sans-serif;
            width: 1195px;
            padding: 100px;
            align-items: center;
            border: none;
            justify-content: space-between;
        }
        tr {
            font-family: 'Arial', sans-serif;
            border: none;
            color: #f54f6d;
        }
        td, th {
            font-family: 'Arial', sans-serif;
            border-color: #f54f6d;
            color: #f54f6d;
        }
        a {
            padding: 700px;
            align-items: center;
        }
        button
        {
         background-color: #f7a6b8;
    color: white;
    padding: 5px 10px;
    margin-left:1010px;
    font-size: 20px;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s;
    
        }
    button:hover
    {
     background-color: #f54f6d;
    }
    </style>";

    echo "<h1>Feedbacks</h1>";
    echo "<form method='POST'>
            <button type='submit' name='save_pdf' class='btn btn-primary'>Save as PDF</button>
          </form>";
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Mood</th>
                <th>Feedback</th>
                <th>Date Submitted</th>
            </tr>";

    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["name"] . "</td>
                <td>" . $row["mood"] . "</td>
                <td>" . $row["feedback"] . "</td>
                <td>" . $row["submitted_at"] . "</td>
            </tr>";
    }
    echo "</table>";
} else {
    echo "No feedback found!";
}

$conn->close();
?>

<!-- Optionally, you can add a logout button or link to log out of the admin panel -->

