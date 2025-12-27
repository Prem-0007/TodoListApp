<?php
include "database.php";

if (isset($_POST['add'])) {
    $task = trim($_POST['task']);
    $task_time = $_POST['task_time'];

    if ($task !== "") {
        mysqli_query(
            $conn,
            "INSERT INTO tasks (task, task_time) VALUES ('$task', '$task_time')"
        );
    }
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Todo App</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: Poppins;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("https://i.postimg.cc/hjpc9kRZ/original-c4197a5bf25a4356aa2bac6f82073eb2.webp");
            background-position: center;
            background-size: cover;
            height: 100vh;
            overflow: hidden;
        }

        .todoapp {
            width: 400px;
            padding: 25px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            box-shadow: 0 0 25px black;
            text-align: center;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        label {
            align-self: flex-start;
            margin-left: 15%;
            font-size: 13px;
            margin-bottom: 5px;
        }

        input {
            width: 70%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: none;
            border-radius: 25px;
            outline: none;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.25);
            box-shadow: inset 0 0 8px black;
        }

        input:focus {
            box-shadow: inset 0 0 12px black;
        }

        button {
            width: 250px;
            padding: 12px;
            font-size: 20px;
            font-weight: bold;
            border: none;
            border-radius: 25px;
            color: white;
            background: transparent;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 15px black;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(145deg, red, pink, violet, red);
            color: black;
            box-shadow: 0 0 30px black;
        }

        .list-item {
            list-style: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px 15px;
            margin: 12px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px white;
            width: 90%;
            text-align: left;
            position: relative;
        }

        .list-item a {
            position: absolute;
            right: 15px;
            top: 15px;
            color: red;
            text-decoration: none;
            font-size: 18px;
        }
    </style>
</head>

<body>

    <div class="todoapp">
        <h1>Todo List</h1>

        <form method="POST">
            <input type="text" name="task" placeholder="Enter task" required>

            <label>Select date & time</label>
            <input type="datetime-local" name="task_time" required>

            <button name="add">Add</button>
        </form>

        <ul>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                $time = date("d M Y, h:i A", strtotime($row['task_time']));
                echo "
            <li class='list-item'>
                <strong>{$row['task']}</strong><br>
                <small>$time</small>
                <a href='?delete={$row['id']}'>❌</a>
            </li>";
            }
            ?>
        </ul>
    </div>

</body>

</html>