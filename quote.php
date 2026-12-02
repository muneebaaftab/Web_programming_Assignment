<!-- Roll No: S3F23UBSCS039 -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Family Budget Quotation & Form Result</title>
</head>
<body>

    <h2>Family Expense Estimate / Fee Slip</h2>

    <?php
    // 1. Variables for 3 items
    $groceries = 18000;
    $utilities = 6500;
    $transport = 6000;

    // 2. Roll number twist: Last two digits (39) * 25
    $booking_charge = 39 * 25; // Result: 975

    // 3. Grand Total
    $grand_total = $groceries + $utilities + $transport + $booking_charge;
    ?>

    <table border="1" cellpadding="5">
        <tr>
            <th>Expense Item</th>
            <th>Amount (Rs.)</th>
        </tr>
        <tr>
            <td>Groceries</td>
            <td><?php echo $groceries; ?></td>
        </tr>
        <tr>
            <td>Utilities</td>
            <td><?php echo $utilities; ?></td>
        </tr>
        <tr>
            <td>Transport</td>
            <td><?php echo $transport; ?></td>
        </tr>
        <tr>
            <td>Booking Charge (39 * 25)</td>
            <td><?php echo $booking_charge; ?></td>
        </tr>
        <tr>
            <th>Grand Total</th>
            <th><?php echo $grand_total; ?></th>
        </tr>
    </table>

    <br>
    
    <p><strong>Date Generated:</strong> <?php echo date("d-m-Y"); ?></p>

    <!-- ========================================== -->
    <!-- Yahan se Form ka data receive ho raha hai  -->
    <!-- ========================================== -->
    
    <br><hr><br>
    <h3>Submitted Form Details (Received via POST):</h3>
    
    <?php
    // Check karte hain ke form submit hua hai ya nahi
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Values ko variables mein le rahe hain
        $name = $_POST['member_name'];
        $date = $_POST['expense_date'];
        $category = $_POST['expense_category'];
        $payment = $_POST['payment_method'];
        $notes = $_POST['notes'];
       
        
        // Displaying values
        echo "<p><strong>Member Name:</strong> " . htmlspecialchars($name) . "</p>";
        echo "<p><strong>Expense Date:</strong> " . htmlspecialchars($date) . "</p>";
        echo "<p><strong>Category:</strong> " . htmlspecialchars($category) . "</p>";
        echo "<p><strong>Payment Method:</strong> " . htmlspecialchars($payment) . "</p>";
        
        // Checkbox array ko handle karna
        if(isset($_POST['expense_type'])) {
            $types = implode(", ", $_POST['expense_type']);
            echo "<p><strong>Expense Type:</strong> " . htmlspecialchars($types) . "</p>";
        }
        
        echo "<p><strong>Notes:</strong> " . htmlspecialchars($notes) . "</p>";
        
    } else {
        // Agar koi form submit kiye bina direct aya hai
        echo "<p>No form data submitted yet. Please submit the form first.</p>";
    }
    ?>

</body>
</html>