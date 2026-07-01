<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management Dashboard</title>

    <link rel="stylesheet" href="css/dashboard.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <h1><i class="fa-solid fa-list-check"></i> Task Management Dashboard</h1>

        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>

    <!-- Add Task Card -->
    <div class="card">

        <h2>Add New Task</h2>

        <form action="addTask.php" method="POST">

            <input
                type="text"
                name="employee"
                placeholder="Employee Name"
                required
            >

            <input
                type="text"
                name="title"
                placeholder="Task Title"
                required
            >

            <select name="status">

                <option value="Pending">
                    Pending
                </option>

                <option value="In Progress">
                    In Progress
                </option>

                <option value="Completed">
                    Completed
                </option>

            </select>

            <button type="submit">
                <i class="fa-solid fa-plus"></i>
                Add Task
            </button>

        </form>

    </div>

    <!-- Task Table -->

    <div class="card">

        <h2>Task List</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>Task</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php

            $query = mysqli_query($conn, "SELECT * FROM task ORDER BY task_id DESC");

            while($row = mysqli_fetch_assoc($query))
            {
            ?>

            <tr>

                <td><?php echo $row['task_id']; ?></td>

                <td><?php echo $row['employee']; ?></td>

                <td><?php echo $row['title']; ?></td>

                <td>

                <?php

                if($row['status']=="Pending")
                {
                    echo "<span class='status-pending'>🟠 Pending</span>";
                }
                elseif($row['status']=="In Progress")
                {
                    echo "<span class='status-progress'>🔵 In Progress</span>";
                }
                else
                {
                    echo "<span class='status-completed'>🟢 Completed</span>";
                }

                ?>

                </td>

                <td>

                    <a
                    class="delete-btn"
                    href="deleteTask.php?id=<?php echo $row['task_id']; ?>"
                    onclick="return confirm('Delete this task?')">

                        <i class="fa-solid fa-trash"></i>
                        Delete

                    </a>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</div>

</body>
</html>