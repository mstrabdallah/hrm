<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <link rel="stylesheet" href="../../styles/all.css" />
    <!--  -->
    <link rel="stylesheet" href="../../styles/settings.css" />
</head>

<body class='layout'>
    <div class="app">
        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>

        <div class="containerS1">
            <?php include '../../layout/header.php'; ?>
            <div class="performancePage">
                <div class="pageS1">

                    <div class="tabsS2">
                        <ul class="nav nav-pills mb-3 scrollS2" id="pills-tab" role="tablist"
                            style="padding: 0px 10px;">
                            <li class="nav-item" role="presentation">
                                <div class="nav-link active" id="pills-performanceFactors-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-performanceFactors" type="button" role="tab"
                                    aria-controls="pills-performanceFactors" aria-selected="true">Performance Factors
                                </div>
                            </li>
                            <li class="nav-item" role="presentation">
                                <div class="nav-link" id="pills-performancePeriod-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-performancePeriod" type="button" role="tab"
                                    aria-controls="pills-performancePeriod" aria-selected="false">Performance Period
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content" id="pills-tabContent">

                        <div class="tab-pane fade show active" id="pills-performanceFactors" role="tabpanel"
                            aria-labelledby="pills-performanceFactors-tab">
                            <div class='sectionS2'>
                                <div class="head withBorder flex align between">
                                    <h3 class='small'>Performance Factors</h3>
                                    <div class="flex align gap-3">
                                        <button class='buttonS1 primary' type="button" data-bs-toggle="modal"
                                            data-bs-target="#addNew">
                                            <svg width="17" height="14" viewBox="0 0 17 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z"
                                                    fill="white" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z"
                                                    fill="white" />
                                            </svg>
                                            Add New
                                        </button>
                                    </div>
                                </div>
                                <div class="search">
                                    <div class="inputS1">
                                        <input type="text" placeholder="Search....">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z"
                                                fill="#D9D9D9"></path>
                                            <path
                                                d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z"
                                                fill="#D9D9D9"></path>
                                            <path
                                                d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z"
                                                fill="#D9D9D9"></path>
                                            <path
                                                d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z"
                                                fill="#D9D9D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="tableS1 scroll">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>performance Name</th>
                                                <th>performance Type</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Commitment to work procedures and methods</td>
                                                <td>Evaluation after the probationary period</td>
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

                        <div class="tab-pane fade show" id="pills-performancePeriod" role="tabpanel"
                            aria-labelledby="pills-performancePeriod-tab">
                            <div class='sectionS2'>
                                <div class="head withBorder flex align between">
                                    <h3 class='small'>Performance Period</h3>
                                    <div class="flex align gap-3">
                                        <button class='buttonS1 primary' type="button" data-bs-toggle="modal"
                                            data-bs-target="#addNewPeriod">
                                            <svg width="17" height="14" viewBox="0 0 17 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z"
                                                    fill="white" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z"
                                                    fill="white" />
                                            </svg>
                                            Add New
                                        </button>
                                    </div>
                                </div>
                                <div class="search">
                                    <div class="inputS1">
                                        <input type="text" placeholder="Search....">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z"
                                                fill="#D9D9D9"></path>
                                            <path
                                                d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z"
                                                fill="#D9D9D9"></path>
                                            <path
                                                d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z"
                                                fill="#D9D9D9"></path>
                                            <path
                                                d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z"
                                                fill="#D9D9D9"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="tableS1 scroll">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>performance Period</th>
                                                <th>Months N...</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Commitment to work procedures and methods</td>
                                                <td>Evaluation after the probationary period</td>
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

                    <!-- Add New Modal -->
                    <div class="modal fade customeModal" id="addNew" tabindex="-1" aria-labelledby="addNewLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <form class="formS1">
                                        <div class="sectionS2">
                                            <div class="head withBorder flex align between">
                                                <h3 class='small'>Add New Performance</h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="content">
                                                <div class="">
                                                    <label for="performanceName" class="form-label">Performance
                                                        Factor</label>
                                                    <div class="inputS1">
                                                        <input type="text" id="performanceName"
                                                            placeholder='Enter performance Factor'>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <label for="yearlyLimit" class="form-label">performance
                                                        Period</label>
                                                    <div class="inputS1">
                                                        <select required>
                                                            <option disabled selected hidden>Select performance
                                                                Period
                                                            </option>
                                                            <option>Select performance
                                                                Period 2
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="footer flex align end gap-15 pt-4 mb-4">
                                                    <button class="buttonS1 rejected" type="button"
                                                        data-bs-dismiss="modal" aria-label="Close">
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

                    <!-- Add New Period Modal -->
                    <div class="modal fade customeModal" id="addNewPeriod" tabindex="-1" aria-labelledby="addNewLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <form class="formS1">
                                        <div class="sectionS2">
                                            <div class="head withBorder flex align between">
                                                <h3 class='small'>Add New Performance Period</h3>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="content">
                                                <div class="">
                                                    <label for="performanceName" class="form-label">Performance
                                                        Period</label>
                                                    <div class="inputS1">
                                                        <input type="text" id="performanceName"
                                                            placeholder='Enter performance Factor'>
                                                    </div>
                                                </div>
                                                <div class="footer flex align end gap-15 pt-5 mb-4">
                                                    <button class="buttonS1 rejected" type="button"
                                                        data-bs-dismiss="modal" aria-label="Close">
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"
        integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="../../js/app.js"></script>
    <!--  -->

</body>

</html>