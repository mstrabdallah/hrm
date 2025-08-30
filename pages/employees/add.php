<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Employee</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <link rel="stylesheet" href="../../styles/all.css" />

    <!--  -->
    <link rel="stylesheet" href="../../styles/employess.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
<link href="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css" rel="stylesheet" />

</head>

<body class="layout">

    <div class="app">

        <?php include '../../layout/nav.php'; ?>
        <div class="containerS1 ">

            <div class="employees">
                <div class="pageS1">

                    <div class='headerWithBack'>
                        <a href='/hrm/pages/employees/index.php' class='flex align gap-2'>
                            <img src='/hrm/src/icons/all/arrowLeft.svg' alt='' />
                            <h1> Add Employee</h1>
                        </a>
                    </div>

                    <form class="formS1 inputsS1" action="" method="post">

                        <div class='sectionS2'>
                            <div class="head withBorder flex between align">
                                <h3 class='small'>Common Data</h3>
                            </div>
                            <div class='mainContent'>
                                <div class="row">
                                    <div class="col-lg-5">
                                        <label for="employeeName" class="form-label">Employee Name</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter Employee Name'>
                                        </div>
                                        <label for="password" class="form-label">Password</label>
                                        <div class="inputS1">
                                            <input type="password" id="password" placeholder='Enter Password' autocomplete='false'>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <label for="email" class="form-label">Email</label>
                                        <div class="inputS1">
                                            <input type="email" id="email" placeholder='Enter Email Address'>
                                        </div>
                                        <div class='checks'>
                                            <div class='flex between align'>
                                                <label for="email">Choose System</label>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick='select(event)'>select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick='deSelect(event)'>clear all</button>
                                                </div>
                                            </div>
                                            <div class='flex gap-4'>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" id="1">
                                                    <label for="1">ERP</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" id="2">
                                                    <label for="2">Restaurants</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class='uploadPhoto'>
                                            <img src='/hrm/src/icons/userS2.svg' alt='' />
                                            <div class='uploadIcon'>
                                                <label for="user">
                                                    <img src='/hrm/src/icons/all/edit.svg' alt='' />
                                                </label>
                                                <input type="file" id="user" name="user" accept="image/png, image/jpeg">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tabsS1">
                            <ul class="nav nav-pills mb-3  scrollS2" id="pills-tab" role="tablist" style="padding: 0px 10px;">
                                <li class="nav-item " role="presentation">
                                    <div class="nav-link " id="pills-Recording-tab" data-bs-toggle="pill" data-bs-target="#pills-Recording" type="button" role="tab" aria-controls="pills-Recording" aria-selected="true">HRM</div>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <div class="nav-link" id="pills-Notes-tab" data-bs-toggle="pill" data-bs-target="#pills-Notes" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">hrm</div>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <div class="nav-link" id="pills-Notes-tab" data-bs-toggle="pill" data-bs-target="#pills-Notes" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Restaurants</div>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-Recording" role="tabpanel" aria-labelledby="pills-Recording-tab">
                                <div class='sectionS2'>
                                    <div class="head withBorder flex between align">
                                        <h3 class='small'>Personal Details</h3>
                                    </div>
                                    <div class='mainContent'>

                                        <div class="row">
                                            <div class="col-lg-3">
                                                <label for="employeeName" class="form-label">Date Of Birth</label>
                                                <div class="inputS1">
                                                    <input type="text" id="employeeName" placeholder='Enter date of Birth'>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <label for="employeeName" class="form-label">Phone Number</label>
                                                <div class="inputS1">
                                                    <div class="input-group phoneInput">
                                                        <select>
                                                            <option value=" +20">+20</option>
                                                        </select>
                                                        <input id="phone" type="tel" name="phone" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <label for="employeeName" class="form-label">Gender</label>
                                                <div class="inputS1">
                                                    <select>
                                                        <option value=" Male">Male</option>
                                                        <option value="Female">Female</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <label for="employeeName" class="form-label">Nationality</label>
                                                <div class="inputS1">
                                                    <select>
                                                        <option value=" Egyptian">Egyptian</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <label for="employeeName" class="form-label">Status</label>
                                                <div class="inputS1">
                                                    <select>
                                                        <option value=" Single">Single</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-9">
                                                <label for="employeeName" class="form-label">Addresss</label>
                                                <div class="inputS1">
                                                    <input type="text" id="employeeName" placeholder='Enter Full Address'>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class='sectionS2'>
                            <div class="head withBorder flex between align">
                                <h3 class='small'>Company Details</h3>
                            </div>
                            <div class='mainContent'>

                                <div class="row">
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">ID</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter employee id'>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Job title</label>
                                        <div class="inputS1">
                                            <input id="phone" type="tel" name="phone" placeholder='Enter job title' />
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Department</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter employee id'>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Date of join</label>

                                        <div class="inputS1 noHeight">
                                            <svg viewBox="64 64 896 896" focusable="false" data-icon="calendar" width="1em" height="1em" fill="currentColor" aria-hidden="true">
                                                <path d="M880 184H712v-64c0-4.4-3.6-8-8-8h-56c-4.4 0-8 3.6-8 8v64H384v-64c0-4.4-3.6-8-8-8h-56c-4.4 0-8 3.6-8 8v64H144c-17.7 0-32 14.3-32 32v664c0 17.7 14.3 32 32 32h736c17.7 0 32-14.3 32-32V216c0-17.7-14.3-32-32-32zm-40 656H184V460h656v380zM184 392V256h128v48c0 4.4 3.6 8 8 8h56c4.4 0 8-3.6 8-8v-48h256v48c0 4.4 3.6 8 8 8h56c4.4 0 8-3.6 8-8v-48h128v136H184z"></path>
                                            </svg>
                                            <input type="text" value="" name="daterange" id="startDate" />
                                        </div>

                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Salary</label>
                                        <div class="inputS1">
                                            <select>
                                                <option value=" Single">Single</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Holidays</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter Number of holidays'>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Assets</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter asset name'>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="employeeName" class="form-label">Shift</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter shift time'>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class='sectionS2'>
                            <div class="head withBorder flex between align">
                                <h3 class='small'>Roles</h3>
                                <a href="/hrm/pages/employees/add-role.php">
                                    <button class="buttonS2 noBG" type="button" style="width: 180px">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 12H18" stroke="#066163" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M12 18V6" stroke="#066163" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <span> Create New Role</span>
                                    </button>
                                </a>
                            </div>
                            <div class='mainContent'>
                                <div class="row">
                                    <div class="col-lg-">
                                        <label for="employeeName" class="form-label">Choose</label>
                                        <div class="inputS1">
                                            <select>
                                                <option value="">Role Name</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class='buttons flex end gap-3'>
                            <button class='btn buttonS2 cancel' type="submit">cancel</button>
                            <button class='btn buttonS1 primary' type="submit">Save Employee</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>



    <!--  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="/hrm/js/app.js"></script>
    <!--  -->


    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>



    <script>
        $(document).ready(function() {

            var multipleCancelButton = new Choices('#choices-multiple-remove-button', {
                removeItemButton: true,

            });

        });

        $(function() {
            $('input[name="daterange"]').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,

                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                },
                maxYear: parseInt(moment().format('YYYY'), 10)
            }, function(start, end, label) {

            });

            $('input[name="daterange"]').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            });

            $('input[name="daterange"]').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        });

        var select = (event) => {

            event.preventDefault();

            $(event.target).parent().parent().siblings().children().each(function(_, ele) {
                $(ele).children("input:checkbox").prop('checked', true)
            });

        }

        var deSelect = (event) => {

            event.preventDefault();

            $(event.target).parent().parent().siblings().children().each(function(_, ele) {
                $(ele).children("input:checkbox").prop('checked', false)
            });

        }
    </script>

</body>

</html>