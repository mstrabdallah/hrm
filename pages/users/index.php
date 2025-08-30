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
    <link rel="stylesheet" href="../../styles/users.css" />
</head>

<body>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>


        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="usersPage">
                <div class="pageS1">
                    <div class='searchBar flex between align'>
                        <div class="input-group">
                            <span class="input-group-text">
                                <svg width="24" height="24" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="8.5" cy="8.5" r="7.5" stroke="#868686" stroke-width="2"/>
                                    <path d="M19 19L14 14" stroke="#868686" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input type="text"   placeholder="Search">
                        </div>
                        <a href='/hrm/pages/users/newuser.php' class='addNew'>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.66891 3.35474V11.9816M11.9823 7.66817H3.35547" stroke="#F8F8F8" stroke-width="1.00189" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        Add New
                        </a>
                    </div>


                    <div class='sectionS1 cardS1 users'>
                        <div class="name">Users</div>

                        <table class="table tableS1">
                            <thead>
                                <tr>
                                    <th scope="col">Code</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Job Title</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Last Login</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Mohamed Ahmed</td>
                                    <td>Graphic Designer</td>
                                    <td>mohamed@techbadia.com</td>
                                    <td>Editor</td>
                                    <td>Edit 1/12/2022 , 10Am</td>
                                    <td>
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15.001 8.75024V15.9377C15.001 16.1429 14.9606 16.3461 14.882 16.5357C14.8035 16.7253 14.6884 16.8975 14.5433 17.0426C14.3982 17.1877 14.226 17.3028 14.0364 17.3813C13.8469 17.4598 13.6437 17.5002 13.4385 17.5002H4.06348C3.64908 17.5002 3.25165 17.3356 2.95862 17.0426C2.6656 16.7496 2.50098 16.3521 2.50098 15.9377V6.56274C2.50098 6.14834 2.6656 5.75092 2.95862 5.45789C3.25165 5.16486 3.64908 5.00024 4.06348 5.00024H10.6057" stroke="#868686" stroke-width="1.00189" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M17.9742 2.08108C17.9168 2.01806 17.8473 1.96732 17.7698 1.93193C17.6923 1.89654 17.6084 1.87724 17.5232 1.87518C17.438 1.87313 17.3533 1.88837 17.2741 1.91998C17.195 1.95159 17.1231 1.99892 17.0628 2.0591L16.5772 2.54227C16.5184 2.60116 16.4854 2.68099 16.4854 2.76424C16.4854 2.84748 16.5184 2.92732 16.5772 2.9862L17.0224 3.43052C17.0515 3.45983 17.0862 3.48309 17.1244 3.49896C17.1626 3.51484 17.2035 3.52301 17.2449 3.52301C17.2863 3.52301 17.3272 3.51484 17.3654 3.49896C17.4036 3.48309 17.4383 3.45983 17.4675 3.43052L17.9408 2.95951C18.1803 2.72047 18.2026 2.33111 17.9742 2.08108Z" fill="#868686"/>
                                            <path d="M15.5994 3.51548L8.54679 10.5555C8.50403 10.5981 8.47295 10.651 8.45654 10.7091L8.13032 11.6807C8.12251 11.7071 8.12195 11.7351 8.12872 11.7617C8.13549 11.7884 8.14932 11.8127 8.16876 11.8321C8.18821 11.8516 8.21254 11.8654 8.23919 11.8722C8.26584 11.8789 8.29383 11.8784 8.32019 11.8706L9.29103 11.5444C9.34911 11.528 9.40199 11.4969 9.44457 11.4541L16.4846 4.40076C16.5498 4.33493 16.5863 4.24606 16.5863 4.15346C16.5863 4.06085 16.5498 3.97199 16.4846 3.90616L16.0959 3.51548C16.03 3.44975 15.9407 3.41284 15.8476 3.41284C15.7546 3.41284 15.6653 3.44975 15.5994 3.51548Z" fill="#868686"/>
                                        </svg>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Mohamed Ahmed</td>
                                    <td>Graphic Designer</td>
                                    <td>mohamed@techbadia.com</td>
                                    <td>Editor</td>
                                    <td>Edit 1/12/2022 , 10Am</td>
                                    <td>
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15.001 8.75024V15.9377C15.001 16.1429 14.9606 16.3461 14.882 16.5357C14.8035 16.7253 14.6884 16.8975 14.5433 17.0426C14.3982 17.1877 14.226 17.3028 14.0364 17.3813C13.8469 17.4598 13.6437 17.5002 13.4385 17.5002H4.06348C3.64908 17.5002 3.25165 17.3356 2.95862 17.0426C2.6656 16.7496 2.50098 16.3521 2.50098 15.9377V6.56274C2.50098 6.14834 2.6656 5.75092 2.95862 5.45789C3.25165 5.16486 3.64908 5.00024 4.06348 5.00024H10.6057" stroke="#868686" stroke-width="1.00189" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M17.9742 2.08108C17.9168 2.01806 17.8473 1.96732 17.7698 1.93193C17.6923 1.89654 17.6084 1.87724 17.5232 1.87518C17.438 1.87313 17.3533 1.88837 17.2741 1.91998C17.195 1.95159 17.1231 1.99892 17.0628 2.0591L16.5772 2.54227C16.5184 2.60116 16.4854 2.68099 16.4854 2.76424C16.4854 2.84748 16.5184 2.92732 16.5772 2.9862L17.0224 3.43052C17.0515 3.45983 17.0862 3.48309 17.1244 3.49896C17.1626 3.51484 17.2035 3.52301 17.2449 3.52301C17.2863 3.52301 17.3272 3.51484 17.3654 3.49896C17.4036 3.48309 17.4383 3.45983 17.4675 3.43052L17.9408 2.95951C18.1803 2.72047 18.2026 2.33111 17.9742 2.08108Z" fill="#868686"/>
                                            <path d="M15.5994 3.51548L8.54679 10.5555C8.50403 10.5981 8.47295 10.651 8.45654 10.7091L8.13032 11.6807C8.12251 11.7071 8.12195 11.7351 8.12872 11.7617C8.13549 11.7884 8.14932 11.8127 8.16876 11.8321C8.18821 11.8516 8.21254 11.8654 8.23919 11.8722C8.26584 11.8789 8.29383 11.8784 8.32019 11.8706L9.29103 11.5444C9.34911 11.528 9.40199 11.4969 9.44457 11.4541L16.4846 4.40076C16.5498 4.33493 16.5863 4.24606 16.5863 4.15346C16.5863 4.06085 16.5498 3.97199 16.4846 3.90616L16.0959 3.51548C16.03 3.44975 15.9407 3.41284 15.8476 3.41284C15.7546 3.41284 15.6653 3.44975 15.5994 3.51548Z" fill="#868686"/>
                                        </svg>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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