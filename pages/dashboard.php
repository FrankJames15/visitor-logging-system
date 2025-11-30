<?php
session_start();

// Only require username in session. index.php sets username but not password.
// if (!isset($_SESSION['username'])) {
//     header("Location: ../index.php");
//     exit;
// }


include '../configs/connect-db.php';

// get all logs
include '../functions/get-all-log.php';
$logs = getAllLog(connect(), null, null);

// filter
include '../functions/filter-logs.php';
$filter = $_POST['purpose'] ?? '';
$filtered = filterLogs($logs, $filter);

// name search
include '../functions/search-fn.php';
$nameSearch = $_POST['search-name'] ?? '';
$filtered = searchByName($filtered, $nameSearch);

// counts today's logs
include '../functions/count-today-logs.php';
$todayCount = countTodayLogs($logs);

// counts exam purpose logs
include '../functions/count-exam-purpose.php';
$examPurposeCount = countExamPurpose($logs);

// counts other purpose logs
include '../functions/count-other-purpose.php';
$otherPurposeCount = countOtherPurpose($logs);




if (isset($_POST['add-log'])) {
    include '../functions/add-log.php';
    addLog(
        connect(),
        function ($error) {
            echo "Request Failed" . $error;
        },
        function () {
            echo "Request success";
            header('Location: ./dashboard.php');
        },
        $_POST['last-name'],
        $_POST['first-name'],
        $_POST['initial'],
        $_POST['purpose'],
        $_POST['office'],
        $_POST['contact'],
        $_POST['address'],
    );
}

if (isset($_POST['delete'])) {
    include '../functions/delete-log.php';

    deleteLog(
        connect(),
        function ($error) {
            echo "Deletion Failed" . $error;
        },
        function () {
            echo "Deleted Successfully";
            header('Location: dashboard.php');
        },
        $_POST['id']
    );
}


