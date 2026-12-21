
<?php

include 'db.php';


if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM charging_station ORDER BY date DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Query Error: " . $conn->error);
}

?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>EV Charging Station Dashboard</title>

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

        .station-card {
            transition: 0.3s;
        }

        .station-card:hover {
            transform: translateY(-5px);
        }

        @media print {
            header, footer, .no-print {
                display: none !important;
            }

            .station-card {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

   

    <main>

        <div class="container my-5">

            <h3 class="fw-bold mb-2 main-title">
                EV Charging Station Dashboard
            </h3>

            <p class="text-muted mb-4">
                Welcome <?= htmlspecialchars($_SESSION['name']) ?> |
                Explore EV Charging Station Details.
            </p>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <h4 class="fw-bold mb-0 main-title">
                    All Charging Stations
                </h4>

                <div class="d-flex gap-2 no-print">

                    <a href="add.php" class="btn text-white"
                       style="background-color: #142D4E;">
                        + Add Station
                    </a>

                    <a href="excel/csv.php" class="btn btn-success">
                        Excel
                    </a>

                    <button class="btn btn-danger" onclick="window.print()">
                        PDF
                    </button>

                </div>

            </div>

           
            <div class="row g-4">

                <?php if ($result->num_rows > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>

                        <div class="col-12 col-md-6 col-lg-4">

                            <div class="card station-card h-100 shadow-sm rounded-4 border-0">

                                <div class="card-body p-4">

                                    <span class="badge bg-primary mb-3">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>

                                    <h4 class="fw-bold text-dark">
                                        <?= htmlspecialchars($row['stationname']) ?>
                                    </h4>

                                    <hr>

                                    <p>
                                        <strong>Location:</strong>
                                        <?= htmlspecialchars($row['stationlocation']) ?>
                                    </p>

                                    <p>
                                        <strong>City:</strong>
                                        <?= htmlspecialchars($row['city']) ?>
                                    </p>

                                    <p>
                                        <strong>Connector Type:</strong>
                                        <?= htmlspecialchars($row['connectortype']) ?>
                                    </p>

                                    <p>
                                        <strong>Charging Power:</strong>
                                        <?= htmlspecialchars($row['chargingpower']) ?> kW
                                    </p>

                                    <p>
                                        <strong>Technician:</strong>
                                        <?= htmlspecialchars($row['technicianname']) ?>
                                    </p>

                                    <p>
                                        <strong>Email:</strong>
                                        <?= htmlspecialchars($row['technicianemail']) ?>
                                    </p>

                                    <p class="text-muted mb-0">
                                        <strong>Date:</strong>
                                        <?= htmlspecialchars($row['date']) ?>
                                    </p>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            No Charging Stations Found!
                        </div>
                    </div>

                <?php } ?>

            </div>

        </div>

    </main>

    
   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
