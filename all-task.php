<!-- **Header Start** -->
<?php
include_once 'layouts/header.php';
include_once './database/env.php';
$query = "SELECT * FROM `tasks` order by status  ASC, deadline DESC";
$result = mysqli_query($db, $query);
$tasks = mysqli_fetch_all($result, 1);
// echo "<pre>";
// print_r($task);

?>
<!-- **Header End** -->

<main class=" container mt-4">
    <h2 class="text-center">All Tasks</h2>
    <!-- Homework List Table -->
    <table class="table">
        <tr>
            <th>SL</th>
            <th>Title</th>
            <th>Description</th>
            <th>Deadline</th>
            <th>Status</th>
        </tr>
        <?php
        foreach ($tasks as $index => $task) {
            // Calculate if deadline is passed
            $today = date("Y-m-d");
            $deadline = $task["deadline"];
            $isDeadlinePassed = ($deadline < $today);
            $isCompleted = $task["status"];

            // Determine button color and text
            if ($isCompleted) {
                $btnColor = "success";
                $btnText = "completed";
                $rowClass = "";
            } else if ($isDeadlinePassed) {
                $btnColor = "danger";
                $btnText = "overdue";
                $rowClass = "table-danger"; //table denger
            } else {
                $btnColor = "warning";
                $btnText = "pending";
                $rowClass = "";
            }
            ?>
            <tr class="<?= $rowClass ?>">
                <td><?= ++$index ?></td>
                <td><?= $task["title"] ?></td>
                <td><?= $task["description"] ?? '-----' ?></td>
                <td><?= $task["deadline"] ?></td>
                <td><button class="btn btn-<?= $btnColor ?> btn-sm"><?= $btnText ?></button></td>
                <td>
                    <a href="./controller/MakeCompleted.php?id=<?= $task['id'] ?>"
                        class="btn btn-sm btn-dark <?= $task['status'] ? 'disabled' : null ?>" title="Make is complete"
                        <?= $task['status'] ? 'aria-disabled="true"' : '' ?>>
                        <i class="bi bi-check2"></i>
                    </a>

                    <a href='./edit-task.php?id=<?= $task['id'] ?>'
                        class="btn btn-sm btn-primary <?= $task['status'] ? 'disabled' : null ?>" title="Edit"
                        <?= $task['status'] ? 'aria-disabled="true"' : '' ?>>
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <a href="./controller/delete.php?id=<?= $task['id'] ?>"
                        class="btn btn-sm btn-danger <?= $task['status'] ? 'disabled' : null ?>" title="Delete"
                        <?= $task['status'] ? 'aria-disabled="true"' : '' ?>>
                        <i class="bi bi-trash3"></i>
                    </a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</main>

<!-- **Footer Start** -->
<?php
include 'layouts/footer.php';
?>
<!-- **Footer End** -->