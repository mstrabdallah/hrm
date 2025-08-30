<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Loan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css" rel="stylesheet" />


    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <link rel="stylesheet" href="../../styles/all.css" />

    <!--  -->
    <link rel="stylesheet" href="../../styles/employess.css" />
</head>

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>

        <div class="containerS1 ">

            <div class="addPayroll">
                <div class="pageS1">

                    <a href='/hrm/pages/employees/loan.php'>
                        <div class='heading mb-4'>
                            <div class='flex align gap-15'>
                                <img src='/hrm/src/icons/arrowLeft.svg' alt='' />
                                <h3>Add Loan</h3>
                            </div>
                        </div>
                    </a>

                    <form class="formS1 inputsS1" action="" method="post">

                        <div class='sectionS2'>
                            <div class='content p-4'>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="name" class="form-label">Employee Name</label>
                                        <div class="inputS1">
                                            <select>
                                                <option value=" Employee Name">Name</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="code" class="form-label">Code</label>
                                        <div class="inputS1">
                                            <input type="text" id="code" placeholder='Enter Code'>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="jobTitle" class="form-label">Job Title</label>
                                        <div class="inputS1 noHeight">
                                            <input type="text" value="" id="jobTitle" placeholder="Enter Job Title" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="amount" class="form-label">Amount</label>
                                        <div class="inputS1">
                                            <input type="number" id="amount" placeholder='Enter Amount'>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="datepicker" class="form-label">Start Date</label>
                                        <div class="inputS1 noHeight">
                                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                            <input type="text" value="" placeholder="Enter Date" name="datepicker" class="datePickerBasic" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="datepicker" class="form-label">End Date</label>
                                        <div class="inputS1 noHeight">
                                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                            <input type="text" value="" placeholder="Enter Date" name="datepicker" class="datePickerBasic" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="discountMonthly" class="form-label">Discount Monthly</label>
                                        <div class="inputS1">
                                            <input type="number" id="discountMonthly" placeholder='00.00 EGP'>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="flex align end gap-15">
                            <button class='buttonS1 rejected'>
                                Cancel
                            </button>
                            <button class='buttonS1 primary' type="submit">
                                Save
                            </button>
                        </div>

                    </form>
                </div>



            </div>
        </div>
    </div>
    </div>



    <!--  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="../../js/app.js"></script>
    <!--  -->

    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>


    <script>

    </script>


</body>

</html>