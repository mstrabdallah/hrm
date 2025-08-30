<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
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

            <div class="evaluationFormPage">
                <div class="pageS1">

                    <a href='/hrm/pages/employees/evaluations.php'>
                        <div class='heading mb-4'>
                            <div class='flex align gap-15'>
                                <img src='/hrm/src/icons/arrowLeft.svg' alt=''/>
                                <h3>Evaluation Form</h3>
                            </div>
                        </div>
                    </a>

                    <div class="drawerS1">
                        <div class="sectionDDS1">
                            <div data-bs-toggle="collapse" data-bs-target="#employeeInformation" aria-expanded="true" aria-controls="employeeInformation">
                                <div class="ant-collapse flex align between mb-4">
                                    <div class="flex align gap-15 ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                        <div class="ant-collapse-expand-icon">
                                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                <g></g>
                                                <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                            </svg>
                                        </div>
                                        <span class="ant-collapse-header-text">
                                            <h3>Employee information</h3>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class='sectionS1 mb-4'>

                                <div class="collapse show" id="employeeInformation">

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="employeeCard flex align between">
                                                <h5>Employee Name</h5>
                                                <p>Ahmed mohamed</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="employeeCard flex align between">
                                                <h5>code</h5>
                                                <p>123456</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="employeeCard flex align between">
                                                <h5>Job Title</h5>
                                                <p>Ui/UX Designers</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="employeeCard flex align between">
                                                <h5>Branch</h5>
                                                <p>Cairo</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="employeeCard flex align between">
                                                <h5>Department</h5>
                                                <p>programming</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>




                    <div class="drawerS1">
                        <div class="sectionDDS1">
                            <div data-bs-toggle="collapse" data-bs-target="#sectionId" aria-expanded="true" aria-controls="sectionId">
                                <div class="ant-collapse flex align between mb-4">
                                    <div class="flex align gap-15 ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                        <div class="ant-collapse-expand-icon">
                                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                <g></g>
                                                <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                            </svg>
                                        </div>
                                        <span class="ant-collapse-header-text">
                                            <h3>Section 1</h3>
                                        </span>
                                    </div>
                                </div>
                            </div>

                        

                            <div class='sectionS2 mb-4'>

                                <div class="collapse show" id="sectionId">

                                    <div class="question">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <div class="employeeCard">
                                                    <h5 class="mb-4">where you can generate such text or many other texts in addition to increasing ?</h5>
                                                    <div class="inputS1">
                                                        <textarea readonly>This text was generated from the Arabic text generator, where you can generate such text or many other texts in addition to increasing the number of characters generated by the application.</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="employeeCard flex align gap-3">
                                                    <h5>Points</h5>
                                                    <p>3/5</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="question">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <div class="employeeCard">
                                                    <h5 class="mb-4">where you can generate such text or many other texts in addition to increasing ?</h5>
                                                    <div class="flex align gap-3">
                                                        <div class="inputCheckbox">
                                                            <input type="checkbox" name="choiceOne" id="choiceOne" checked disabled>
                                                            <label for="choiceOne" class="mb-0">Choice 1</label>
                                                        </div>
                                                        <div class="inputCheckbox">
                                                            <input type="checkbox" name="choiceTwo" id="choiceTwo" disabled>
                                                            <label for="choiceTwo" class="mb-0">Choice 2</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="employeeCard flex align gap-3">
                                                    <h5>Points</h5>
                                                    <p>3/5</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="question">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <div class="employeeCard">
                                                    <h5 class="mb-4">where you can generate such text or many other texts in addition to increasing ?</h5>
                                                    <div class="inputS1">
                                                        <textarea readonly>This text was generated from the Arabic text generator, where you can generate such text or many other texts in addition to increasing the number of characters generated by the application.</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="employeeCard flex align gap-3">
                                                    <h5>Points</h5>
                                                    <p>3/5</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="question">
                                        <div class="row">
                                            <div class="col-lg-8">
                                                <div class="employeeCard">
                                                    <h5 class="mb-4">where you can generate such text or many other texts in addition to increasing ?</h5>
                                                    <div class="flex align gap-3">
                                                        <div class="inputCheckbox">
                                                            <input type="checkbox" name="choiceOne" id="choiceOne" checked disabled>
                                                            <label for="choiceOne" class="mb-0">Choice 1</label>
                                                        </div>
                                                        <div class="inputCheckbox">
                                                            <input type="checkbox" name="choiceTwo" id="choiceTwo" disabled>
                                                            <label for="choiceTwo" class="mb-0">Choice 2</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="employeeCard flex align gap-3">
                                                    <h5>Points</h5>
                                                    <p>3/5</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>




                    <div class='sectionS1'>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="performanceFactor" class="form-label"> Total Points</label>
                                <div class="inputS1">
                                    <input type="number" value="30" id="jobTitle" readonly/>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label for="discountMonthly" class="form-label">Overall Rating</label>
                                <div class="rating">
                                    <ul class="flex align gap-1">
                                        <li><img src="/hrm/src/icons/star.svg" alt="" /></li>
                                        <li><img src="/hrm/src/icons/star.svg" alt="" /></li>
                                        <li><img src="/hrm/src/icons/star.svg" alt="" /></li>
                                        <li><img src="/hrm/src/icons/star.svg" alt="" /></li>
                                        <li><img src="/hrm/src/icons/emptyStar.svg" alt="" /></li>
                                        <li>(4:0)</li>
                                    </ul>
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


</body>

</html>