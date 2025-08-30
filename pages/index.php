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
    <link rel="stylesheet" href="../styles/global.css" />
    <link rel="stylesheet" href="../styles/sections.css" />
    <link rel="stylesheet" href="../styles/all.css" />
    <!--  -->
    <link rel="stylesheet" href="../styles/index.css" />

</head>

<body class='layout'>

    <div class="app">
        <?php include '../layout/nav.php'; ?>

        <div class="containerS1">
            <?php include '../layout/header.php'; ?>

            <div class="indexPage">
                <div class="pageS1">
                    <div class="row">
                        <div class="col-lg-7">
                            <div class='sectionOne'>
                                <div class="cardHead">
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="sectionS1 cardS1 flex align gap-3">
                                                <div class='mainIcon'>
                                                    <img src='/hrm/src/icons/group.svg' alt='' />
                                                </div>
                                                <div class="sectionNumber">
                                                    <div class="name">Total Employees</div>
                                                    <div class="number">100</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="sectionS1 cardS1 flex align gap-3">
                                                <div class='mainIcon'>
                                                    <img src='/hrm/src/icons/calendar.svg' alt='' />
                                                </div>
                                                <div class="sectionNumber">
                                                    <div class="name">Total Attendance</div>
                                                    <div class="number">100</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="sectionS1 cardS1 flex align gap-3">
                                                <div class='mainIcon'>
                                                    <img src='/hrm/src/icons/calendarSecond.svg' alt='' />
                                                </div>
                                                <div class="sectionNumber">
                                                    <div class="name">Total Vacations</div>
                                                    <div class="number">100</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="salesPurchases">
                                    <div class="sectionS1">

                                        <div class="content">
                                            <div class="salesPurchasesHeader flex between align">
                                                <div class="head">
                                                    <h3 class='small'>Attendance Summary</h3>
                                                </div>
                                                <div>
                                                    <div class="inputS1 svg-start selectMonth" style="width: 130px;">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M4.14499 2.6075V1.0625" stroke="#1F1F1F" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M11.855 2.6075V1.0625" stroke="#1F1F1F" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M12.5375 1.83499H3.4625C2.135 1.83499 1.0625 2.90749 1.0625 4.23499V12.545C1.0625 13.8725 2.135 14.945 3.4625 14.945H12.545C13.8725 14.945 14.945 13.8725 14.945 12.545V4.23499C14.9375 2.90749 13.865 1.83499 12.5375 1.83499Z" stroke="#1F1F1F" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M1.0625 4.92499H14.9375" stroke="#1F1F1F" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M12.5 8C12.9142 8 13.25 7.66421 13.25 7.25C13.25 6.83579 12.9142 6.5 12.5 6.5C12.0858 6.5 11.75 6.83579 11.75 7.25C11.75 7.66421 12.0858 8 12.5 8Z" fill="#1F1F1F" />
                                                            <path d="M9.5 8C9.91421 8 10.25 7.66421 10.25 7.25C10.25 6.83579 9.91421 6.5 9.5 6.5C9.08579 6.5 8.75 6.83579 8.75 7.25C8.75 7.66421 9.08579 8 9.5 8Z" fill="#1F1F1F" />
                                                            <path d="M6.5 8C6.91421 8 7.25 7.66421 7.25 7.25C7.25 6.83579 6.91421 6.5 6.5 6.5C6.08579 6.5 5.75 6.83579 5.75 7.25C5.75 7.66421 6.08579 8 6.5 8Z" fill="#1F1F1F" />
                                                            <path d="M3.5 8C3.91421 8 4.25 7.66421 4.25 7.25C4.25 6.83579 3.91421 6.5 3.5 6.5C3.08579 6.5 2.75 6.83579 2.75 7.25C2.75 7.66421 3.08579 8 3.5 8Z" fill="#1F1F1F" />
                                                            <path d="M12.5 10.6172C12.9142 10.6172 13.25 10.2814 13.25 9.86719C13.25 9.45297 12.9142 9.11719 12.5 9.11719C12.0858 9.11719 11.75 9.45297 11.75 9.86719C11.75 10.2814 12.0858 10.6172 12.5 10.6172Z" fill="#1F1F1F" />
                                                            <path d="M9.5 10.6172C9.91421 10.6172 10.25 10.2814 10.25 9.86719C10.25 9.45297 9.91421 9.11719 9.5 9.11719C9.08579 9.11719 8.75 9.45297 8.75 9.86719C8.75 10.2814 9.08579 10.6172 9.5 10.6172Z" fill="#1F1F1F" />
                                                            <path d="M6.5 10.6172C6.91421 10.6172 7.25 10.2814 7.25 9.86719C7.25 9.45297 6.91421 9.11719 6.5 9.11719C6.08579 9.11719 5.75 9.45297 5.75 9.86719C5.75 10.2814 6.08579 10.6172 6.5 10.6172Z" fill="#1F1F1F" />
                                                            <path d="M3.5 10.6172C3.91421 10.6172 4.25 10.2814 4.25 9.86719C4.25 9.45297 3.91421 9.11719 3.5 9.11719C3.08579 9.11719 2.75 9.45297 2.75 9.86719C2.75 10.2814 3.08579 10.6172 3.5 10.6172Z" fill="#1F1F1F" />
                                                            <path d="M9.5 13.2275C9.91421 13.2275 10.25 12.8917 10.25 12.4775C10.25 12.0633 9.91421 11.7275 9.5 11.7275C9.08579 11.7275 8.75 12.0633 8.75 12.4775C8.75 12.8917 9.08579 13.2275 9.5 13.2275Z" fill="#1F1F1F" />
                                                            <path d="M6.5 13.2275C6.91421 13.2275 7.25 12.8917 7.25 12.4775C7.25 12.0633 6.91421 11.7275 6.5 11.7275C6.08579 11.7275 5.75 12.0633 5.75 12.4775C5.75 12.8917 6.08579 13.2275 6.5 13.2275Z" fill="#1F1F1F" />
                                                            <path d="M3.5 13.2275C3.91421 13.2275 4.25 12.8917 4.25 12.4775C4.25 12.0633 3.91421 11.7275 3.5 11.7275C3.08579 11.7275 2.75 12.0633 2.75 12.4775C2.75 12.8917 3.08579 13.2275 3.5 13.2275Z" fill="#1F1F1F" />
                                                        </svg>
                                                        <select>
                                                            <option value=" Monthly">Monthly</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="salesPurchasesWrapper">
                                                <div class="pieChartLabel">
                                                    <div class="row">
                                                        <div class="col-12 col-lg-4">
                                                            <div class="analyticsCard">
                                                                <div class="number">
                                                                    <div class="boxColor" style="background: #C78394"></div> Attendance
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-lg-4">
                                                            <div class="analyticsCard">
                                                                <div class="number">
                                                                    <div class="boxColor" style="background: #98B37C"></div> Permission
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-lg-4">
                                                            <div class="analyticsCard">
                                                                <div class="number">
                                                                    <div class="boxColor" style="background: #C78394"></div> Vacation
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <canvas id="salesPurchases"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class='sectionS2 mt-4'>
                                    <div class="head">
                                        <h3 class='small'>Today’s Request</h3>
                                    </div>
                                    <div class="tableS1 scroll">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>N..</th>
                                                    <th>Name</th>
                                                    <th>Job Title</th>
                                                    <th>Details</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>01</td>
                                                    <td>Robert Fox</td>
                                                    <td>UX Designer</td>
                                                    <td>Holiday</td>
                                                    <td>
                                                        <div class='actions flex gap-3'>
                                                            <button class='buttonS2 primary'>Accept</button>
                                                            <button class='buttonS2 rejected'>Reject</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>01</td>
                                                    <td>Robert Fox</td>
                                                    <td>UX Designer</td>
                                                    <td>Holiday</td>
                                                    <td>
                                                        <div class='actions flex gap-3'>
                                                            <button class='buttonS2 primary'>Accept</button>
                                                            <button class='buttonS2 rejected'>Reject</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class='sectionTwo'>
                                <div class='sectionS1 cardS1 todayAttendance'>
                                    <div class="head">
                                        <h3 class='small'>Today’s Request</h3>
                                    </div>
                                    <div class='circleChart'>
                                        <canvas id="circleChart"></canvas>
                                    </div>
                                    <div class="pieChartLabel">

                                        <div class="row">

                                            <div class="col-12 col-lg-4">

                                                <div class="analyticsCard">
                                                    <div class="number">
                                                        <div class="boxColor" style="background: #C78394"></div> Attendance
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-4">
                                                <div class="analyticsCard">
                                                    <div class="number">
                                                        <div class="boxColor" style="background: #98B37C"></div> Permission
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-4">
                                                <div class="analyticsCard">
                                                    <div class="number">
                                                        <div class="boxColor" style="background: #C78394"></div> Vacation
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class='sectionS2 mt-4'>
                                    <div class="head">
                                        <h3 class='small'>Today’s Meetings</h3>
                                    </div>
                                    <div class="tableS1 scroll">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Date</th>
                                                    <th>Duration</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Mariam osama</td>
                                                    <td>12/12/2022</td>
                                                    <td>2 hours</td>
                                                    <td>
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#066163" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M10.74 15.53L14.26 12L10.74 8.47" stroke="#066163" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Mariam osama</td>
                                                    <td>12/12/2022</td>
                                                    <td>2 hours</td>
                                                    <td>
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#066163" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M10.74 15.53L14.26 12L10.74 8.47" stroke="#066163" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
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
    <script src="../js/app.js"></script>
    <!--  -->

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const cta = document.getElementById("salesPurchases");

        new Chart(cta, {
            type: "line",
            data: {
                labels: [
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Agt",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                ],
                datasets: [{
                        label: "Attendance",
                        data: [12, 1, 3, 5, 20, 3],
                        backgroundColor: "#6CCBCC",
                    },
                    {
                        label: "Permission",
                        data: [10, 11, 2, 63, 63, 4, 10, 11, 2, 63, 63, 4],
                        backgroundColor: "#8592A2",
                    },
                    {
                        label: "Vacation",
                        data: [10, 41, 2, 60, 50, 4],
                        backgroundColor: "#F05F52",
                    },
                ],
            },
            options: {
                barPercentage: 1,
                plugins: {
                    legend: {
                        display: false,
                        align: "start",
                        labels: {
                            usePointStyle: false,
                            pointStyle: "square",
                            boxWidth: 10,
                            boxHeight: 10,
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
        const counter = {
            id: "counter",
            beforeDraw(chart, args, options) {
                const {
                    ctx,
                    chartArea: {
                        top,
                        right,
                        bottom,
                        left,
                        width,
                        height
                    },
                } = chart;
                ctx.save();
            },
            legend: {
                fontWeight: "bold",
            }
        };
        const des = {
            id: "des",
            beforeDraw(chart, args, options) {
                const {
                    ctx,
                    chartArea: {
                        top,
                        right,
                        bottom,
                        left,
                        width,
                        height
                    },
                } = chart;
                ctx.save();
            },
        };

        const ctx = document.getElementById("circleChart");

        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: ["Attendance", "Permission", "Vacation"],
                datasets: [{
                    data: [90, 50, 30],
                    backgroundColor: ["#C78394", "#98B37C", "#C78394"],
                    hoverOffset: 4,
                    borderWidth: 0,
                }, ],
            },

            options: {
                cutout: "65%",
                plugins: {

                    legend: {
                        display: false,
                        position: 'bottom',
                        align: 'start',
                        boxWidth: 10,
                        boxHeight: 10,
                        padding: 10
                    },
                },
            },

            plugins: [counter, des],
        });
    </script>



</body>

</html>