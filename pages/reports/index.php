<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Summary</title>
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
    <link rel="stylesheet" href="../../styles/reports.css" />
</head>

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>

        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="reportsPage">
                <div class="pageS1">

                    <div class="sectionS1 mb-4">
                        <div class="content">
                            <div class="flex align between mb-3">
                                <div class='purchasesContent flex align gap-5'>
                                    <h3>Attendance Summary</h3>
                                </div>
                                <div style="width: 145px">
                                    <div class="inputS1 noHeight">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input type="text" value="" placeholder="Jan 2023" name="datepicker" class="datePickerBasic" autocomplete="off" style="height: 35px">
                                    </div>
                                </div>

                            </div>
                            <div class="salesPurchasesWrapper">
                                <canvas id="attendanceSummary" style='width: 100%; height: 300px'></canvas>
                            </div>
                            <div class='pieChartLabel flex align gap-3 mt-3'>
                                <div class="analyticsCard">
                                    <div class="number">
                                        <div class="boxColor" style="background: #61A2AF"></div> Attendance
                                    </div>
                                </div>
                                <div class="analyticsCard">
                                    <div class="number">
                                        <div class="boxColor" style="background: #98B37C"></div> Permission
                                    </div>
                                </div>
                                <div class="analyticsCard">
                                    <div class="number">
                                        <div class="boxColor" style="background: #C78394"></div> Vacation
                                    </div>
                                </div>
                                <div class="analyticsCard">
                                    <div class="number">
                                        <div class="boxColor" style="background: #FFA800"></div> Employee Late
                                    </div>
                                </div>
                                <div class="analyticsCard">
                                    <div class="number">
                                        <div class="boxColor" style="background: #E75894"></div> Overtime
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class='sectionS2'>
                        <div class="head withBorder flex align between">
                            <h3 class='small'>Attendance History</h3>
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
                                    <div class="inputS1 svg-start  selectMonth">
                                        <img src="/hrm/src/icons/labtob.svg" class="iconImg" />
                                        <select>
                                            <option value="">All</option>
                                        </select>
                                    </div>
                                </div>

                                <div style="width: 120px">
                                    <div class="inputS1 noHeight">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input type="text" value="" placeholder="Jan 2023" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tableS1 scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            Name
                                        </th>
                                        <th>01</th>
                                        <th>02</th>
                                        <th>03</th>
                                        <th>04</th>
                                        <th>05</th>
                                        <th>06</th>
                                        <th>07</th>
                                        <th>08</th>
                                        <th>09</th>
                                        <th>10</th>
                                        <th>11</th>
                                        <th>12</th>
                                        <th>13</th>
                                        <th>14</th>
                                        <th>15</th>
                                        <th>16</th>
                                        <th>17</th>
                                        <th>18</th>
                                        <th>19</th>
                                        <th>20</th>
                                        <th>21</th>
                                        <th>22</th>
                                        <th>23</th>
                                        <th>24</th>
                                        <th>25</th>
                                        <th>26</th>
                                        <th>27</th>
                                        <th>28</th>
                                        <th>29</th>
                                        <th>30</th>
                                        <th>31</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr data-row-key="' . $value . '" class="ant-table-row ant-table-row-level-0">
                                        <td>Mariam osama</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>
                                        <td>O</td>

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


    <script>
        const cta = document.getElementById("attendanceSummary");

        new Chart(cta, {
            type: "bar",
            data: {
                labels: [
                    "01 ",
                    "02 ",
                    "03 ",
                    "04 ",
                    "05 ",
                    "06 ",
                    "07 ",
                    "08 ",
                    "09 ",
                    "10 ",
                    "11 ",
                    "12 ",
                    "13 ",
                    "14 ",
                    "15 ",
                    "16 ",
                    "17 ",
                    "18 ",
                    "19 ",
                    "20 ",
                    "21 ",
                    "22 ",
                    "23 ",
                    "24 ",
                    "25 ",
                    "26 ",
                    "27 ",
                    "28 ",
                    "29 ",
                    "30 ",
                    "31 ",
                ],
                datasets: [{
                        label: "Attendance",
                        data: [12, 1, 3, 5, 2, 3],
                        backgroundColor: "#61A2AF",
                    },
                    {
                        label: "Permission",
                        data: [10, 11, 2, 6, 1, 4],
                        backgroundColor: "#98B37C",
                    },
                    {
                        label: "Vacation",
                        data: [10, 1, 10, 11, 1, 4],
                        backgroundColor: "#C78394",
                    },
                    {
                        label: "Employee Late",
                        data: [10, 1, 10, 11, 1, 4],
                        backgroundColor: "#FFA800",
                    },
                    {
                        label: "Overtime",
                        data: [10, 1, 10, 11, 1, 4],
                        backgroundColor: "#E75894",
                    },
                ],
            },
            options: {
                barPercentage: 1,
                plugins: {
                    legend: {
                        display: false,
                        align: "end",
                        labels: {
                            usePointStyle: true,
                            pointStyle: "circle",
                            boxWidth: 8,
                            boxHeight: 8,
                        },
                    },
                },
                scales: {
                    xAxes: [{
                        categoryPercentage: 0.0,
                        barPercentage: 0.0,
                    }, ],
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });
    </script>


    <script>

    </script>



</body>

</html>