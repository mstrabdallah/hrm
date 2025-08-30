<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/all.css" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <!--  -->
    <link rel="stylesheet" href="../../styles/settings.css" />

    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script type="module" src="/hrm/js/mapPlaces.js"></script>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Or for RTL support -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />
</head>

<body class='layout'>
    <div class="app">


        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>


        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="attendancePage">
                <div class="pageS1">

                    <div class="tabsS1">
                        <ul class="nav nav-pills mb-3 scrollS2" id="pills-tab" role="tablist" style="padding: 0px 10px;">
                            <li class="nav-item" role="presentation">
                                <div class="nav-link active" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab" aria-controls="attendance" aria-selected="true">Attendance</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="attendanceMovement-tab" data-bs-toggle="tab" data-bs-target="#attendanceMovement" type="button" role="tab" aria-controls="attendanceMangment" aria-selected="true">Attendance Movement</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="vacationsTypes-tab" data-bs-toggle="pill" data-bs-target="#vacationsTypes" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Vacations Types</div>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="attendance" role="tabpanel" aria-labelledby="attendance-tab">
                            <form action="" class="formS1">
                                <div class='sectionS2'>
                                    <div class="head withBorder flex align between">
                                        <h3 class='small'>Attendance Time</h3>
                                    </div>

                                    <div class="content">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="startTime" class="form-label">Company Start Time *</label>
                                                <div class="inputS1">
                                                    <img src="/hrm/src/icons/clock.svg" class="iconImg" />
                                                    <input name="from" class="time-pickable" id="startTime" placeholder="Enter Company Start Time" readonly />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="endTime" class="form-label">Company End Time *</label>
                                                <div class="inputS1">
                                                    <img src="/hrm/src/icons/clock.svg" class="iconImg" />
                                                    <input name="from" class="time-pickable" id="endTime" placeholder="Enter Company End Time" readonly />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="gracePeriodAfter" class="form-label">Company Grace Period</label>
                                                <div class="inputS1">
                                                    <input type="number" id="gracePeriodAfter" value="2" placeholder='Enter Company Grace Period Before'>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="gracePeriodBefore" class="form-label">Company Grace Period Before</label>
                                                <div class="inputS1">
                                                    <input type="number" id="gracePeriodBefore" value="2" placeholder='Enter Company Grace Period Before'>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="periodEndBefore" class="form-label">Company grace period end before</label>
                                                <div class="inputS1">
                                                    <input type="number" id="periodEndBefore" value="2" placeholder='Enter Company grace period end before'>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="periodEndAfter" class="form-label">Company grace period end After</label>
                                                <div class="inputS1">
                                                    <input type="number" id="periodEndAfter" value="2" placeholder='Enter Company grace period end After'>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="breaksStartTime" class="form-label">Breaks Start Time</label>
                                                <div class="inputS1">
                                                    <img src="/hrm/src/icons/clock.svg" class="iconImg" />
                                                    <input name="from" class="time-pickable" id="breaksStartTime" placeholder="Enter Breaks Start Time" readonly />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="breaksEndTime" class="form-label">Breaks End Time</label>
                                                <div class="inputS1">
                                                    <img src="/hrm/src/icons/clock.svg" class="iconImg" />
                                                    <input name="from" class="time-pickable" id="breaksEndTime" placeholder="Enter Breaks End Time" readonly />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="workHours" class="form-label">Work Hours</label>
                                                <div class="inputS1">
                                                    <input type="number" id="workHours" value="2" placeholder='Enter Work Hours'>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="weekVacations" class="form-label">Week Vacations</label>
                                                <div class="inputS1 multipleSelect">
                                                    <select class="form-select" id="multipleSelectWeekVacations" data-placeholder="Choose anything" multiple>
                                                        <option>Friday</option>
                                                        <option>Saturday</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="flex align gap-3" style="margin-bottom: 10px">
                                                    <label for="ipAddress" class="m-0">ip Address</label>
                                                    <div class="form-switch m-0">
                                                        <input class="form-check-input" type="checkbox" id="ipAddress" checked  onChange="switchInput(event, 'multipleSelectIpAddress')">
                                                    </div>
                                                </div>
                                                <div class="inputS1 multipleSelect">
                                                    <select class="form-select" id="multipleSelectIpAddress" data-placeholder="Choose anything" multiple>
                                                        <option>d0:21:f9:5a:32:45</option>
                                                        <option>d0:21:f9:5a:32:45</option>
                                                        <option>d0:21:f9:5a:32:45</option>
                                                        <option>d0:21:f9:5a:32:45</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <label for="permissionMonthlyLimit" class="form-label">Permission monthly limit</label>
                                                <div class="inputS1">
                                                    <input type="number" id="permissionMonthlyLimit" value="2" placeholder='Enter Permission monthly limit'>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="flex align gap-3" style="margin-bottom: 10px">
                                                    <label for="timeZone" class="m-0">Time zone</label>
                                                    <div class="form-switch m-0">
                                                        <input class="form-check-input" type="checkbox" role="switch" checked id="timeZone" onChange="switchInput(event, 'timeZoneSelect')">
                                                    </div>
                                                </div>
                                                <div class="inputS1">
                                                    <select id="timeZoneSelect">
                                                        <option value=" (GMT+ 2:00)African Cairo (Easter European Time)">(GMT+ 2:00)African Cairo (Easter European Time)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="flex align gap-3 mb-3">
                                                    <label for="locationOnMap" class="m-0">Location On Map</label>
                                                    <div class="form-switch m-0">
                                                        <input class="form-check-input" type="checkbox" checked id="locationOnMap" onChange="switchInput(event, 'timeZoneMap')">
                                                    </div>
                                                </div>
                                                <div class="googleMapS1" id="timeZoneMap">
                                                    <input id="pac-input" class="controls" type="text" id="googleMapInput" placeholder="Search Box" />
                                                    <div id="map"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex align end gap-15">
                                    <button class="buttonS1 rejected" type="button" data-bs-dismiss="modal" aria-label="Close">
                                        Cancel
                                    </button>
                                    <button class="buttonS1 primary" type="submit">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="vacationsTypes" role="tabpanel" aria-labelledby="vacationsTypes-tab">
                            <div class='sectionS2'>
                                <div class="head withBorder flex align between">
                                    <div class="inputS1 customeSelect">
                                        <select>
                                            <option value="">Company Vacations</option>
                                            <option value="Formal Vacations ">Formal Vacations </option>
                                            <option value="All Vacations">All Vacations</option>
                                        </select>
                                        <p>( 07 Vacations )</p>
                                    </div>
                                    <button class='buttonS1 primary'  data-bs-toggle="modal" data-bs-target="#addNew">
                                        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                        </svg>
                                        Add New
                                    </button>
                                </div>


                                <div class="tableS1 scroll">
                                    <!-- change table on change select  -->
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Vacation N...</th>
                                                <th>Name</th>
                                                <th>Yearly limit</th>
                                                <th>Monthly limit</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>01</td>
                                                <td>Annual Leaves</td>
                                                <td>21 Days</td>
                                                <td>21 Days</td>
                                                <td>
                                                    <div class='action flex gap-3'>
                                                        <div data-bs-toggle="modal" data-bs-target="#addNew">
                                                            <img src="/hrm/src/icons/all/edit.svg" alt="" />
                                                        </div>
                                                        <div data-bs-toggle="modal" data-bs-target="#confirm1">
                                                            <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- <table>
                                        <thead>
                                            <tr>
                                                <th>Vacation N...</th>
                                                <th>Name</th>
                                                <th>Details</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>01</td>
                                                <td>the January 25 Revolution and the Police Day</td>
                                                <td>Sunday 08 January</td>
                                                <td>
                                                    <div class='action flex gap-3'>
                                                        <div data-bs-toggle="modal" data-bs-target="#addNew">
                                                            <img src="/hrm/src/icons/all/edit.svg" alt="" />
                                                        </div>
                                                        <div  data-bs-toggle="modal" data-bs-target="#confirm1">
                                                            <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table> -->

                                    <!-- <table>
                                        <thead>
                                            <tr>
                                                <th>Vacation N...</th>
                                                <th>Name</th>
                                                <th>Details</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>01</td>
                                                <td>Annual Leaves</td>
                                                <td>21 Days</td>
                                                <td>
                                                    <div class='action flex gap-3'>
                                                        <div data-bs-toggle="modal" data-bs-target="#addNew">
                                                            <img src="/hrm/src/icons/all/edit.svg" alt="" />
                                                        </div>
                                                        <div  data-bs-toggle="modal" data-bs-target="#confirm1">
                                                            <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table> -->
                                </div>
                            </div>


                            <div class="paginationS1 flex gap-4 align">
                                <span class="Showing">
                                    Showing 4 of 256 data
                                </span>

                                <div>
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination">

                                            <li class="page-item active" aria-current="page">
                                                <a class="page-link" href="#">1</a>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane fade" id="attendanceMovement" role="tabpanel" aria-labelledby="attendanceMovement-tab">
                            <div class='sectionS2'>
                                <div class="head withBorder flex align between">
                                    <div class="search m-0 p-0" style="width: 300px">
                                        <div class="inputS1">
                                            <input type="text" placeholder="Search....">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                                            </svg>

                                        </div>
                                    </div>
                                    <button class='buttonS1 primary'  data-bs-toggle="modal" data-bs-target="#addNewAttendanceMovement">
                                        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                        </svg>
                                        Add New
                                    </button>
                                </div>


                                <div class="tableS1 scroll">
                                    <!-- change table on change select  -->
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Statust</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>20/04/2023</td>
                                                <td>20/04/2023</td>
                                                <td><div class="buttonS2 sucsses">Opened</div></td>
                                                <td>
                                                    <div class='action flex gap-3'>
                                                        <div data-bs-toggle="modal" data-bs-target="#addNew">
                                                            <img src="/hrm/src/icons/all/edit.svg" alt="" />
                                                        </div>
                                                        <div data-bs-toggle="modal" data-bs-target="#confirm1">
                                                            <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="paginationS1 flex gap-4 align">
                                <span class="Showing">
                                    Showing 4 of 256 data
                                </span>

                                <div>
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination">

                                            <li class="page-item active" aria-current="page">
                                                <a class="page-link" href="#">1</a>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="modal fade" id="confirm1" abindex="-1" aria-hidden="true">
                        <div class="modal-dialog confirmS1 ">
                            <div class="content">
                                <div class="des">Are you sure you want to remove this Item?</div>
                                <div class="btns">
                                    <button type="submit" class="buttonS2 danger">remove</button>
                                    <button type="button" class="buttonS2 cancel" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add New Vacation  Modal -->
                    <div class="modal fade customeModal" id="addNew" tabindex="-1" aria-labelledby="addNewLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <form class="formS1">
                                        <div class="sectionS2">
                                            <div class="head withBorder flex align between">
                                                <h3 class='small'>Add New Vacation</h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="content">
                                                <div class="">
                                                    <label for="vacationName" class="form-label">Vacation Name</label>
                                                    <div class="inputS1">
                                                        <input type="text" id="vacationName" placeholder='Enter Vacation Name'>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <label for="yearlyLimit" class="form-label">Yearly Limit</label>
                                                    <div class="inputS1">
                                                        <input type="text" id="yearlyLimit" placeholder='Enter Yearly Limit'>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <label for="monthlyLimit" class="form-label">Monthly Limit</label>
                                                    <div class="inputS1">
                                                        <input type="text" id="monthlyLimit" placeholder='Enter Monthly Limit'>
                                                    </div>
                                                </div>
                                                <div class="flex align end gap-15 mt-5 mb-4">
                                                    <button class="buttonS1 rejected" type="button" data-bs-dismiss="modal" aria-label="Close">
                                                        Cancel
                                                    </button>
                                                    <button class="buttonS1 primary" type="submit">
                                                        Save
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add New Attendance Movement  Modal -->
                    <div class="modal fade customeModal" id="addNewAttendanceMovement" tabindex="-1" aria-labelledby="addNewAttendanceMovementLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <form class="formS1">
                                        <div class="sectionS2">
                                            <div class="head withBorder flex align between">
                                                <h3 class='small'>Add New Attendance Movement</h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="content">
                                                <div class="">
                                                    <label for="startDate" class="form-label">Start date</label>
                                                    <div class="inputS1">
                                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                        <input type="text" id="startDate" class="datePickerBasic" placeholder='Enter Start date'>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <label for="endDate" class="form-label">End Date</label>
                                                    <div class="inputS1">
                                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                        <input type="text" id="endDate"  class="datePickerBasic" placeholder='Enter End Date'>
                                                    </div>
                                                </div>
                                                <div class="flex align end gap-15 mt-5 mb-4">
                                                    <button class="buttonS1 rejected" type="button" data-bs-dismiss="modal" aria-label="Close">
                                                        Cancel
                                                    </button>
                                                    <button class="buttonS1 primary" type="submit">
                                                        Save
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!--  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js'></script>
    <script src="../../js/app.js"></script>
    <!--  -->


    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script><script src="../../js/datePicker.js"></script>

    <!-- google -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBI_RMou3a6VxOpnnIp-oXR5XX9vowQYLg&callback=initAutocomplete&libraries=places&v=weekly" defer></script>

    <!-- Multiple Select -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
    <script>
        $( '#multipleSelectWeekVacations' ).select2( {
            theme: "bootstrap-5",
            width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
            placeholder: $( this ).data( 'placeholder' ),
            closeOnSelect: false,
        } );
        
        $( '#multipleSelectIpAddress' ).select2( {
            theme: "bootstrap-5",
            width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
            placeholder: $( this ).data( 'placeholder' ),
            closeOnSelect: false,
        } );
    </script>

    <script>
        const switchInput = (event, inputId) => {
            let getInput = document.getElementById(inputId);

            if (event.target.checked) {
                getInput.removeAttribute('disabled')
                getInput.classList.remove("disabled")
            } else {
                getInput.setAttribute('disabled', true)
                getInput.classList.add("disabled")
            }
        }
    </script>

</body>

</html>