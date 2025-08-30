<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Permissions</title>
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
            <?php include '../../layout/header.php'; ?>

            <div class="employees">
                <div class="pageS1">

                    <div class='sectionS2'>
                        <div class="head withBorder flex align between">
                            <h3 class='small'>all Permissions</h3>
                            <div class='flex align gap-3'>
                                <button class='buttonS2  withBorder'>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.4375 5.25H12.5625V3.75C12.5625 2.25 12 1.5 10.3125 1.5H7.6875C6 1.5 5.4375 2.25 5.4375 3.75V5.25Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12 11.25V14.25C12 15.75 11.25 16.5 9.75 16.5H8.25C6.75 16.5 6 15.75 6 14.25V11.25H12Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M15.75 7.5V11.25C15.75 12.75 15 13.5 13.5 13.5H12V11.25H6V13.5H4.5C3 13.5 2.25 12.75 2.25 11.25V7.5C2.25 6 3 5.25 4.5 5.25H13.5C15 5.25 15.75 6 15.75 7.5Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.75 11.25H11.8425H5.25" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5.25 8.25H7.5" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                    Print
                                </button>
                                <button class='buttonS2 withBorder'>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.33 6.67505C15.03 6.90755 16.1325 8.29505 16.1325 11.3325V11.43C16.1325 14.7825 14.79 16.125 11.4375 16.125H6.55499C3.20249 16.125 1.85999 14.7825 1.85999 11.43V11.3325C1.85999 8.31755 2.94749 6.93005 5.60249 6.68255" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9 1.5V11.16" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M11.5125 9.48755L8.99999 12L6.48749 9.48755" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Export
                                </button>

                                <a href="/hrm/pages/employees/add-permission.php">
                                    <button class="buttonS1 primary">
                                        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white"></path>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white"></path>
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
                                    <div class="inputS1">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input style="width: 225px;" value="16/12/2024" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                    </div>
                                </div>
                                <div class='datePicker '>
                                    <h3>End date</h3>
                                    <div class="inputS1">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tableS1 scroll trPointer">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            <div class='icon'>
                                                <svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M6.76001 7.62C8.79001 7.62 10.45 5.97 10.45 3.94C10.45 1.91 8.80001 0.25 6.76001 0.25C4.73001 0.25 3.08001 1.9 3.08001 3.94C3.08001 5.98 4.73001 7.62 6.76001 7.62Z" fill="#868686" />
                                                    <path d="M9.64001 9.05005H4.37001C2.01001 9.05005 0.100006 10.97 0.100006 13.32V14C0.100006 14.96 0.890006 15.75 1.85001 15.75H12.16C13.12 15.75 13.91 14.96 13.91 14V13.33C13.91 10.97 11.99 9.05005 9.64001 9.05005Z" fill="#868686" />
                                                </svg>
                                            </div>
                                        </th>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Date</th>
                                        <th>Job Title</th>
                                        <th>Permissions</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $colors = array(1, 2, 3, 4);

                                    foreach ($colors as $value) {
                                        echo ' 
                                            <tr data-row-key="' . $value . '" class="ant-table-row ant-table-row-level-0" >
                                            
                                                <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                    <div class="userTabl user">
                                                        <img src="/hrm/src/icons/all/user.svg" />
                                                    </div>

                                                    <div class="tooltip">view History</div>
                                                </td>

                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                    323323
                                                    <div class="tooltip">view History</div>
                                                </td>
                                                <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                Omar Ahmed
                                                <div class="tooltip">view History</div>
                                                </td>
                                                <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                13/2/2022
                                                <div class="tooltip">view History</div>
                                                </td>
                                                <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                Ui/Ux Designer
                                                <div class="tooltip">view History</div>
                                                </td>
                                                <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                1 hour <p>from 9 to 10 Am</p>
                                                <div class="tooltip">view History</div>
                                                </td>
                                                <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                    <div class="buttonS2 danger">Rejected</div>
                                                    <div class="tooltip">view History</div>
                                                </td>
                                                <td >
                                                    <div class="actions flex gap-3">
                                                        <button onclick="alert(213)" class="buttonS1 primary">Accept</button>
                                                        <button class="buttonS1 rejected"  type="button"  data-bs-toggle="modal" data-bs-target="#rejectResson">Reject</button>
                                                    </div>
                                                </td>
                                            </tr>



                                            <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="id' . $value . '" aria-labelledby="id1Label">
                                                    <div class=" drawerS1">
                                                        <div class="head_ flex align between">
                                                            <div class="flex align gap-25">
                                                                <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z" fill="black"/>
                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z" fill="black"/>
                                                                    </svg>
                                                                </div>
                                                                <h3>Permission Details</h3>
                                                            </div>
                                                            <div class="flex gap-15">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M7.25 7H16.75V5C16.75 3 16 2 13.75 2H10.25C8 2 7.25 3 7.25 5V7Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M16 15V19C16 21 15 22 13 22H11C9 22 8 21 8 19V15H16Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M21 10V15C21 17 20 18 18 18H16V15H8V18H6C4 18 3 17 3 15V10C3 8 4 7 6 7H18C20 7 21 8 21 10Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M17 15H15.79H7" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M7 11H10" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>

                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M16.44 8.8999C20.04 9.2099 21.51 11.0599 21.51 15.1099V15.2399C21.51 19.7099 19.72 21.4999 15.25 21.4999H8.73998C4.26998 21.4999 2.47998 19.7099 2.47998 15.2399V15.1099C2.47998 11.0899 3.92998 9.2399 7.46998 8.9099" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M12 2V14.88" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M15.3499 12.6499L11.9999 15.9999L8.6499 12.6499" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>

                                                            </div>
                                                        </div>

                                                        <div class="contentDrawer scroll">

                                                            <div class="sectionDDS1 section">
                                                                <div data-bs-toggle="collapse" data-bs-target="#employeeInformation" aria-expanded="true" aria-controls="employeeInformation">
                                                                    <div class="ant-collapse">
                                                                        <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                            <div class="ant-collapse-expand-icon">
                                                                                <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                    <g></g>
                                                                                    <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                                </svg>
                                                                            </div>
                                                                            <span class="ant-collapse-header-text">Employee Details</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="collapse show" id="employeeInformation">
                                                                    <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                        <div class="ant-collapse-item ant-collapse-item-active">
                                                                            <div class="ant-collapse-content ant-collapse-content-active">
                                                                                <div class="ant-collapse-content-box">
                                                                                    
                                                                                    <div class="cards">
                                                                                        <div class="cardS1 flex align">
                                                                                            <div class="name">Name</div>
                                                                                            <div class="des">Mariam Osama</div>
                                                                                        </div>
                                                                                        <div class="cardS1 flex align">
                                                                                            <div class="name">Code</div>
                                                                                            <div class="des">123456</div>
                                                                                        </div>
                                                                                        <div class="cardS1 flex align">
                                                                                            <div class="name">Job Title</div>
                                                                                            <div class="des">UI Designers</div>
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="sectionHistory sectionDDS1 section">
                                                                <div data-bs-toggle="collapse" data-bs-target="#allPermissions" aria-expanded="true" aria-controls="allPermissions">
                                                                    <div class="ant-collapse">
                                                                        <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                            <div class="ant-collapse-expand-icon">
                                                                                <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                    <g></g>
                                                                                    <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                                </svg>
                                                                            </div>
                                                                            <span class="ant-collapse-header-text">All Permissions</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="collapse show" id="allPermissions">
                                                                    <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                        <div class="ant-collapse-item ant-collapse-item-active">
                                                                            <div class="ant-collapse-content ant-collapse-content-active">
                                                                                <div class="ant-collapse-content-box">
                                                                                    <div class="cardS1 datePicker my-4">
                                                                                        <div class="name mb-3">Start date</div>
                                                                                        <div class="inputS1">
                                                                                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                                            <input type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="cardS1 datePicker my-4">
                                                                                        <div class="name mb-3">end date</div>
                                                                                        <div class="inputS1">
                                                                                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                                            <input type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="sectionDDS1 section">
                                                                <div class="collapse show" id="allPermissions">
                                                                <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                <div class="ant-collapse-item ant-collapse-item-active">
                                                                    <div class="ant-collapse-content ant-collapse-content-active">
                                                                        <div class="ant-collapse-content-box">
                                                                            <div class="editIcon flex align gap-3">
                                                                                <div data-bs-toggle="offcanvas" data-bs-target="#edit' . $value . '" aria-controls="edit' . $value . '">
                                                                                    <img src="/hrm/src/icons/edit.svg" />
                                                                                </div>
                                                                                <div>
                                                                                    <img src="/hrm/src/icons/delete.svg" />
                                                                                </div>
                                                                            </div>
                                                                            <div class="cards">
                                                                                <div class="cardS1 flex align">
                                                                                    <div class="name">Date</div>
                                                                                    <div class="des">01/02/22023</div>
                                                                                </div>
                                                                                <div class="cardS1 flex align">
                                                                                    <div class="name">Time</div>
                                                                                    <div class="des">From 09:00 AM To 10:00 AM</div>
                                                                                </div>
                                                                                <div class="cardS1 flex align">
                                                                                    <div class="name">Status</div>
                                                                                    <div class="buttonS2 danger small">Rejected</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>
                                            </div>

                                            <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="edit' . $value . '" aria-labelledby="edit1Label">
                                                <div class=" drawerS1">
                                                    <div class="head_">
                                                        <h3>Permission Details</h3>
                                                    </div>

                                                    <div class="contentDrawer scroll">

                                                        <div class="sectionHistory sectionDDS1 section">
                                                            <div data-bs-toggle="collapse" data-bs-target="#employeeInformation" aria-expanded="true" aria-controls="employeeInformation">
                                                                <div class="ant-collapse">
                                                                    <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                        <div class="ant-collapse-expand-icon">
                                                                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                <g></g>
                                                                                <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                            </svg>
                                                                        </div>
                                                                        <span class="ant-collapse-header-text">Employee Details</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="collapse show" id="employeeInformation">
                                                                <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                    <div class="ant-collapse-item ant-collapse-item-active">
                                                                        <div class="ant-collapse-content ant-collapse-content-active">
                                                                            <div class="ant-collapse-content-box">
                                                                                <div class="col-sm-8 col-md-9">
                                                                                    <div class="cards">
                                                                                        <div class="cardS1 flex align">
                                                                                            <div class="name">Name</div>
                                                                                            <div class="des">Mariam Osama</div>
                                                                                        </div>
                                                                                        <div class="cardS1 flex align">
                                                                                            <div class="name">Code</div>
                                                                                            <div class="des">123456</div>
                                                                                        </div>
                                                                                        <div class="cardS1 flex align">
                                                                                            <div class="name">Job Title</div>
                                                                                            <div class="des">UI Designers</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="sectionHistory sectionDDS1 section">
                                                            <div data-bs-toggle="collapse" data-bs-target="#allPermissions" aria-expanded="true" aria-controls="allPermissions">
                                                                <div class="ant-collapse">
                                                                    <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                        <div class="ant-collapse-expand-icon">
                                                                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                <g></g>
                                                                                <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                            </svg>
                                                                        </div>
                                                                        <span class="ant-collapse-header-text">All Permissions</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="collapse show" id="allPermissions">
                                                                <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                    <div class="ant-collapse-item ant-collapse-item-active">
                                                                        <div class="ant-collapse-content ant-collapse-content-active">
                                                                            <div class="ant-collapse-content-box">
                                                                                <div class="cardS1 datePicker my-4">
                                                                                    <div class="name mb-3">Start date</div>
                                                                                    <div class="inputS1">
                                                                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                                        <input type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="cardS1 datePicker my-4">
                                                                                    <div class="name mb-3">end date</div>
                                                                                    <div class="inputS1">
                                                                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                                        <input type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="sectionDDS1 section">
                                                            <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                
                                                                <div class="flex align between">
                                                                    <span class="ant-collapse-header-text">Edit Permission</span>
                                                                    <div data-bs-toggle="offcanvas" data-bs-target="#id" aria-controls="id">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M21 5.97998C17.67 5.64998 14.32 5.47998 10.98 5.47998C9 5.47998 7.02 5.57998 5.04 5.77998L3 5.97998" stroke="#FF1B0C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                            <path d="M8.5 4.97L8.72 3.66C8.88 2.71 9 2 10.69 2H13.31C15 2 15.13 2.75 15.28 3.67L15.5 4.97" stroke="#FF1B0C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                            <path d="M18.8499 9.13989L18.1999 19.2099C18.0899 20.7799 17.9999 21.9999 15.2099 21.9999H8.7899C5.9999 21.9999 5.9099 20.7799 5.7999 19.2099L5.1499 9.13989" stroke="#FF1B0C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                            <path d="M10.3301 16.5H13.6601" stroke="#FF1B0C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                            <path d="M9.5 12.5H14.5" stroke="#FF1B0C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            
                                                                <div class="ant-collapse-content-box">
                                                                    <form>
                                                                        <div class="cardS1 datePicker my-4">
                                                                            <div class="name mb-3">Date</div>
                                                                            <div class="inputS1">
                                                                                <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                                <input type="text" value="" placeholder="Set The Time" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                                                            </div>
                                                                        </div>

                                                                        <div class="cardS1 datePicker my-4">
                                                                            <div class="name mb-3">Start Time</div>
                                                                            <div class="inputS1">
                                                                                <input type="time"  id="startTime" name="startTime"/>
                                                                            </div>
                                                                        </div>

                                                                        <div class="cardS1 datePicker my-4">
                                                                            <div class="name mb-3">End Time</div>
                                                                            <div class="inputS1">
                                                                                <input type="time"  id="startTime" name="startTime"/>
                                                                            </div>
                                                                        </div>

                                                                        <div class="my-4">
                                                                            <div class="name mb-3">Status</div>
                                                                            <div class="inputS1">
                                                                                <select>
                                                                                    <option value=" Rejected">Rejected</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="flex align end gap-15">
                                                                            <button class="buttonS1 rejected">
                                                                                Cancel
                                                                            </button>
                                                                            <button class="buttonS1 primary">
                                                                                Save
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="sectionDDS1 section">
                                                            <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                
                                                                <div class="ant-collapse-content-box">
                                                                    <div class="editIcon flex align gap-3">
                                                                        <div data-bs-toggle="offcanvas" data-bs-target="#edit' . $value . '" aria-controls="edit' . $value . '">
                                                                            <img src="/hrm/src/icons/edit.svg" />
                                                                        </div>
                                                                        <div>
                                                                            <img src="/hrm/src/icons/delete.svg" />
                                                                        </div>
                                                                    </div>
                                                                    <div class="cards">
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Date</div>
                                                                            <div class="des">01/02/22023</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Time</div>
                                                                            <div class="des">From 09:00 AM To 10:00 AM</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Status</div>
                                                                            <div class="buttonS2 danger small">Rejected</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Reason</div>
                                                                            <div class="des">Reason of rejection</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        ';
                                    }
                                    ?>
                                </tbody>
                            </table>

                            <!-- <div class="status enabled">Pending</div> -->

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

        </div>
    </div>



    <div class="modal fade customeModal" id="rejectResson" tabindex="-1" aria-labelledby="rejectRessonLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <form class="formS1">
                        <div class="sectionS2">
                            <div class="head withBorder flex align between">
                                <h3 class='small'>Reject Details</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="content">
                                <div class="">
                                    <label for="ID" class="form-label">Reason</label>
                                    <div class="inputS1">
                                        <input type="text" id="clockOut" placeholder='Enter Reason'>
                                    </div>
                                </div>

                                <div class="flex align end gap-15 mt-5 mb-4">
                                    <button class="buttonS1 rejected" data-bs-dismiss="modal" aria-label="Close">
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



    <!--  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="../../js/timePicker.js"></script>
    <script src="../../js/app.js"></script>
    <!--  -->

    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>



    <script>

    </script>



</body>

</html>