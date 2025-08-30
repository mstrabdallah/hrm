<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Evaluation</title>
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
    <link rel="stylesheet" href="../../styles/employess.css" />

    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    <script type="module" src="/hrm/js/mapPlaces.js"></script>


    <!--  -->

</head>

<body class='layout'>
    <div class="app">


        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>


        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="employeesDetails">
                <div class="pageS1">


                    <div class="tabsS1">
                        <ul class="detailsTabsHead scrollS2 nav nav-pills mb-3" id="pills-tab" role="tablist" style="padding: 0px 10px;">
                            <li class="nav-item" role="presentation">
                                <div class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">Personal & Organization</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="financial-tab" data-bs-toggle="pill" data-bs-target="#financial" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Financial</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="assets-tab" data-bs-toggle="pill" data-bs-target="#assets" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Assets</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="attendance-tab" data-bs-toggle="pill" data-bs-target="#attendance" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Attendance</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="breaks-tab" data-bs-toggle="pill" data-bs-target="#breaks" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Breaks</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="printContract-tab" data-bs-toggle="pill" data-bs-target="#printContract" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Print Contract</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="vacationCredit-tab" data-bs-toggle="pill" data-bs-target="#vacationCredit" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Vacations Credit</div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="documents-tab" data-bs-toggle="pill" data-bs-target="#documents" type="button" role="tab" aria-controls="pills-Notes" aria-selected="false">Documents</div>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content" id="pills-tabContent">
                        <!-- Personal & Organization Tab -->
                        <?php include './employees-details-tabs/personal.php'; ?>

                        <!-- Financial Tab -->
                        <?php include './employees-details-tabs/financial.php'; ?>

                        <!-- Assets Tab -->
                        <?php include './employees-details-tabs/assets.php'; ?>

                        <!-- Attendance Tab -->
                        <?php include './employees-details-tabs/attendance.php'; ?>

                        <!-- Breaks Tab -->
                        <?php include './employees-details-tabs/breaks.php'; ?>

                        <!-- Print Contract Tab -->
                        <?php include './employees-details-tabs/print-contract.php'; ?>

                        <!-- Vacation Credit Tab -->
                        <?php include './employees-details-tabs/vacation-credit.php'; ?>


                        <!-- Documents Tab -->
                        <?php include './employees-details-tabs/documents.php'; ?>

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

    <!-- google -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBI_RMou3a6VxOpnnIp-oXR5XX9vowQYLg&callback=initAutocomplete&libraries=places&v=weekly" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <!-- editor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.1/classic/ckeditor.js"></script>

    <script>
        ClassicEditor.create(document.querySelector("#editor")).catch((error) => {})
        ClassicEditor.create(document.querySelector("#printEditor")).catch((error) => {})
    </script>


    <script>
        const cta = document.getElementById("attendanceSummary");

        let xValues = ["Delays", "Over Time", "Absence", "Leaves"];
        let yValues = [55, 49, 44, 24, 15];
        let barColors = ["#98B37C", "#C78394", "#61A2AF", "#FFA800"];

        new Chart("myChart", {
            type: "bar",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                }]
            },
            options: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "World Wine Production 2018"
                }
            }
        });

        new Chart(cta, {
            type: "bar",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                }]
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