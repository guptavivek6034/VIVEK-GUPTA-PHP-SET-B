
<?php

include 'db.php';

// Check login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Insert charging station
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stationname = $_POST['stationname'];
    $stationlocation = $_POST['stationlocation'];
    $city = $_POST['city'];
    $connectortype = $_POST['connectortype'];
    $chargingpower = $_POST['chargingpower'];
    $status = $_POST['status'];
    $technicianname = $_POST['technicianname'];
    $technicianemail = $_POST['technicianemail'];
    $date = $_POST['date'];

    $sql = $conn->prepare("INSERT INTO charging_station
    (stationname, stationlocation, city, connectortype, chargingpower, status, technicianname, technicianemail, date)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $sql->bind_param(
        "ssssissss",
        $stationname,
        $stationlocation,
        $city,
        $connectortype,
        $chargingpower,
        $status,
        $technicianname,
        $technicianemail,
        $date
    );

    if ($sql->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Insert Failed: " . $sql->error;
    }
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>

    <title>Add Charging Station</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f8f9fa;
        }

        .main-title {
            color: #142D4E;
        }

        .form-box {
            max-width: 650px;
        }
    </style>

</head>

<body>

    <!-- Header -->
   

    <main>

        <h3 class="text-center mt-4 fw-bold main-title">
            Add New EV Charging Station
        </h3>

        <p class="text-center mb-4 text-muted">
            Enter your EV charging station details below.
        </p>

        <div class="container form-box my-4 p-4 rounded border shadow bg-white">

            <form method="POST">

                <!-- Station Name -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Station Name
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="stationname"
                        placeholder="Enter station name"
                        required
                    >
                </div>

                <!-- Station Location -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Station Location
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="stationlocation"
                        placeholder="Enter station location"
                        required
                    >
                </div>

                <!-- City -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        City
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="city"
                        placeholder="Enter city"
                        required
                    >
                </div>

                <!-- Connector Type -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Connector Type
                    </label>

                    <select
                        class="form-select"
                        name="connectortype"
                        required
                    >
                        <option value="">Select Connector Type</option>
                        <option value="Type 1">Type 1</option>
                        <option value="Type 2">Type 2</option>
                        <option value="CCS">CCS</option>
                        <option value="CHAdeMO">CHAdeMO</option>
                        <option value="Bharat DC">Bharat DC</option>
                    </select>
                </div>

                <!-- Charging Power -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Charging Power (kW)
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        name="chargingpower"
                        placeholder="Enter charging power"
                        min="1"
                        required
                    >
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Status
                    </label>

                    <select
                        class="form-select"
                        name="status"
                        required
                    >
                        <option value="">Select Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>

                <!-- Technician Name -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Technician Name
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        name="technicianname"
                        placeholder="Enter technician name"
                        required
                    >
                </div>

                <!-- Technician Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Technician Email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        name="technicianemail"
                        placeholder="Enter technician email"
                        required
                    >
                </div>

                <!-- Date -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Date
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        required
                    >
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2">

                    <button
                        type="submit"
                        class="btn text-white px-4"
                        style="background-color: #142D4E;"
                    >
                        Add Station
                    </button>

                    <a
                        href="dashboard.php"
                        class="btn btn-outline-secondary px-4"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </main>

    <!-- Footer -->
    <footer>
        <?php include 'footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
