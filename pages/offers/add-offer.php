<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Offer</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <link rel="stylesheet" href="../../styles/all.css" />
    <!--  -->

    <link rel="stylesheet" href="../../styles/offers.css" />
</head>

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>

        <div class="containerS1 ">

            <div class="addofferPage">
                <div class="pageS1">

                    <a href='/hrm/pages/offers/index.php'>
                        <div class='heading mb-4'>
                            <div class='flex align gap-15'>
                                <img src='/hrm/src/icons/arrowLeft.svg' alt='' />
                                <h3>Add New Offer</h3>
                            </div>
                        </div>
                    </a>

                    <form class="formS1 inputsS1" action="" method="post">

                        <div class='sectionS2'>
                            <div class='content p-4'>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="offerName" class="form-label">Name</label>
                                        <div class="inputS1">
                                            <input type="text" value="" id="offerName" placeholder="Enter Offer Name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="offer" class="form-label">Offer</label>
                                        <div class="inputS1">
                                            <input type="text" value="" id="offer" placeholder="Enter Offer">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="datepicker" class="form-label">End date</label>
                                        <div class="inputS1 noHeight">
                                            <img src="/hrm/src/icons/date2.svg" class="iconImg" />
                                            <input type="text" value="" placeholder="Enter End Date" name="datepicker"
                                                class="datePickerBasic" autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="link_promocode" class="form-label">Link / Promocode</label>
                                        <div class="inputS1">
                                            <input type="text" value="" id="link_promocode"
                                                placeholder="Enter Link / Promocode">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="careerLevel" class="form-label">Discerption</label>
                                        <div class="inputS1">
                                            <textarea name="" id="" placeholder="Enter Discerption"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="offerPhoto" class="form-label">Offer Photo</label>
                                        <div class="uploadFileBox">
                                            <div class="uploadFileBoxContent">
                                                <div class="title" id="fileName">Upload Your File</div>
                                                <div class="des">
                                                    Browse and choose the files you want to upload
                                                </div>
                                                <div class="uploadInput">
                                                    <img src="/hrm/src/icons/uploadS1.svg" alt="" />
                                                    <input type="file" onchange="getFileData(this);" />
                                                </div>
                                                <div class="fileSize" id="fileSize">Max file size: 28mb</div>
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
                            <button class='buttonS1 primary' type="submit">
                                Save
                            </button>
                        </div>

                    </form>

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

    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>


    <script>

    </script>

    <!-- onUpload file -->
    <script>
        function getFileData(myFile) {
            let file = myFile.files[0];
            const fileName = document.getElementById("fileName")

            fileName.innerHTML = `Uploaded ${file.name}`
        }
    </script>


</body>

</html>