
<?php

include 'db.php';


if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);


$stmt = $conn->prepare("SELECT * FROM charging_station WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Charging Station Not Found!");
}

$row = $result->fetch_assoc();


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

    $update = $conn->prepare("UPDATE charging_station SET
        stationname = ?,
        stationlocation = ?,
        city = ?,
        connectortype = ?,
        chargingpower = ?,
        status = ?,
        technicianname = ?,
        technicianemail = ?,
        date = ?
        WHERE id = ?");

    $update->bind_param(
        "ssssissssi",
        $stationname,
        $stationlocation,
        $city,
        $connectortype,
        $chargingpower,
        $status,
        $technicianname,
        $technicianemail,
        $date,
        $id
    );

    if ($update->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Update Failed: " . $update->error;
    }
}

?>

<!doctype html>
<html lang="en">

<head>

    <title>Edit EV Charging Station</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .main-title {
            color: #142D4E;
        }

        .edit-card {
            max-width: 850px;
            margin: auto;
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .card-header-custom {
            background: #142D4E;
            color: white;
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #142D4E;
        }

        .form-control,
        .form-select {
            padding: 11px 14px;
            border-radius: 9px;
            border: 1px solid #ced4da;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #142D4E;
            box-shadow: 0 0 0 0.2rem rgba(20, 45, 78, 0.15);
        }

        .btn-update {
            background: #142D4E;
            color: white;
            padding: 11px 28px;
            border-radius: 9px;
        }

        .btn-update:hover {
            background: #203f68;
            color: white;
        }

        .section-title {
            color: #142D4E;
            font-weight: 700;
            font-size: 17px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

    </style>

</head>

<body>

    
    <header>
        <?php include 'header.php'; ?>
    </header>

    <main>

        <div class="container my-5">

            <div class="text-center mb-4">

                <h2 class="fw-bold main-title">
                    Edit Charging Station
                </h2>

                <p class="text-muted">
                    Update your EV charging station information below.
                </p>

            </div>

            <div class="card edit-card shadow-lg">

                
                <div class="card-header-custom">

                    <h4 class="fw-bold mb-1">
                        ⚡ Station Details
                    </h4>

                    <p class="mb-0 text-white-50">
                        Modify your charging station details.
                    </p>

                </div>

                <div class="card-body p-4 p-md-5">

                    <?php if (isset($error)) { ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>

                    <?php } ?>

                    <form method="POST">

                        <h5 class="section-title">
                            📍 Charging Station Information
                        </h5>

                        <div class="row">

                            
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Station Name
                                </label>

                                <input
                                    type="text"
                                    name="stationname"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['stationname']) ?>"
                                    placeholder="Enter station name"
                                    required
                                >

                            </div>

                           
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Station Location
                                </label>

                                <input
                                    type="text"
                                    name="stationlocation"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['stationlocation']) ?>"
                                    placeholder="Enter location"
                                    required
                                >

                            </div>

                            
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    City
                                </label>

                                <input
                                    type="text"
                                    name="city"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['city']) ?>"
                                    placeholder="Enter city"
                                    required
                                >

                            </div>

                            
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Connector Type
                                </label>

                                <select
                                    name="connectortype"
                                    class="form-select"
                                    required
                                >

                                    <option value="">Select Connector</option>

                                    <option value="Type 1" <?= $row['connectortype'] == 'Type 1' ? 'selected' : '' ?>>
                                        Type 1
                                    </option>

                                    <option value="Type 2" <?= $row['connectortype'] == 'Type 2' ? 'selected' : '' ?>>
                                        Type 2
                                    </option>

                                    <option value="CCS" <?= $row['connectortype'] == 'CCS' ? 'selected' : '' ?>>
                                        CCS
                                    </option>

                                    <option value="CHAdeMO" <?= $row['connectortype'] == 'CHAdeMO' ? 'selected' : '' ?>>
                                        CHAdeMO
                                    </option>

                                    <option value="Bharat DC" <?= $row['connectortype'] == 'Bharat DC' ? 'selected' : '' ?>>
                                        Bharat DC
                                    </option>

                                </select>

                            </div>

                            
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Charging Power (kW)
                                </label>

                                <input
                                    type="number"
                                    name="chargingpower"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['chargingpower']) ?>"
                                    min="1"
                                    placeholder="Enter charging power"
                                    required
                                >

                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Station Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select"
                                    required
                                >

                                    <option value="">Select Status</option>

                                    <option value="Active" <?= $row['status'] == 'Active' ? 'selected' : '' ?>>
                                        Active
                                    </option>

                                    <option value="Inactive" <?= $row['status'] == 'Inactive' ? 'selected' : '' ?>>
                                        Inactive
                                    </option>

                                    <option value="Maintenance" <?= $row['status'] == 'Maintenance' ? 'selected' : '' ?>>
                                        Maintenance
                                    </option>

                                </select>

                            </div>

                        </div>

                        <h5 class="section-title mt-4">
                            👨‍🔧 Technician Information
                        </h5>

                        <div class="row">

                            
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Technician Name
                                </label>

                                <input
                                    type="text"
                                    name="technicianname"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['technicianname']) ?>"
                                    placeholder="Enter technician name"
                                    required
                                >

                            </div>

                           
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Technician Email
                                </label>

                                <input
                                    type="email"
                                    name="technicianemail"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['technicianemail']) ?>"
                                    placeholder="Enter technician email"
                                    required
                                >

                            </div>

                            
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Date
                                </label>

                                <input
                                    type="date"
                                    name="date"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['date']) ?>"
                                    required
                                >

                            </div>

                        </div>

                        <hr class="my-4">

                        
                        <div class="d-flex justify-content-between flex-wrap gap-2">

                            <a
                                href="dashboard.php"
                                class="btn btn-outline-secondary px-4 py-2"
                            >
                                ← Back
                            </a>

                            <button
                                type="submit"
                                class="btn btn-update fw-semibold"
                            >
                                ✓ Update Station
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </main>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
