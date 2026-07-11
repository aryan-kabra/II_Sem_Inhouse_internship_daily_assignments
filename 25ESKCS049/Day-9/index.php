<?php 
// index.php
require_once 'process.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>30-Minute Hackathon Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Student Registration Portal</a>
        </div>
    </nav>

    <div class="container my-5">
        
        <?php if (!empty($alertMessage)): ?>
            <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show shadow-sm" role="alert">
                <strong>Notification:</strong> <?php echo $alertMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white fw-bold py-3">Registration Form (Bootstrap)</div>
                    <div class="card-body p-4">
                        <form action="index.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label font-monospace small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Jane Doe" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-monospace small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="jane@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-monospace small fw-bold">Course</label>
                                <input type="text" name="course" class="form-control" placeholder="B.Tech CSE" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-monospace small fw-bold">CGPA</label>
                                <input type="number" step="0.01" name="cgpa" class="form-control" placeholder="9.80" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-monospace small fw-bold">Address</label>
                                <textarea name="address" class="form-control" rows="2" placeholder="Enter full address..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-monospace small fw-bold">Upload Photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2">Submit Candidate</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0 text-dark fw-bold font-monospace">Live Registration Feed</h5>
                    <span class="badge bg-dark fs-6 px-3 py-2">Total: <?php echo $totalStudents; ?> students</span>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>CGPA</th>
                                    <th>Address</th>
                                    <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($totalStudents > 0): ?>
                                    <?php while($row = $result->fetch_assoc()): 
                                        // Bonus Feature: Highlight top CGPA rows in custom light green layout
                                        $highlightClass = ($row['cgpa'] >= 9.0) ? 'table-success border-success' : '';
                                    ?>
                                        <tr class="<?php echo $highlightClass; ?>">
                                            <td>
                                                <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" alt="Profile" class="rounded-circle shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                            </td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['course']); ?></td>
                                            <td>
                                                <span class="badge <?php echo ($row['cgpa'] >= 9.0) ? 'bg-success' : 'bg-secondary'; ?>">
                                                    <?php echo number_format($row['cgpa'], 2); ?>
                                                </span>
                                            </td>
                                            <td><small class="text-muted"><?php echo htmlspecialchars($row['address']); ?></small></td>
                                            <td><small class="text-nowrap"><?php echo date('d M, h:i A', strtotime($row['date_registered'])); ?></small></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">No records synchronized in the table yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>