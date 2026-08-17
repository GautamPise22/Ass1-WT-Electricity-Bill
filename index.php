<!-- Problem Statement : Design and develop a responsive website with the help of any 
 code generation  AI tool to calculate Electricity bill using PHP. Condition for first 
 50 units – Rs. 3.50/unit, for next 100 units – Rs. 4.00/unit, for next 100 units – 
 Rs. 5.20/unit and for units above 250 – Rs. 6.50/unit. -->
<?php
$totalBill = "";
$units = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $units = trim($_POST["units"]);

    if ($units === "") {
        $error = "Please enter electricity units.";
    } elseif (!is_numeric($units) || $units < 0) {
        $error = "Please enter a valid positive number.";
    } else {

        $units = (float)$units;
        $remaining = $units;
        $totalBill = 0;

        // First 50 Units
        if ($remaining > 0) {
            $first = min($remaining, 50);
            $totalBill += $first * 3.50;
            $remaining -= $first;
        }

        // Next 100 Units
        if ($remaining > 0) {
            $second = min($remaining, 100);
            $totalBill += $second * 4.00;
            $remaining -= $second;
        }

        // Next 100 Units
        if ($remaining > 0) {
            $third = min($remaining, 100);
            $totalBill += $third * 5.20;
            $remaining -= $third;
        }

        // Above 250 Units
        if ($remaining > 0) {
            $totalBill += $remaining * 6.50;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Electricity Bill Calculator</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8">

            <div class="bill-card">

                <!-- Header -->

                <div class="text-center mb-4">

                    <img
                        src="images/logo.png"
                        alt="Electricity Logo"
                        class="logo mb-3">

                    <h2 class="fw-bold text-primary">
                        Electricity Bill Calculator
                    </h2>

                    <p class="text-muted">
                        Calculate your electricity bill using slab-wise pricing.
                    </p>

                </div>

                <!-- Form -->

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">

                            Enter Electricity Units

                        </label>

                        <input
                            type="number"
                            class="form-control form-control-lg"
                            name="units"
                            placeholder="Example : 175"
                            min="0"
                            step="0.01"
                            value="<?php echo htmlspecialchars($units); ?>"
                            required>

                    </div>

                    <div class="d-grid">

                        <button type="submit" class="btn btn-primary btn-lg">

                            Calculate Bill

                        </button>

                    </div>

                </form>

                <!-- Error -->

                <?php if ($error != "") { ?>

                    <div class="alert alert-danger mt-4">

                        <?php echo $error; ?>

                    </div>

                <?php } ?>

                <!-- Result -->

                <?php if ($totalBill !== "") { ?>

                    <div class="result-box mt-4">

                        <h5 class="mb-3">

                            Bill Summary

                        </h5>

                        <table class="table table-bordered">

                            <tr>

                                <th>Units Consumed</th>

                                <td><?php echo $units; ?></td>

                            </tr>

                            <tr>

                                <th>Total Electricity Bill</th>

                                <td class="fw-bold text-success">

                                    ₹ <?php echo number_format($totalBill, 2); ?>

                                </td>

                            </tr>

                        </table>

                    </div>

                <?php } ?>

                <!-- Tariff -->

                <div class="tariff mt-4">

                    <h5 class="mb-3">

                        Tariff Slabs

                    </h5>

                    <ul>

                        <li>First 50 Units → ₹3.50 per Unit</li>

                        <li>Next 100 Units (51–150) → ₹4.00 per Unit</li>

                        <li>Next 100 Units (151–250) → ₹5.20 per Unit</li>

                        <li>Above 250 Units → ₹6.50 per Unit</li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>