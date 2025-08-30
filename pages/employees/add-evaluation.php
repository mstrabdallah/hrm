<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Evaluation</title>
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

            <div class="addEvaluationPage">
                <div class="pageS1">

                    <a href='/hrm/pages/employees/evaluations.php'>
                        <div class='heading mb-4'>
                            <div class='flex align gap-15'>
                                <img src='/hrm/src/icons/arrowLeft.svg' alt='' />
                                <h3> Evaluation Form</h3>
                            </div>
                        </div>
                    </a>

                    <form class="formS1 inputsS1" action="" method="get">

                        <div class='sectionS2'>
                            <div class="head withBorder">
                                <h3 class='small'>Evaluation Form</h3>
                            </div>
                            <div class='content'>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="employeeName" class="form-label">Evaluation Name</label>
                                        <div class="inputS1">
                                            <input type="text" id="employeeName" placeholder='Enter Evaluation Name'>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="employees" class="form-label">Employees</label>
                                        <div class="inputS1">
                                            <select>
                                                <option value="1">All</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="datepicker" class="form-label">Start Date</label>
                                        <div class="inputS1">
                                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                            <input type="text" value="" placeholder="Enter Date" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="datepicker" class="form-label">End Date</label>
                                        <div class="inputS1">
                                            <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                            <input type="text" value="" placeholder="Enter Date" name="datepicker" class="datePickerBasic" autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="formDescription" class="form-label">Form Description</label>
                                        <div class="inputS1">
                                            <input type="text" id="formDescription" placeholder='Enter Form Description' />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="status" class="form-label">Status</label>
                                        <div class="inputS1">
                                            <select>
                                                <option value="1">Active</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="sections" class='content'>
                            <div class='sectionS2'>
                                <div class=" drawerS1">
                                    <div class="head flex align between">
                                        <div data-bs-toggle="collapse" data-bs-target="#employeeInformation" aria-expanded="true" aria-controls="employeeInformation">
                                            <div class="ant-collapse flex align between">
                                                <div class="flex align gap-15 ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                    <div class="ant-collapse-expand-icon">
                                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M10 19.25C15.1086 19.25 19.25 15.1086 19.25 10C19.25 4.89137 15.1086 0.75 10 0.75C4.89137 0.75 0.75 4.89137 0.75 10C0.75 15.1086 4.89137 19.25 10 19.25Z" stroke="#001B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                            <path d="M7.58997 11L9.99997 9L12.41 11" stroke="#001B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>

                                                    </div>
                                                    <span class="ant-collapse-header-text">
                                                        <h3>Section 1</h3>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex gap-15">
                                            <button class='buttonS1 primary'  type="button" onclick="addNewQuestion(event, 'employeeInformation')">
                                                <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                                </svg>
                                                New Question
                                            </button>
                                            <button class='buttonS2 withBorder' type="button" onclick="addNewSection(event)">
                                                <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.5 6.71797C0.5 6.41704 0.779822 6.17309 1.125 6.17309H14.875C15.2202 6.17309 15.5 6.41704 15.5 6.71797C15.5 7.01889 15.2202 7.26284 14.875 7.26284H1.125C0.779822 7.26284 0.5 7.01889 0.5 6.71797Z" fill="#001B19" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 0.179504C8.34518 0.179504 8.625 0.423452 8.625 0.724376V12.7116C8.625 13.0125 8.34518 13.2564 8 13.2564C7.65482 13.2564 7.375 13.0125 7.375 12.7116V0.724376C7.375 0.423452 7.65482 0.179504 8 0.179504Z" fill="#001B19" />
                                                </svg>
                                                New Section
                                            </button>
                                        </div>
                                    </div>

                                    <div class=" sectionDDS1"  id="sectionFirst1">
                                        <div class="collapse show" id="employeeInformation">

                                            <div class='question' id="question0">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="employeeName" class="form-label">Question 1</label>
                                                        <div class="inputS1">
                                                            <textarea type="text" id="employeeName" placeholder='Enter Question'></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div>
                                                            <label for="employeeName" class="form-label">Type</label>
                                                            <div class="inputS1">
                                                                <select placeholder="Short Answer" onchange="onChangeSelectAnswer(event, 'question0')">
                                                                    <option value="short">Short Answer</option>
                                                                    <option value="multiple">Multiple</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="flex align gap-12  mb-3">
                                                            <div style='color: #313030; margin-inline-end: 10px'>Status</div>
                                                            <div class="inputCheckbox">
                                                                <input type="checkbox" name="required" id="required">
                                                                <label for="required" class="mb-0">Required</label>
                                                            </div>
                                                            <div class="inputCheckbox">
                                                                <input type="checkbox" name="notRequired" id="notRequired">
                                                                <label for="notRequired" class="mb-0">Not Required</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label for="employeeName" class="form-label">Answer</label>
                                                        <div class="inputS1">
                                                            <textarea type="text" id="employeeName"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div>
                                                            <label for="employeeName" class="form-label">Points</label>
                                                            <div class="inputS1">
                                                                <input type="number" name="notRequired" id="notRequired">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class='question multiple' id="question1">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <label for="employeeName" class="form-label">Question 2</label>
                                                        <div class="inputS1">
                                                            <textarea type="text" id="employeeName" placeholder='Enter Question'></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div>
                                                            <label for="employeeName" class="form-label">Type</label>
                                                            <div class="inputS1">
                                                                <select placeholder="Short Answer" onchange="onChangeSelectAnswer(event, 'question1')">
                                                                    <option value="multiple">Multiple</option>
                                                                    <option value="short">Short Answer</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="flex align gap-12 mb-3">
                                                            <div style='color: #313030; margin-inline-end: 10px'>Status</div>
                                                            <div class="inputCheckbox">
                                                                <input type="checkbox" name="required2" id="required2">
                                                                <label for="required2" class="mb-0">Required</label>
                                                            </div>
                                                            <div class="inputCheckbox">
                                                                <input type="checkbox" name="notRequired2" id="notRequired2">
                                                                <label for="notRequired2" class="mb-0">Not Required</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row" id="checkboxsOne">
                                                    <div class="col-lg-6">
                                                        <div style='color: #313030' class='mb-2'>Answer</div>
                                                        <div class="points flex align between">
                                                            <div class="inputCheckbox">
                                                                <input type="checkbox" name="choice1" id="choice1">
                                                                <div class="inputS1">
                                                                    <input type="text" value='choice 0' id="formDescription" placeholder='Enter Form Description'>
                                                                </div>
                                                            </div>
                                                            <div class="inputS1">
                                                                <input type="number" placeholder="points" name="choice1" id="choice1" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="inputCheckbox addNewOption">
                                                    <input type="checkbox" name="choice3" id="choice3">
                                                    <button class="buttonS2 noBG " type="button"  onclick="addNewCheckbox(event, 'checkboxsOne')">
                                                        <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 8.71791C2.5 8.41698 2.77982 8.17303 3.125 8.17303H16.875C17.2202 8.17303 17.5 8.41698 17.5 8.71791C17.5 9.01883 17.2202 9.26278 16.875 9.26278H3.125C2.77982 9.26278 2.5 9.01883 2.5 8.71791Z" fill="#066163" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10 2.17944C10.3452 2.17944 10.625 2.42339 10.625 2.72432V14.7115C10.625 15.0124 10.3452 15.2564 10 15.2564C9.65482 15.2564 9.375 15.0124 9.375 14.7115V2.72432C9.375 2.42339 9.65482 2.17944 10 2.17944Z" fill="#066163" />
                                                        </svg>
                                                        Add New option
                                                    </button>
                                                </div>
                                                
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="flex align end gap-15">
                            <button class='buttonS1 rejected'>
                                Cancel
                            </button>
                            <button class='buttonS1 primary' type="submits">
                                Save
                            </button>
                        </div>

                    </form>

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


    <!-- add new section -->
    <script>
        let sectionId = 2;
        let questionId = 3;
        let sections = document.getElementById('sections')

        const addNewSection = (event) => {
            event.preventDefault()

            let newSection = document.createElement("div")

            newSection.innerHTML += `
                <div class='sectionS2' >
                        <div class=" drawerS1">
                            <div class="head flex align between">
                                <div data-bs-toggle="collapse" data-bs-target="#section${sectionId}" aria-expanded="true" aria-controls="section${sectionId}">
                                    <div class="ant-collapse flex align between">
                                        <div class="flex align gap-15 ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                            <div class="ant-collapse-expand-icon">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10 19.25C15.1086 19.25 19.25 15.1086 19.25 10C19.25 4.89137 15.1086 0.75 10 0.75C4.89137 0.75 0.75 4.89137 0.75 10C0.75 15.1086 4.89137 19.25 10 19.25Z" stroke="#001B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M7.58997 11L9.99997 9L12.41 11" stroke="#001B19" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>

                                            </div>
                                            <span class="ant-collapse-header-text">
                                                <h3>Section ${sectionId}</h3>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-15">
                                    <button class='buttonS1 primary' type="button"  onclick="addNewQuestion(event, 'section${sectionId}')">
                                        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.580872 7C0.580872 6.68934 0.869747 6.4375 1.22609 6.4375H15.4209C15.7773 6.4375 16.0662 6.68934 16.0662 7C16.0662 7.31066 15.7773 7.5625 15.4209 7.5625H1.22609C0.869747 7.5625 0.580872 7.31066 0.580872 7Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.32352 0.25C8.67986 0.25 8.96874 0.50184 8.96874 0.8125V13.1875C8.96874 13.4982 8.67986 13.75 8.32352 13.75C7.96717 13.75 7.6783 13.4982 7.6783 13.1875V0.8125C7.6783 0.50184 7.96717 0.25 8.32352 0.25Z" fill="white" />
                                        </svg>
                                        New Question
                                    </button>
                                    <button class='buttonS2 withBorder' onclick="addNewSection(event, id)">
                                        <svg width="16" height="14" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.5 6.71797C0.5 6.41704 0.779822 6.17309 1.125 6.17309H14.875C15.2202 6.17309 15.5 6.41704 15.5 6.71797C15.5 7.01889 15.2202 7.26284 14.875 7.26284H1.125C0.779822 7.26284 0.5 7.01889 0.5 6.71797Z" fill="#001B19" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8 0.179504C8.34518 0.179504 8.625 0.423452 8.625 0.724376V12.7116C8.625 13.0125 8.34518 13.2564 8 13.2564C7.65482 13.2564 7.375 13.0125 7.375 12.7116V0.724376C7.375 0.423452 7.65482 0.179504 8 0.179504Z" fill="#001B19" />
                                        </svg>
                                        New Section
                                    </button>
                                </div>
                            </div>

                            <div class=" sectionDDS1">
                                <div class="collapse show" id="section${sectionId}">

                                    <div class='question' id="question${questionId}">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label for="employeeName" class="form-label">Question 1</label>
                                                <div class="inputS1">
                                                    <textarea type="text" id="employeeName" placeholder='Enter Question'></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div>
                                                    <label for="employeeName" class="form-label">Type</label>
                                                    <div class="inputS1">
                                                        <select placeholder="Short Answer">
                                                            <option value="short">Short Answer</option>
                                                            <option value="multiple">Multiple</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="flex align gap-12  mb-3">
                                                    <div style='color: #313030; margin-inline-end: 10px'>Status</div>
                                                    <div class="inputCheckbox">
                                                        <input type="checkbox" name="required" id="required">
                                                        <label for="required" class="mb-0">Required</label>
                                                    </div>
                                                    <div class="inputCheckbox">
                                                        <input type="checkbox" name="notRequired" id="notRequired">
                                                        <label for="notRequired" class="mb-0">Not Required</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="employeeName" class="form-label">Answer</label>
                                                <div class="inputS1">
                                                    <textarea type="text" id="employeeName"></textarea>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div>
                                                    <label for="employeeName" class="form-label">Points</label>
                                                    <div class="inputS1">
                                                        <input type="number" name="notRequired" id="notRequired">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
            `

            document.getElementById("sections").appendChild(newSection)
            sectionId++
        }

        const addNewQuestion = (event, id) => {
            event.preventDefault()
            const question = document.getElementById(id);

            let newQuestion = document.createElement("div")

            console.log(id)

            newQuestion.innerHTML += `
                <div class='question m-0' id="question${questionId++}">
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="employeeName" class="form-label">Question 1</label>
                            <div class="inputS1">
                                <textarea type="text" id="employeeName" placeholder='Enter Question'></textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div>
                                <label for="employeeName" class="form-label">Type</label>
                                <div class="inputS1">
                                    <select placeholder="Short Answer"  onchange="onChangeSelectAnswer('question${questionId}')">
                                    <option value="short">Short Answer</option>
                                    <option value="multiple">Multiple</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex align gap-12  mb-3">
                                <div style='color: #313030; margin-inline-end: 10px'>Status</div>
                                <div class="inputCheckbox">
                                    <input type="checkbox" name="required" id="required">
                                    <label for="required" class="mb-0">Required</label>
                                </div>
                                <div class="inputCheckbox">
                                    <input type="checkbox" name="notRequired" id="notRequired">
                                    <label for="notRequired" class="mb-0">Not Required</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="employeeName" class="form-label">Answer</label>
                            <div class="inputS1">
                                <textarea type="text" id="employeeName"></textarea>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div>
                                <label for="employeeName" class="form-label">Points</label>
                                <div class="inputS1">
                                    <input type="number" name="notRequired" id="notRequired">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `

            document.getElementById(id).appendChild(newQuestion)
            questionId++
        }

    </script>

    <!-- add new checkbox -->
    <script>
        let checkboxId = 1;

        const addNewCheckbox = (event, id) => {
            event.preventDefault()
            const checkbox = document.getElementById(id);

            let newCheckbox = document.createElement("div")

            newCheckbox.innerHTML += `
                <div style='color: #313030' class='mb-2'>Answer</div>
                <div class="points flex align between">
                    <div class="inputCheckbox">
                        <input type="checkbox" name="choice1" id="choice1">
                        <div class="inputS1">
                            <input type="text" name="options[]" value='choice ${checkboxId}' id="formDescription" placeholder='Enter Form Description'>
                        </div>
                    </div>
                    <div class="inputS1">
                        <input type="number" placeholder="points" name="choice1" id="choice1" />
                    </div>
                </div>
            `

            var className = document.createAttribute("class")
            className.value = "col-lg-6"
            newCheckbox.setAttributeNode(className)
            document.getElementById(id).appendChild(newCheckbox)

            checkboxId++
        }
    </script>


    <!-- on change select answer -->
    <script>
        const onChangeSelectAnswer = (event, questionId) => {
            console.log(event.target.value, questionId);
            const getQuestion = document.getElementById(questionId);

            console.log(getQuestion)
        }
    </script>


</body>

</html>