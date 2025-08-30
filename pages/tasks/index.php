<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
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
    <link rel="stylesheet" href="../../styles/tasks.css" />


</head>

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>

        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="tasksPage">
                <div class="pageS1">

                    <div class='sectionS2'>
                        <div class="head withBorder flex align between">
                            <h3 class='small'>All Tasks</h3>
                            <div class='flex align gap-3'>
                                <button class='buttonS2 withBorder gap-4' id="toggleBtn" onclick="addNewCheckbox(event)">
                                    Filter
                                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.9465 0.453125H4.79316H1.05317C0.413166 0.453125 0.0931657 1.22646 0.546499 1.67979L3.99983 5.13312C4.55317 5.68646 5.45317 5.68646 6.0065 5.13312L7.31983 3.81979L9.45983 1.67979C9.9065 1.22646 9.5865 0.453125 8.9465 0.453125Z" fill="#292D32"/>
                                    </svg>
                                </button>
                                <a href='/hrm/pages/tasks/add.php'>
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
                        

                        <div id="filterSection"  class="formS1">
                            <form action="">
                                <div class="content contentForm">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="labels" class="form-label">Labels</label>
                                            <div class="inputS1">
                                                <input type="text" value="" id="labels" placeholder="Enter Labels" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="employee" class="form-label">Employee</label>
                                            <div class="inputS1">
                                                <select id="employee">
                                                    <option value=" Employee Name">Name</option>
                                                </select>     
                                            </div>
                                        </div>
    
                                        <div class="col-lg-6">
                                            <label for="startDate" class="form-label">Start Date</label>
                                            <div class="inputS1">
                                                <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                <input type="text" value="" id="startDate" placeholder="Start Date" class="datePickerBasic" autocomplete="off" />
                                            </div>
                                        </div>
    
                                        <div class="col-lg-6">
                                            <label for="endDate" class="form-label">End Date</label>
                                            <div class="inputS1">
                                                <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                <input type="text" value="" id="endDate" placeholder="End Date" class="datePickerBasic" autocomplete="off" />
                                            </div>
                                        </div>
    
                                        <div class="col-lg-6">
                                            <label for="status" class="form-label">Status</label>
                                            <div class="inputS1">
                                                <select id='status'>
                                                    <option value="toDo">To Do</option>
                                                </select>     
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="content flex align gap-4">
                                    <button class='buttonS1 primary' type="submit">
                                        Filter
                                    </button>
                                    <button class='buttonS2 noBG resetBtn' type="button">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="search flex align gap-4">
                            <div class="inputS1">
                                <input type="text" placeholder="Search....">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                    <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                    <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                    <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                                </svg>
                            </div>
                            <div class="icons flex align gap-2">
                                <div class="icon tableIcon active">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 7H21" stroke="#868686" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M3 12H21" stroke="#868686" stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M3 17H21" stroke="#868686" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <div class="icon gridIcon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 10H7C9 10 10 9 10 7V5C10 3 9 2 7 2H5C3 2 2 3 2 5V7C2 9 3 10 5 10Z" stroke="#868686" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M17 10H19C21 10 22 9 22 7V5C22 3 21 2 19 2H17C15 2 14 3 14 5V7C14 9 15 10 17 10Z" stroke="#868686" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M17 22H19C21 22 22 21 22 19V17C22 15 21 14 19 14H17C15 14 14 15 14 17V19C14 21 15 22 17 22Z" stroke="#868686" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 22H7C9 22 10 21 10 19V17C10 15 9 14 7 14H5C3 14 2 15 2 17V19C2 21 3 22 5 22Z" stroke="#868686" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="tableS1 scroll trPointer">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Label</th>
                                        <th>Created Date</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Members</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $colors = array(1, 2, 3, 4);

                                    foreach ($colors as $value) {
                                        echo ' 
                                            <tr data-row-key="' . $value . '" class="ant-table-row ant-table-row-level-0">
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '">
                                                    <div class="tooltip">View Details</div>
                                                    01
                                                </td>
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '"><div class="tooltip">View Details</div>Revision 1: Fixing Navbar at Dashboard Page</td>
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '"><div class="tooltip">View Details</div>CRM System</td>
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '"><div class="tooltip">View Details</div>01/02/2023</td>
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '"><div class="tooltip">View Details</div>Due in 3 days</td>
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '"><div class="tooltip">View Details</div><div class="buttonS2 sucsses">To Do</div></td>
                                                <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#performanceId' . $value . '" aria-controls="performanceId' . $value . '">
                                                    <div class="tooltip">View Details</div>
                                                    <ul class="members flex align">
                                                        <li><img src="/hrm/src/photos/person.png" alt="person"></li>
                                                        <li><img src="/hrm/src/photos/person.png" alt="person"></li>
                                                        <li><img src="/hrm/src/photos/person.png" alt="person"></li>
                                                        <li><img src="/hrm/src/photos/person.png" alt="person"></li>
                                                        <li class="number">+5</li>
                                                    </ul>
                                                </td>
                                            </tr>


                                            <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="performanceId' . $value . '" aria-labelledby="id1Label">
                                                <div class=" drawerS1">
                                                    <div class="head_ flex align between">
                                                        <div class="flex align gap-25">
                                                            <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z" fill="black"/>
                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z" fill="black"/>
                                                                </svg>
                                                            </div>
                                                            <h3>Task Details</h3>
                                                        </div>
                                                        <div class="flex gap-15">
                                                            <div>
                                                                <img src="/hrm/src/icons/edit.svg" alt="" />
                                                            </div>
                                                            <div>
                                                                <img src="/hrm/src/icons/delete.svg" alt="" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="contentDrawer scroll">

                                                        <div class="sectionDDS1 section">

                                                            <div class="">
                                                                <div class="ant-collapse-content-box">
                                                                    <div class="cards">
                                                                        <div class="cardS1 flex">
                                                                            <div class="name">Name</div>
                                                                            <div class="des">Revision 1: Fixing Navbar at Dashboard Page</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Label</div>
                                                                            <div class="des">HRM System</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Created Date</div>
                                                                            <div class="des">01/02/2023</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Status</div>
                                                                            <div class="buttonS2 sucsses small">To Do</div>
                                                                        </div>
                                                                        <div class="cardS1 flex align">
                                                                            <div class="name">Due Date</div>
                                                                            <div class="des">Due In 3 Days</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>


                                                        <div class="sectionDDS1 section">
                                                            <div data-bs-toggle="collapse" data-bs-target="#allMembers" aria-expanded="true" aria-controls="allMembers">
                                                                <div class="ant-collapse">
                                                                    <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                        <div class="ant-collapse-expand-icon">
                                                                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                <g></g>
                                                                                <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                            </svg>
                                                                        </div>
                                                                        <span class="ant-collapse-header-text">All Members</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="collapse show" id="allMembers">
                                                                <div class="ant-collapse-content-box">
                                                                    <div class="taskMember flex align gap-3 mb-4">
                                                                        <div class="icon">
                                                                            <img src="/hrm/src/icons/userS1.svg" alt="" />
                                                                        </div>
                                                                        <h4>Ahmed Mohamed</h4>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="sectionDDS1 section">
                                                            <div data-bs-toggle="collapse" data-bs-target="#descriptionOfNote" aria-expanded="true" aria-controls="descriptionOfNote">
                                                                <div class="ant-collapse">
                                                                    <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                        <div class="ant-collapse-expand-icon">
                                                                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                <g></g>
                                                                                <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                            </svg>
                                                                        </div>
                                                                        <span class="ant-collapse-header-text">Description Of Note..</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="collapse show" id="descriptionOfNote">
                                                                <div class="ant-collapse-content-box">
                                                                    <div class="cards">
                                                                        <div class="cardS1">
                                                                            <p class="des" style="width: 100%; margin-inline-start: 30px">Lorem ipsum dolor sit amet consectetur. Ultrices nec id non dictum nunc vivamus sed.</p>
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

   <!-- show and  -->
    <script>
        const addNewCheckbox = (event, ) => {
            event.preventDefault()

            document.getElementById("filterSection").classList.toggle("show")
            document.getElementById("toggleBtn").classList.toggle("show")
        }
    </script>

</body>

</html>