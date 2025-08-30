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
    <link rel="stylesheet" href="../../styles/newuser.css" />
</head>

<body>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>


        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="newuserPage">
                <div class="pageS1">

                    <div class='newuserForm'>
                        <div class="name">Add New User</div>

                        <form>
                            <div class='formInputs'>
                                <div class="mb-5">
                                    <label for="name" class="form-label">Name :</label>
                                    <input type="text"   id="name">
                                </div>

                                <div class="mb-5">
                                    <label for="jobTitle" class="form-label">Job Title :</label>
                                    <input type="text"   id="jobTitle">
                                </div>

                                <div class="mb-5">
                                    <label for="role" class="form-label">Role :</label>
                                    <select class="form-select" id='role'>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>

                                <div class="mb-5">
                                    <label for="email" class="form-label">Email :</label>
                                    <input type="email"   id="email">
                                </div>

                                <div class="mb-5">
                                    <label for="exampleInputPassword1" class="form-label">Password</label>
                                    <input type="password"   id="exampleInputPassword1">
                                    <p class='hint'>*should more than 4 ( letters - Number ,................) </p>
                                </div>
                            </div>
                            
                            <div class='buttons'>
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="submit" class="btn cancel">Cancel</button>
                            </div>
                        </form>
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