<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Payrolls</title>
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

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>

        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>


            <div class="payrollPage">

                <div class="pageS1">

                    <div class='sectionS2'>
                        <div class="head withBorder flex align between">
                            <h3 class='small'>all Payrolls </h3>
                            <div class='flex align gap-3'>
                                <button class='buttonS2  withBorder'>
                                    <img src="/hrm/src/icons/all/print.svg" class="iconImg" />
                                    Print
                                </button>
                                <button class='buttonS2 withBorder'>
                                    <img src="/hrm/src/icons/all/upload.svg" class="iconImg" />
                                    Import
                                </button>
                                <button class='buttonS2 withBorder'>
                                    <img src="/hrm/src/icons/all/download.svg" class="iconImg" />
                                    Export
                                </button>
                                <button class='buttonS1 primary'>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.58272 8.3623H5.59522C5.12272 8.3623 4.74023 8.74477 4.74023 9.21727V13.0573H7.58272V8.3623V8.3623Z" stroke="white" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9.57117 4.9502H8.43116C7.95866 4.9502 7.57617 5.33271 7.57617 5.80521V13.0502H10.4187V5.80521C10.4187 5.33271 10.0437 4.9502 9.57117 4.9502Z" stroke="white" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.4113 9.6377H10.4238V13.0502H13.2663V10.4927C13.2588 10.0202 12.8763 9.6377 12.4113 9.6377Z" stroke="white" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6.75 16.5H11.25C15 16.5 16.5 15 16.5 11.25V6.75C16.5 3 15 1.5 11.25 1.5H6.75C3 1.5 1.5 3 1.5 6.75V11.25C1.5 15 3 16.5 6.75 16.5Z" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Monthly payroll Log
                                </button>
                                <button class='buttonS1 primary'>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.5 4.5V6.315C16.5 7.5 15.75 8.25 14.565 8.25H12V3.0075C12 2.175 12.6825 1.5 13.515 1.5C14.3325 1.5075 15.0825 1.8375 15.6225 2.3775C16.1625 2.925 16.5 3.675 16.5 4.5Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M1.5 5.25V15.75C1.5 16.3725 2.20498 16.725 2.69998 16.35L3.9825 15.39C4.2825 15.165 4.7025 15.195 4.9725 15.465L6.21748 16.7175C6.50998 17.01 6.99002 17.01 7.28252 16.7175L8.54251 15.4575C8.80501 15.195 9.225 15.165 9.5175 15.39L10.8 16.35C11.295 16.7175 12 16.365 12 15.75V3C12 2.175 12.675 1.5 13.5 1.5H5.25H4.5C2.25 1.5 1.5 2.8425 1.5 4.5V5.25Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M4.5 6.75H9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5.0625 9.75H8.4375" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Payroll Bar
                                </button>
                                <button class='buttonS1 primary' type="button" data-bs-toggle="modal" data-bs-target="#bulkPayment">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.125 10.3122C7.125 11.0397 7.68751 11.6247 8.37751 11.6247H9.78749C10.3875 11.6247 10.875 11.1147 10.875 10.4772C10.875 9.79468 10.575 9.54719 10.1325 9.38969L7.875 8.60218C7.4325 8.44468 7.13251 8.20469 7.13251 7.51469C7.13251 6.88469 7.61999 6.36719 8.21999 6.36719H9.63C10.32 6.36719 10.8825 6.95219 10.8825 7.67969" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9 5.625V12.375" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M16.5 9C16.5 13.14 13.14 16.5 9 16.5C4.86 16.5 1.5 13.14 1.5 9C1.5 4.86 4.86 1.5 9 1.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M16.5 4.5V1.5H13.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.75 5.25L16.5 1.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Bulk payment
                                </button>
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
                                <div class='selectWithIcon'>
                                    <div class="inputS1">
                                        <img src="/hrm/src/icons/userS3.svg" class="iconImg" />
                                        <select>
                                            <option value="">All</option>
                                        </select>
                                    </div>
                                </div>
                                <div class='datePicker'>
                                    <div class="inputS1">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input style="width: 225px;" type="text" value="" placeholder="Feb 2023" class="datePickerMonth" autocomplete="off" />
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
                                        <th>Job Title</th>
                                        <th>Department</th>
                                        <th>Total </th>
                                        <th>Status </th>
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
    
                                                        <div class="tooltip">View Details</div>
                                                    </td>
    
                                                    <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        323323
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        Omar Ahmed
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        Graphic Designer
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        Marketing
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        8 K
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        <div class="buttonS2 pending">Pending</div>
                                                        <div class="tooltip">View Details</div>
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
                                                                    <h3>Payroll Details</h3>
                                                                </div>
                                                                <div class="flex gap-15">
                                                                    <div data-bs-toggle="modal" data-bs-target="#bulkPayment"  data-bs-dismiss="offcanvas" aria-label="Close">
                                                                        <img src="/hrm/src/icons/all/card.svg" class="iconImg" />
                                                                    </div>
                                                                    <img src="/hrm/src/icons/all/print.svg" class="iconImg" />
                                                                    <img src="/hrm/src/icons/all/download.svg" class="iconImg" />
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
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Date</div>
                                                                                                <div class="des">1/1/2023</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Department</div>
                                                                                                <div class="des">Marketing</div>
                                                                                            </div>
                                                                                        </div>
    
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
    
                                                                </div>

                                                                 <div class="sectionDDS1 section">
                                                                    <div class="flex align between">
                                                                        <div class="ant-collapse"  data-bs-toggle="collapse" data-bs-target="#monthlyPayroll" aria-expanded="true" aria-controls="monthlyPayroll">
                                                                            <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                                <div class="ant-collapse-expand-icon">
                                                                                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                        <g></g>
                                                                                        <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                                    </svg>
                                                                                </div>
                                                                                <span class="ant-collapse-header-text">Monthly payroll record</span>
                                                                            </div>
                                                                        </div>
                                                                        <a href="/hrm/pages/payroll/payroll-details.php">
                                                                            See More Details
                                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                <path d="M14.4299 5.92969L20.4999 11.9997L14.4299 18.0697" stroke="#066163" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                                <path d="M3.5 12H20.33" stroke="#066163" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                            </svg>
                                                                        </a>
                                                                    </div>
    
                                                                    <div class="collapse show" id="monthlyPayroll">
                                                                        <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                            <div class="ant-collapse-item ant-collapse-item-active">
                                                                                <div class="ant-collapse-content ant-collapse-content-active">
                                                                                    <div class="ant-collapse-content-box">
                                                                                        
                                                                                        <div class="cards">
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Basic Salary</div>
                                                                                                <div class="des">$ 15.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Other allowances</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Overtime</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">sales percentage</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Other dues</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Total due</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Employee social insurance</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Employee medical insurance</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Absence</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">vacations</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Advanced Loans</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Other deductions</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Total deduction</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align">
                                                                                                <div class="name">Net salary</div>
                                                                                                <div class="des">$ 0.00</div>
                                                                                            </div>
                                                                                            <div class="cardS1 flex align fw-bolder fs-6 ">
                                                                                                <div class="name">Total salary</div>
                                                                                                <div class="des">15K</div>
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
                                                </div>
                                            ';
                                    }
                                    ?>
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

                    <!-- bulk payment -->
                    <div class="modal fade" id="bulkPayment" abindex="-1" aria-hidden="true">
                        <div class="modal-dialog confirmS2 ">
                            <div class="content">
                                <div class="contentHead flex align between">
                                    <h3 class="title">Bulk Payment</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="des">Total Unpaid Employee 43 out of 45</div>
                                <div class="btns">
                                    <button type="submit" class="buttonS1 primary">Bulk Payment</button>
                                    <button type="button" class="buttonS2 cancel" data-bs-dismiss="modal">Close</button>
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
    <script src="../../js/app.js"></script>
    <!--  -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>




    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>

</body>

</html>