if (isset($_POST['update-log'])) {
    include '../functions/update-log.php';

    updateLog(
        connect(),
        function ($error) {
            echo "Updating log Failed" . $error;
        },
        function () {
            echo "Get log success";
            header('Location: dashboard.php'); // to cause refresh
        },
        $_POST['id'],
        $_POST['last-name'],
        $_POST['first-name'],
        $_POST['initial'],
        $_POST['purpose'],
        $_POST['office'],
        $_POST['contact'],
        $_POST['address'],
    );
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    $title = 'Dashboard';
    include '../includes/head.php';
    ?>
    <link href="../css/bootstrap.min.css" rel="stylesheet">


</head>

<body class="bg-1">
    <main class="container-fluid ">
        <div class="container-lg pt-3 ">

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h3 class="h3 mb-0 text-gray-500">Welcome, <?php echo $_SESSION['username'] ?>!</h3>
                <a>Log-out</a>
                <!-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
            </div>
            <!-- overview stats -->
            <div class="row g-4 mb-3">
                <div class="col-sm-4">
                    <div class=" shadow-sm rounded-3 py-3 px-4 bg-white">
                        <h6 class="fs-6 font-weight-bold text-secondary text-uppercase mb-0">Today</h6>
                        <h1 class="fs-1 font-weight-bold text-uppercase">
                            <?= $todayCount ?>
                        </h1>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class=" shadow-sm rounded-3 py-3 px-4 bg-white">
                        <h6 class="fs-6 font-weight-bold text-secondary text-uppercase mb-0">Exam</h6>
                        <h1 class="fs-1 font-weight-bold text-uppercase">
                            <?= $examPurposeCount ?>
                        </h1>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class=" shadow-sm rounded-3 py-3 px-4 bg-white">
                        <h6 class="fs-6 font-weight-bold text-secondary text-uppercase mb-0">Others</h6>
                        <h1 class="fs-1 font-weight-bold text-uppercase">
                            <?= $otherPurposeCount ?>
                        </h1>
                    </div>
                </div>
            </div>

            <!-- table container -->
            <div class="">

                <div class="d-sm-flex gap-2 align-items-center justify-content-between  mt-5">
                    <form method="POST" class="w-30 mb-3" action="<?= $_SERVER['PHP_SELF'] ?>">
                        <div class="input-group">
                            <label class="input-group-text">Filter By: </label>
                            <select name="purpose" class="form-select">
                                <option <?= $filter === 'today' ? 'selected' : '' ?> value="today">Today</option>
                                <option <?= strtolower($filter) === 'inquiry' ? 'selected' : '' ?> value="inquiry">Inquiry</option>
                                <option <?= strtolower($filter) === 'exam' ? 'selected' : '' ?> value="exam">Exam</option>
                                <option <?= strtolower($filter) === 'others' ? 'selected' : '' ?> value="others">Others</option>
                                <option <?= $filter === '' ? 'selected' : '' ?> value="">All</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="submit">Filter</button>
                        </div>
                    </form>
                    <!-- 🔍search input -->
                    <div class="w-30 mb-3">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                            <div class="input-group">
                                <input type="text" name="search-name" class="form-control" placeholder="Visitor’s name" value="<?= htmlspecialchars($nameSearch ?? '') ?>">
                                <button type='submit' class="btn btn-outline-secondary"><i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Button trigger modal -->
                    <a href="" class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#add-log-modal">New Visitor</a>

                    <!-- <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a> -->
                </div>
                <table class="table table-striped table-sm-responsive bg-white shadow-sm rounded-4">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Purpose</th>
                            <th>Time</th>
                            <th>Office</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($filtered as $log):
                            $i++; ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= date("d M Y", strtotime($log['date_of_visit'])); ?></td>
                                <td><?= $log['first_name'] ?> <?= $log['initial'] ?> <?= $log['last_name'] ?> </td>
                                <td><?= $log['purpose'] ?></td>
                                <td><?= date("h:i A", strtotime($log['date_of_visit'])); ?></td>
                                <td><?= $log['office'] ?></td>
                                <td><?= $log['contact'] ?></td>
                                <td><?= $log['address'] ?></td>

                                <td>
                                    <form
                                        method='POST'
                                        action=<?= $_SERVER['PHP_SELF'] ?>>
                                        <input type='hidden' name='id' value=<?= $log['id'] ?>> <!--id container -->
                                        <div class="btn-group rounded-4" role="group" aria-label="Basic example">
                                            <!--trigger: update modal -->
                                            <button
                                                type='button'
                                                class="btn btn-outline-secondary"
                                                data-bs-toggle="modal" data-bs-target="#<?= $log['id'] ?>">
                                                <li class="fas fa-pen"></li>

                                            </button>
                                            <button type='submit' name='delete' class="btn btn-outline-danger">
                                                <li class="fas fa-trash"></li>
                                            </button>
                                        </div>
                                    </form><!-- Update Modal -->
                                    <div class="modal fade  " id=<?= $log['id'] ?> data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog ">
                                            <!--update modal content -->
                                            <div class="modal-content rounded-3">
                                                <form method='POST'
                                                    action=<?= $_SERVER['PHP_SELF'] ?>>
                                                    <!--👨🏻 update modal header -->
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Visistor Log</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <!--  update modal body -->
                                                    <div class="modal-body">
                                                        <input type='hidden' name='id' value=<?= $log['id'] ?>> <!--id container -->
                                                        <div class="row">
                                                            <div class="col-sm-5 mb-3">
                                                                <label class="form-label" for="">Last Name</label>
                                                                <input name='last-name' class="form-control" value='<?= $log['last_name'] ?>'>
                                                            </div>
                                                            <div class="col-sm-5 mb-3">
                                                                <label class="form-label" for="">First Name</label>
                                                                <input name='first-name' class="form-control" value='<?= $log['first_name'] ?>'>
                                                            </div>
                                                            <div class="col-sm-2 mb-3">
                                                                <label class="form-label" for="">Initial</label>
                                                                <input name='initial' class="form-control" value='<?= $log['initial'] ?>'>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm mb-3">
                                                                <label class="form-label" for="">Purpose of Visit</label>
                                                                <input name='purpose' class="form-control" value='<?= $log['purpose'] ?>'>
                                                            </div>
                                                            <div class="col-sm mb-3">
                                                                <label class="form-label" for="">Office</label>
                                                                <input name='office' class="form-control" value='<?= $log['office'] ?>'>
                                                            </div>
                                                            <div class="col-sm mb-3">
                                                                <label class="form-label" for="">Contact</label>
                                                                <input name='contact' class="form-control" value='<?= $log['contact'] ?>'>
                                                            </div>
                                                        </div>
                                                        <label class="form-label" for="">Address</label>
                                                        <input name='address' class="form-control" value='<?= $log['address'] ?>'>


                                                    </div>
                                                    <!-- 🦶 update-modal footer -->
                                                    <div class="modal-footer d-flex justify-content-between">
                                                        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
                                                        <div>
                                                            <!-- <button type="reset" class="btn btn-outline-secondary">Reset</button> -->
                                                            <button
                                                                type='submit'
                                                                name='update-log'
                                                                class="btn btn-secondary ml-1">Save Changes</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div> <!-- end content -->
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>


    <!-- Modal -->
    <div class="modal fade  " id="add-log-modal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <!-- modal content -->
            <div class="modal-content rounded-3">
                <form id='add-form' method='POST'
                    action=<?= $_SERVER['PHP_SELF'] ?>>
                    <!--👨🏻 modal header -->
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">New Visistor Log</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!--  modal body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-5 mb-3">
                                <label class="form-label" for="">Last Name</label>
                                <input required name='last-name' class="form-control">
                            </div>
                            <div class="col-sm-5 mb-3">
                                <label class="form-label" for="">First Name</label>
                                <input required name='first-name' class="form-control">
                            </div>
                            <div class="col-sm-2 mb-3">
                                <label class="form-label" for="">Initial</label>
                                <input name='initial' class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm mb-3">
                                <label class="form-label" for="">Purpose of Visit</label>
                                <input required name='purpose' class="form-control">
                            </div>
                            <div class="col-sm mb-3">
                                <label class="form-label" for="">Office</label>
                                <input required name='office' class="form-control">
                            </div>
                            <div class="col-sm mb-3">
                                <label class="form-label" for="">Contact</label>
                                <input required name='contact' class="form-control">
                            </div>
                        </div>
                        <label class="form-label" for="">Address</label>
                        <input required name='address' class="form-control">


                    </div>
                    <!-- 🦶 modal footer -->
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
                        <div>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                            <button
                                type='submit'
                                name='add-log'
                                class="btn btn-secondary ml-1">Submit</button>
                        </div>
                    </div>
                </form>
            </div> <!-- end content -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="../js/bootstrap.min.js"></script>
</body>

</html>