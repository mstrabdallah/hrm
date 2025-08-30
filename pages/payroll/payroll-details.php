<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashbord</title>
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
    <link rel="stylesheet" href="../../styles/payroll.css" />
</head>

<body>
    <div class="app">


        <?php include '../../layout/nav.php'; ?>


        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="payrollDetailsPage">
                <div class="pageS1">
                    <a href='/hrm/pages/payroll/index.php'>
                        <div class='heading mb-4'>
                            <div class='flex align gap-15'>
                                <img src='/hrm/src/icons/arrowLeft.svg' alt='' />
                                <h3>Somiaa Mahmoud</h3>
                            </div>
                        </div>
                    </a>
                </div>

                <div class='payrollCards'>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class='sectionS1'>
                                <div class='headerTitle'>Employee Salary</div>
                                <div class='payrollCard flex'>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>Pay slip Type</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>10000<span>EGP</span></div>
                                        <div class='description'>Salary</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class='sectionS1'>
                                <div class='headerTitle'>Social insurance</div>
                                <div class='payrollCard flex'>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>on employee</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>on company</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class='sectionS1'>
                                <div class='headerTitle'>Medical insurance</div>
                                <div class='payrollCard flex'>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>on employee</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>on company</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class='sectionS1'>
                                <div class='headerTitle'>Delays</div>
                                <div class='payrollCard flex'>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>0-15 MIN</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>16-30 MIN</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>31-60 MIN</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>61-... MIN</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class='sectionS1'>
                                <div class='headerTitle'>Attendance Overtime</div>
                                <div class='payrollCard flex'>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>0-15 MIN</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>16-30 MIN</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>31-60 MIN</div>
                                    </div>
                                    <div class='content'>
                                        <div class='number'>0.00 <span>EGP</span></div>
                                        <div class='description'>61-... MIN</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Allowance</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/employees/add.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Allowance Options</th>
                                    <th>Title</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Commission Sales </td>
                                    <td>Heliopolis</td>
                                    <td>10.000EGP</td>
                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Commission</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/employees/add.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Heliopolis</td>
                                    <td>10.000EGP</td>
                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Loan</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/employees/add.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Loan Options</th>
                                    <th>Title</th>
                                    <th>Loan Amount</th>
                                    <th>Reason</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Advance payment</td>
                                    <td>Heliopolis</td>
                                    <td>10.000EGP</td>
                                    <td>Reason</td>
                                    <td>01/02/2023</td>
                                    <td>01/09/2023</td>

                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Saturation Deduction</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/employees/add.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Deduction options</th>
                                    <th>Title</th>
                                    <th>Deduction Percent</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>25%</td>
                                    <td>Heliopolis</td>
                                    <td>25%</td>
                                    <td>10.000EGP</td>
                                    <td>01/09/2023</td>
                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Other Payment</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/payroll/add-otherpayment.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Heliopolis</td>
                                    <td>10.000EGP</td>
                                    <td>01/02/2023</td>
                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Overtime</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/employees/add.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Number Of Days</th>
                                    <th>Hours</th>
                                    <th>Rate</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Heliopolis</td>
                                    <td>1 days</td>
                                    <td>4 Hours</td>
                                    <td>01:30 Hours</td>
                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class='sectionS2'>
                    <div class="head withBorder flex align between">
                        <h3 class='small'>Absences</h3>
                        <div class='flex align gap-3'>
                            <button class='buttonS2  withBorder'>
                                <img src="/hrm/src/icons/all/print.svg" alt="" />
                                Print
                            </button>
                            <button class='buttonS2 withBorder'>
                                <img src="/hrm/src/icons/all/download.svg" alt="" />
                                Export
                            </button>
                            <a href='/hrm/pages/employees/add.php'>
                                <button class='buttonS1 primary'>
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                    </svg>
                                    Add New
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="searchWithDate ">
                        <div class="inputS1">
                            <input type="text" placeholder="Search....">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                            </svg>
                        </div>
                        <div class='datePickerContainer'>
                            <div class='datePicker'>
                                <h3>Start date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                            <div class='datePicker '>
                                <h3>End date</h3>
                                <div class="inputS1 noHeight">
                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                    <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tableS1 scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Absences Title</th>
                                    <th>Number Of Days</th>
                                    <th>Start Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Heliopolis</td>
                                    <td>10.000EGP</td>
                                    <td>01/02/2023</td>
                                    <td>
                                        <div class='action flex gap-3'>
                                            <div>
                                                <img src="/hrm/src/icons/all/edit2.svg" alt="" />
                                            </div>
                                            <div>
                                                <img src="/hrm/src/icons/all/delete.svg" alt="" />
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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


</body>

</html>