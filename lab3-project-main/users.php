<?php
require_once 'config/config.php';
require_once 'auth.php';
requireAdmin();

$sql = "SELECT u.id, u.username, u.email, u.role, u.created_at, COUNT(p.id) AS product_count
        FROM users u
        LEFT JOIN products p ON u.id = p.added_by
        GROUP BY u.id
        ORDER BY u.id ASC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Users | Inventory Sys</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .main-container {
            margin-left: 260px;
            padding: 40px 48px;
        }

        /* Flex container to align title and Add User button */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        /* Added Styling for the Add User Action Button */
        .btn-add-user {
            background-color: #ec6530;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background-color 0.2s opacity 0.2s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .btn-add-user:hover {
            background-color: #d45624;
            opacity: 0.9;
        }

        .table-container {
            background: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #E5E7EB;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #111827;
            padding: 16px 24px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            color: #ffffff;
        }

        td {
            padding: 16px 24px;
            border-bottom: 1px solid #F3F4F6;
            color: #374151;
            font-size: 14px;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }

        .badge-admin {
            background-color: #FCEADE;
            color: #EC6530;
        }

        .badge-staff {
            background-color: #E0F2FE;
            color: #0369A1;
        }

        .action-link {
            color: #ec6530;
            text-decoration: none;
            font-weight: 600;
        }

        .action-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="main-container">

        <div class="page-header">
            <h1 style="font-size: 28px; font-weight: 700; color: #111827; margin: 0;">System Users</h1>
            <a href="add_user.php" class="btn-add-user">+ Add User</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Account Role</th>
                        <th>Products Added</th>
                        <th>Date Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int)$row['id'] ?></td>
                                <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td>
                                    <?php if ($row['role'] === 'admin'): ?>
                                        <span class="badge badge-admin">Admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-staff">Staff</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= (int)$row['product_count'] ?></strong> items</td>
                                <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <a href="edit_user.php?id=<?= $row['id'] ?>" class="action-link">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile;
                    else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No registered system users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>