<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Structure List</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../styles/global.css" />
    <link rel="stylesheet" href="../styles/sections.css" />
    <link rel="stylesheet" href="../styles/all.css" />
    <!--  -->
</head>

<body>
    <div class="app">

        <?php include '../layout/nav.php'; ?>

        <div class="containerS1 ">
            <?php include '../layout/header.php'; ?>

            <div class="indexPage">
                <div class="pageS1">

                    <?php include '../components/analyticsSections/servicesOverview_section.php'; ?>

                    <div class="sectionS2">
                        <div class="head flex align between">
                            <h3 class="small">Structure List</h3>
                            <button class="buttonS1 primary" type='button' data-bs-toggle="modal" data-bs-target="#addNewEmployee">Add New</button>
                        </div>
                        <div class="content">
                            <div style="width:100%; height:700px;" id="tree"/>
                        </div>
                    </div>

                    <!-- Add New Payment Modal -->
                    <div class="modal fade customeModal" id="addNewEmployee" tabindex="-1" aria-labelledby="addNewEmployeeLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <form class="formS1">
                                        <div class="sectionS2">
                                            <div class="head withBorder flex align between">
                                                <h3 class='small'>Add New </h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="content">
                                                <div class="">
                                                    <label for="paymentType" class="form-label">Manager Name</label>
                                                    <div class="inputS1">
                                                        <select>
                                                            <option value="">All</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <label for="paymentType" class="form-label">Employee Name</label>
                                                    <div class="inputS1">
                                                        <select>
                                                            <option value="">All</option>
                                                        </select>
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
    <script src="../js/app.js"></script>
    <!--  -->

    <script src="https://balkan.app/js/OrgChart.js"></script>


    <script>
        let chart = new OrgChart(document.getElementById("tree"), {
            template: "olivia",
            mouseScrool: OrgChart.action.none,
            enableSearch: false,
            nodeBinding: {
                field_0: "name",
                field_1: "title",
                img_0: "img"
            },
        });

        chart.load([
            { id: "1", name: "Jack Hill", title: "Chairman and CEO", email: "amber@domain.com", img: "https://cdn.balkan.app/shared/1.jpg" },
            { id: "12", pid: "1", name: "Omar", title: "QA", img: "https://cdn.balkan.app/shared/5.jpg" },
            { id: "2", pid: "1", name: "Lexie Cole", title: "QA Lead", email: "ava@domain.com", img: "https://cdn.balkan.app/shared/2.jpg" },
            { id: "3", pid: "1", name: "Janae Barrett", title: "Technical Director", img: "https://cdn.balkan.app/shared/3.jpg" },
            { id: "4", pid: "1", name: "Aaliyah Webb", title: "Manager", email: "jay@domain.com", img: "https://cdn.balkan.app/shared/4.jpg" },
            { id: "5", pid: "2", name: "Elliot Ross", title: "QA", img: "https://cdn.balkan.app/shared/5.jpg" },
            { id: "6", pid: "2", name: "Anahi Gordon", title: "QA", img: "https://cdn.balkan.app/shared/6.jpg" },
            { id: "8", pid: "3", name: "Nash Ingram", title: ".NET Team Lead", email: "kohen@domain.com", img: "https://cdn.balkan.app/shared/8.jpg" },
            { id: "11", pid: "8", name: "Anne Ewing", title: "Programmer", img: "https://cdn.balkan.app/shared/11.jpg" },
        ]);
    </script> 

</body>

</html>