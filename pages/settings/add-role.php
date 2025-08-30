<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Roles</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <link rel="stylesheet" href="../../styles/all.css" />

    <!--  -->
    <link rel="stylesheet" href="../../styles/settings.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
<link href="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
</head>

<body class="layout">


    <div class="app">

        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>

        <div class="containerS1 ">

            <div class="addRolePage">
                <div class="pageS1">

                    <a href='/hrm/pages/settings/roles.php'>
                        <div class='heading mb-4'>
                            <div class='flex align gap-15'>
                                <img src='/hrm/src/icons/arrowLeft.svg' alt=''/>
                                <h3>Add Role</h3>
                            </div>
                        </div>
                    </a>

                    
                    <form action="">
                        <div class="formS1">
                            <div class="sectionS2">
                                <div class="head withBorder">
                                    <h2>Role Data</h2>
                                </div>
                                <div class="content">
                                    <div class="">
                                        <label for="name" class="form-label">Name</label>
                                            <div class="inputS1">
                                                <input type="text" id="name" placeholder='Enter Rule Name'>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="sectionS2">
                            <div class="head withBorder flex between align">
                                <h2>Permissions</h2>

                                <div class="flex align">
                                    <button class="buttonS6" onclick='selectAll(event)'>select
                                        all</button>
                                    <div class="divider"></div>
                                    <button class="buttonS6" onclick='deSelectAll(event)'>clear all</button>
                                </div>
                            </div>


                            <div class="content">
                                <div class="row between">

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Users</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear
                                                        all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="users_view" id="users_view">
                                                    <label for="users_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="users_add" id="users_add">
                                                    <label for="users_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="users_edit" id="users_edit">
                                                    <label for="users_edit">Edit</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Events</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick='deSelect(event)'>clear
                                                        all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="events_view" id="events_view">
                                                    <label for="events_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="events_add" id="events_add">
                                                    <label for="events_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="events_edit" id="events_edit">
                                                    <label for="">Edit</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="events_del" id="events_del">
                                                    <label for="events_delete">Delete</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Rules</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="rules_view" id="rules_view">
                                                    <label for="rules_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="rules_add" id="rules_add">
                                                    <label for="rules_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="rules_edit" id="rules_edit">
                                                    <label for="rules_edit">Edit</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="rules_del" id="rules_del">
                                                    <label for="rules_del">Delete</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Assets</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_view" id="assets_view">
                                                    <label for="assets_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_add" id="assets_add">
                                                    <label for="assets_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_edit" id="assets_edit">
                                                    <label for="assets_edit">Edit</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_del" id="assets_del">
                                                    <label for="assets_del">Delete</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Employees</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_view" id="employees_view">
                                                    <label for="employees_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_add" id="employees_add">
                                                    <label for="employees_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_edit" id="employees_edit">
                                                    <label for="employees_edit">Edit</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_export" id="employees_export">
                                                    <label for="employees_export">Export</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_del" id="employees_del">
                                                    <label for="employees_del">Delete</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Employees Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_reports_view" id="employees_reports_view">
                                                    <label for="employees_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_reports_print" id="employees_reports_print">
                                                    <label for="employees_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="employees_reports_export" id="employees_reports_export">
                                                    <label for="employees_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Shifts</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="shifts_view" id="shifts_view">
                                                    <label for="shifts_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="shifts_add" id="shifts_add">
                                                    <label for="shifts_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="shifts_edit" id="shifts_edit">
                                                    <label for="shifts_edit">Edit</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="shifts_del" id="shifts_del">
                                                    <label for="shifts_del">Delete</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Attendance Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="attendance_reports_view" id="attendance_reports_view">
                                                    <label for="attendance_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="attendance_reports_print" id="attendance_reports_print">
                                                    <label for="attendance_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="attendance_reports_export" id="attendance_reports_export">
                                                    <label for="attendance_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Attendance</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="attendance_view" id="attendance_view">
                                                    <label for="attendance_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="attendance_export" id="attendance_export">
                                                    <label for="attendance_export">Export</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Permissions Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="permissions_reports_view" id="permissions_reports_view">
                                                    <label for="permissions_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="permissions_reports_print" id="permissions_reports_print">
                                                    <label for="permissions_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="permissions_reports_export" id="permissions_reports_export">
                                                    <label for="permissions_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Permissions</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="permissions_view" id="permissions_view">
                                                    <label for="permissions_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="permissions_action" id="permissions_action">
                                                    <label for="permissions_action">Action</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Vacations Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="vacations_reports_view" id="vacations_reports_view">
                                                    <label for="vacations_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="vacations_reports_print" id="vacations_reports_print">
                                                    <label for="vacations_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="vacations_reports_export" id="vacations_reports_export">
                                                    <label for="vacations_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Vacations</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="vacations_view" id="vacations_view">
                                                    <label for="vacations_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="vacations_export" id="vacations_export">
                                                    <label for="vacations_export">Export</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="vacations_action" id="vacations_action">
                                                    <label for="vacations_action">Action</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Evaluations Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="evaluations_reports_view" id="evaluations_reports_view">
                                                    <label for="evaluations_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="evaluations_reports_print" id="evaluations_reports_print">
                                                    <label for="evaluations_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="evaluations_reports_export" id="evaluations_reports_export">
                                                    <label for="evaluations_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Payroll</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="payroll_view" id="payroll_view">
                                                    <label for="payroll_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="payroll_export" id="payroll_export">
                                                    <label for="payroll_export">Export</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="payroll_action" id="payroll_action">
                                                    <label for="payroll_action">Action</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Payroll Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="payroll_reports_view" id="payroll_reports_view">
                                                    <label for="payroll_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="payroll_reports_print" id="payroll_reports_print">
                                                    <label for="payroll_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="payroll_reports_export" id="payroll_reports_export">
                                                    <label for="payroll_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Evaluation</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="evaluation_view" id="evaluation_view">
                                                    <label for="evaluation_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="evaluation_add" id="evaluation_add">
                                                    <label for="evaluation_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="evaluation_export" id="evaluation_export">
                                                    <label for="evaluation_export">Export</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Assets Reports</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_reports_view" id="assets_reports_view">
                                                    <label for="assets_reports_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_reports_print" id="assets_reports_print">
                                                    <label for="assets_reports_print">Print</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="assets_reports_export" id="assets_reports_export">
                                                    <label for="assets_reports_export">Export</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Job offers</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="job_offers_view" id="job_offers_view">
                                                    <label for="job_offers_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="job_offers_add" id="job_offers_add">
                                                    <label for="job_offers_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="job_offers_action" id="job_offers_action">
                                                    <label for="job_offers_action">Action</label>
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <div class="col-lg-5">
                                        <div class="permissionBox">
                                            <div class="boxHead flex between align">
                                                <h4>Meetings</h4>
                                                <div class="flex align">
                                                    <button class="buttonS6" onclick="select(event)">select
                                                        all</button>
                                                    <div class="divider"></div>
                                                    <button class="buttonS6" onclick="deSelect(event)">clear all</button>
                                                </div>

                                            </div>
                                            <div class="flex flex-wrap gap-10">
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="meetings_view" id="meetings_view">
                                                    <label for="meetings_view">View</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="meetings_add" id="meetings_add">
                                                    <label for="meetings_add">Add New</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="meetings_edit" id="meetings_edit">
                                                    <label for="meetings_edit">Edit</label>
                                                </div>
                                                <div class="inputCheckbox">
                                                    <input type="checkbox" name="meetings_del" id="meetings_del">
                                                    <label for="meetings_del">Delete</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class='buttons flex end gap-3'>
                            <button type="button" class='buttonS1 rejected'>Cancel</button>
                            <button class='buttonS1 primary' type="submit">Save</button>
                        </div>
                    </form>



                </div>

            </div>

        </div>



        <!--  -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
        <script src="/melesbs/js/app.js"></script>
        <!--  -->


        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>



        <script>
            var selectAll = (event) => {

                event.preventDefault();

                $(event.target).parent().parent().siblings().children().children(":last-child").each(function(_, ele) {
                    $(ele).children().each(function(_, btn) {
                        $("input:checkbox").prop('checked', true)
                    })
                });

            }

            var deSelectAll = (event) => {

                event.preventDefault();

                $(event.target).parent().parent().siblings().children().children(":last-child").each(function(_, ele) {
                    $(ele).children().each(function(_, btn) {
                        $("input:checkbox").prop('checked', false)
                    })
                });

            }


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