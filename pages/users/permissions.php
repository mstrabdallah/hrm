<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />
    <!--  -->
    <link rel="stylesheet" href="../../styles/userspermissions.css" />
</head>

<body>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>

        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="permissionsPage">
                <div class="pageS1">

                    <div class='permissionsForm'>
                        <div class='searchName'>
                            <div class="name">Name</div>
                            <input type="text"   placeholder="Write here">
                        </div>
                        <div class='searchBar flex between align'>
                            <div class="name">Permissions</div>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg width="24" height="24" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="8.5" cy="8.5" r="7.5" stroke="#868686" stroke-width="2"/>
                                        <path d="M19 19L14 14" stroke="#868686" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <input type="text"   placeholder="Search">
                            </div>
                        </div>
                    </div>


                    <div class='sectionS1 cardS1 userPermissions'>
                        <div class='permissionCard'>
                            <div class='name'>Users</div>
                            <div class='checks flex align'>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="checkOne">
                                    <label class="form-check-label" for="checkOne">
                                        View
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="checkTwo">
                                    <label class="form-check-label" for="checkTwo">
                                        Add new
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class='buttons'>
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="submit" class="btn cancel">Cancel</button>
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
       
    </script>




</body>

</html>