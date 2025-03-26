<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Fee Management - Mawego National Polytechnic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Panel - Fees Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.html">DASHBOARD</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">FEES</a></li>
                    <li class="nav-item"><a class="btn btn-danger" href="logout.html">SIGN OUT</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Fees Management Section -->
    <div class="container mt-4">
        <div class="card p-4">
            <h3 class="text-center">Fee Payment Details</h3>
            <table class="table table-bordered mt-3">
                <thead class="table-primary">
                    <tr>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Total Fees (KES)</th>
                        <th>Amount Paid (KES)</th>
                        <th>Balance Due (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Doe</td>
                        <td>123456</td>
                        <td>50,000</td>
                        <td>30,000</td>
                        <td>20,000</td>
                    </tr>
                    <tr>
                        <td>Jane Smith</td>
                        <td>789012</td>
                        <td>45,000</td>
                        <td>25,000</td>
                        <td>20,000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Fee Details Form -->
    <div class="container mt-4">
        <div class="card p-4">
            <h3 class="text-center">Add or Update Fee Details</h3>
            <form>
                <div class="mb-3">
                    <label for="studentName" class="form-label">Student Name</label>
                    <input type="text" class="form-control" id="studentName" required>
                </div>
                <div class="mb-3">
                    <label for="studentID" class="form-label">Student ID</label>
                    <input type="text" class="form-control" id="studentID" required>
                </div>
                <div class="mb-3">
                    <label for="totalFees" class="form-label">Total Fees (KES)</label>
                    <input type="number" class="form-control" id="totalFees" required>
                </div>
                <div class="mb-3">
                    <label for="amountPaid" class="form-label">Amount Paid (KES)</label>
                    <input type="number" class="form-control" id="amountPaid" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-primary text-white text-center py-3 mt-4">
        <p>© 2025 Mawego TTC E-Learning Platform. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>