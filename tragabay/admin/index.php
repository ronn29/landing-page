<!-- <?php
session_start();
if (!isset($_SESSION['school_id'])) {
    header('Location: ../login.php');
    exit();
}
?>        -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Styles -->
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        
    </style>
</head>
<body>

<input type="checkbox" id="sidebar-toggle">

<div class="main-content">
    <?php include 'header.php'; ?>

    <div class="container">
        <h2>
            <span class="las la-money-check"></span>
            Dashboard
        </h2>

        <!-- Cards Section -->
        <div class="cards">
            <div class="card-single">
                <div class="card-flex">
                    <div class="card-info">
                        <div class="card-head">
                            <span>Admin</span>
                            <small>Total Admin</small>
                        </div>
                        <?php
                        require '../db/dbconn.php';
                        $sql = "SELECT * FROM admin_tbl ORDER BY admin_id ASC";

                        $result = mysqli_query($conn, $sql);
                        $total_admin = mysqli_num_rows($result);
                        ?>
                        <h2 style="color: rgb(238, 61, 61);"><?php echo $total_admin; ?></h2>
                    </div>
                    <div class="card-chart danger">
                        <span class="las la-user-cog"></span>
                    </div>
                </div>
            </div>
           

            <!-- <div class="card-single">
                <div class="card-flex">
                    <div class="card-info">
                        <div class="card-head">
                            <span>Faculties</span>
                            <small>Total Faculties</small>
                        </div>
                        <?php
                        require '../db/dbconn.php';
                        $sql = "SELECT * FROM faculty_tbl ORDER BY faculty_id ASC";

                        $result = mysqli_query($conn, $sql);
                        $total_faculties= mysqli_num_rows($result);
                        ?>
                        <h2 style="color: rgb(45, 199, 31);">  <?php echo $total_faculties; ?></h2>
                    </div>
                    <div class="card-chart success">
                        <span class="las la-user-tie"></span>
                    </div>
                </div>
            </div> -->
            <div class="card-single">
                <div class="card-flex">
                    <div class="card-info">
                        <div class="card-head">
                            <span>Students</span>
                            <small>Total Students</small>
                        </div>
                        <?php
                        require '../db/dbconn.php';
                        $sql = "SELECT * FROM student_tbl ORDER BY class_id ASC";

                        $result = mysqli_query($conn, $sql);
                        $total_students = mysqli_num_rows($result);
                        ?>
                        <h2 style="color: rgb(26, 167, 192);"><?php echo $total_students; ?></h2>
                    </div>
                    <div class="card-chart primary">
                        <span class="las la-user-graduate"></span>
                    </div>
                </div>
            </div>

            <div class="card-single">
                <div class="card-flex">
                    <div class="card-info">
                        <div class="card-head">
                            <span>Users</span>
                            <small>Total Users</small>
                        </div>
                        <?php
                        require '../db/dbconn.php';
                        $sql = "SELECT * FROM user_tbl ORDER BY user_id ASC";

                        $result = mysqli_query($conn, $sql);
                        $total_users= mysqli_num_rows($result);
                        ?>
                        <h2 style="color: rgb(45, 199, 31);"><?php echo $total_users; ?></h2>
                    </div>
                    <div class="card-chart success">
                        <span class="las la-users"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart and Student List Section -->
        <div style="display: flex; flex-direction: row; gap: 30px; justify-content: flex-start; align-items: flex-start;">
            <div class="chart-section">
                <h3>Number of Users</h3>
                <div class="chart-container">
                    <canvas id="myPolarChart"></canvas>
                </div>
            </div>
            
            <!-- Student List Section -->
            <div class="dashboard-student-list">
                <div class="dashboard-student-list-header">
                    <h3 class="dashboard-student-list-title">List of Students</h3>
                    <input type="text" id="studentSearch" class="dashboard-student-search" placeholder="Search...">
                </div>
                <div class="dashboard-student-list-table-container">
                    
                    <?php
                    // Fetch recent students (limit to 8 for slightly bigger view)
                    $student_sql = "SELECT s.*, u.email, c.class_name, p.program_code, p.program_name 
                                   FROM student_tbl s 
                                   LEFT JOIN user_tbl u ON s.user_id = u.user_id 
                                   LEFT JOIN class_tbl c ON s.class_id = c.class_id 
                                   LEFT JOIN program_tbl p ON s.program_id = p.program_id 
                                   ORDER BY s.date_created DESC 
                                   LIMIT 8";
                    $student_result = mysqli_query($conn, $student_sql);
                    ?>
                    <?php if (mysqli_num_rows($student_result) > 0): ?>
                        <table id="studentTable" class="dashboard-student-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Program</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($student = mysqli_fetch_assoc($student_result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['school_id']); ?></td>
                                        <td>
                                            <?php 
                                            $full_name = trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']);
                                            echo htmlspecialchars($full_name ?: 'Not provided');
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($student['program_code'] ?: 'Not specified'); ?></td>
                                        <td>
                                            <span class="dashboard-student-status dashboard-status-<?php echo $student['status']; ?>">
                                                <?php echo ucfirst($student['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="dashboard-student-empty">
                            <i class="las la-user-graduate"></i>
                            <p>No students found</p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (mysqli_num_rows($student_result) >= 8): ?>
                    <div class="dashboard-student-viewall">
                        <a href="students.php">View All</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

    <?php 
    $activePage = 'index';
    include 'sidebar.php'; 
    ?>




<!-- Chart Script -->
<script>
    function fetchDataFromDatabase() {
        return fetch('fetch_polar_chart.php')
            .then(response => response.json())
            .then(data => {
                console.log(data);
                return data.map(Number); // Convert strings to numbers
            });
    }

    async function createPolarChart() {
        const data = await fetchDataFromDatabase();
        console.log(data);

        var ctx = document.getElementById('myPolarChart');

        var myPolarChart = new Chart(ctx, {
            type: 'polarArea',
            data: {
                labels: ['Admin', 'Student'],
                datasets: [{
                    label: 'Total Count',
                    data: data,
                    backgroundColor: [
                        'rgb(238, 61, 61)',
                        'rgb(26, 167, 192)'  
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    r: {
                        grid: {
                            display: false
                        },
                        angleLines: {
                            display: false
                        },
                        ticks: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    createPolarChart();
</script>

<!-- Student Search Script -->
<script>
    // Search functionality for students
    document.getElementById('studentSearch').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const table = document.getElementById('studentTable');
        if (table) {
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent.toLowerCase();
                    if (cellText.includes(searchTerm)) {
                        found = true;
                        break;
                    }
                }
                
                row.style.display = found ? '' : 'none';
            }
        }
    });
</script>

</body>
</html>
