<?php
include "db.php";

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .container {
            width: 95%;
            max-width: 1000px;
            background: rgba(255, 255, 255, 0.96);
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
            letter-spacing: 1px;
        }

        .top-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .add-btn {
            background: linear-gradient(135deg, #43cea2, #185a9d);
            color: #fff;
            padding: 10px 18px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .add-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 14px;
        }

        th {
            background: #f3f4f6;
            color: #444;
            padding: 12px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            background: #ffffff;
            padding: 14px;
            text-align: center;
            font-size: 14px;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }

        tr {
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            border-radius: 14px;
        }

        tr td:first-child {
            border-radius: 14px 0 0 14px;
            font-weight: 600;
            color: #555;
        }

        tr td:last-child {
            border-radius: 0 14px 14px 0;
        }

        .action-btn {
            padding: 7px 14px;
            border-radius: 18px;
            font-size: 13px;
            text-decoration: none;
            margin: 0 4px;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background: #4facfe;
            color: #fff;
        }

        .edit-btn:hover {
            background: #2f80ed;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #ff6b6b;
            color: #fff;
        }

        .delete-btn:hover {
            background: #e63946;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                display: none;
            }

            tr {
                margin-bottom: 20px;
            }

            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 12px;
                color: #555;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Records</h2>

    <div class="top-bar">
        <a href="add.php" class="add-btn">➕ Add Student</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>

        <?php
        $stmt = $conn->query("SELECT * FROM students");
        while ($row = $stmt->fetch()) {
        ?>
        <tr>
            <td data-label="ID"><?= $row['id']; ?></td>
            <td data-label="Name"><?= $row['name']; ?></td>
            <td data-label="Email"><?= $row['email']; ?></td>
            <td data-label="Course"><?= $row['course']; ?></td>
            <td data-label="Actions">
                <a href="edit.php?id=<?= $row['id']; ?>" class="action-btn edit-btn">Edit</a>
                <a href="index.php?delete=<?= $row['id']; ?>" 
                   class="action-btn delete-btn"
                   onclick="return confirm('Delete this student?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
