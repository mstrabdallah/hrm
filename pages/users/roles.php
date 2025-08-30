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
    <link rel="stylesheet" href="../../styles/roles.css" />
</head>

<body>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>


        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="rolesPage">
                <div class="pageS1">

                    <div class='searchBar flex between align'>
                        <div class="input-group">
                            <span class="input-group-text">
                                <svg width="24" height="24" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="8.5" cy="8.5" r="7.5" stroke="#868686" stroke-width="2"/>
                                    <path d="M19 19L14 14" stroke="#868686" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input type="text" placeholder="Search">
                        </div>
                        <a href='/hrm/pages/newuser.php' class='addNew'>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.66891 3.35474V11.9816M11.9823 7.66817H3.35547" stroke="#F8F8F8" stroke-width="1.00189" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        Add New Role
                        </a>
                    </div>

                    <div class='rolesContent'>
                        <div class="name">Details</div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class='sectionS1 cardS1 rolesCard'>
                                    <img src='/hrm/src/photos/icon.svg' alt='' />
                                    <div class='heading'>Name : Marketing</div>
                                    <div class='heading'>Count : 12</div>
                                    <div class='buttons'>
                                        <button class='btn edit'>
                                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.0961 1.33332C17.54 0.889158 18.2599 0.888856 18.7042 1.33264L20.6664 3.2926C21.1109 3.73657 21.1112 4.45682 20.6671 4.90116L11.4041 14.1689C11.2457 14.3274 11.044 14.4356 10.8244 14.4799L6.68649 15.3136L7.52175 11.1807C7.56605 10.9615 7.674 10.7602 7.8321 10.6021L17.0961 1.33332Z" fill="#04A1DC"/>
                                                <path d="M10.0984 2.80369H4.4119C2.52756 2.80369 1 4.3312 1 6.21548V17.5882C1 19.4725 2.52756 21 4.4119 21H15.7849C17.6692 21 19.1968 19.4725 19.1968 17.5882L19.1968 11.9018M6.68649 15.3136L10.8244 14.4799C11.044 14.4356 11.2457 14.3274 11.4041 14.1689L20.6671 4.90116C21.1112 4.45682 21.1109 3.73657 20.6664 3.2926L18.7042 1.33264C18.2599 0.888856 17.54 0.889158 17.0961 1.33332L7.8321 10.6021C7.674 10.7602 7.56605 10.9615 7.52175 11.1807L6.68649 15.3136Z" stroke="#F8F8F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        </button>
                                        <button class='btn delete' type="button" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <svg width="21" height="23" viewBox="0 0 21 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.2998 5.1751H19.6998M8.1998 16.6751V9.7751M12.7998 16.6751V9.7751M15.0998 21.2751H5.8998C4.62955 21.2751 3.5998 20.2454 3.5998 18.9751V6.3251C3.5998 5.68997 4.11468 5.1751 4.7498 5.1751H16.2498C16.8849 5.1751 17.3998 5.68997 17.3998 6.3251V18.9751C17.3998 20.2454 16.3701 21.2751 15.0998 21.2751ZM8.1998 5.1751H12.7998C13.4349 5.1751 13.9498 4.66023 13.9498 4.0251V2.8751C13.9498 2.23997 13.4349 1.7251 12.7998 1.7251H8.1998C7.56468 1.7251 7.0498 2.23997 7.0498 2.8751V4.0251C7.0498 4.66023 7.56468 5.1751 8.1998 5.1751Z" stroke="#F8F8F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>  
                            
                            <div class="col-md-4">
                                <div class='sectionS1 cardS1 rolesCard'>
                                    <img src='/hrm/src/photos/icon.svg' alt='' />
                                    <div class='heading'>Name : Marketing</div>
                                    <div class='heading'>Count : 12</div>
                                    <div class='buttons'>
                                        <button class='btn edit'>
                                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.0961 1.33332C17.54 0.889158 18.2599 0.888856 18.7042 1.33264L20.6664 3.2926C21.1109 3.73657 21.1112 4.45682 20.6671 4.90116L11.4041 14.1689C11.2457 14.3274 11.044 14.4356 10.8244 14.4799L6.68649 15.3136L7.52175 11.1807C7.56605 10.9615 7.674 10.7602 7.8321 10.6021L17.0961 1.33332Z" fill="#04A1DC"/>
                                                <path d="M10.0984 2.80369H4.4119C2.52756 2.80369 1 4.3312 1 6.21548V17.5882C1 19.4725 2.52756 21 4.4119 21H15.7849C17.6692 21 19.1968 19.4725 19.1968 17.5882L19.1968 11.9018M6.68649 15.3136L10.8244 14.4799C11.044 14.4356 11.2457 14.3274 11.4041 14.1689L20.6671 4.90116C21.1112 4.45682 21.1109 3.73657 20.6664 3.2926L18.7042 1.33264C18.2599 0.888856 17.54 0.889158 17.0961 1.33332L7.8321 10.6021C7.674 10.7602 7.56605 10.9615 7.52175 11.1807L6.68649 15.3136Z" stroke="#F8F8F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        </button>
                                        <button class='btn delete' type="button" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <svg width="21" height="23" viewBox="0 0 21 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.2998 5.1751H19.6998M8.1998 16.6751V9.7751M12.7998 16.6751V9.7751M15.0998 21.2751H5.8998C4.62955 21.2751 3.5998 20.2454 3.5998 18.9751V6.3251C3.5998 5.68997 4.11468 5.1751 4.7498 5.1751H16.2498C16.8849 5.1751 17.3998 5.68997 17.3998 6.3251V18.9751C17.3998 20.2454 16.3701 21.2751 15.0998 21.2751ZM8.1998 5.1751H12.7998C13.4349 5.1751 13.9498 4.66023 13.9498 4.0251V2.8751C13.9498 2.23997 13.4349 1.7251 12.7998 1.7251H8.1998C7.56468 1.7251 7.0498 2.23997 7.0498 2.8751V4.0251C7.0498 4.66023 7.56468 5.1751 8.1998 5.1751Z" stroke="#F8F8F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class='sectionS1 cardS1 rolesCard'>
                                    <img src='/hrm/src/photos/icon.svg' alt='' />
                                    <div class='heading'>Name : Marketing</div>
                                    <div class='heading'>Count : 12</div>
                                    <div class='buttons'>
                                        <button class='btn edit'>
                                            <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.0961 1.33332C17.54 0.889158 18.2599 0.888856 18.7042 1.33264L20.6664 3.2926C21.1109 3.73657 21.1112 4.45682 20.6671 4.90116L11.4041 14.1689C11.2457 14.3274 11.044 14.4356 10.8244 14.4799L6.68649 15.3136L7.52175 11.1807C7.56605 10.9615 7.674 10.7602 7.8321 10.6021L17.0961 1.33332Z" fill="#04A1DC"/>
                                                <path d="M10.0984 2.80369H4.4119C2.52756 2.80369 1 4.3312 1 6.21548V17.5882C1 19.4725 2.52756 21 4.4119 21H15.7849C17.6692 21 19.1968 19.4725 19.1968 17.5882L19.1968 11.9018M6.68649 15.3136L10.8244 14.4799C11.044 14.4356 11.2457 14.3274 11.4041 14.1689L20.6671 4.90116C21.1112 4.45682 21.1109 3.73657 20.6664 3.2926L18.7042 1.33264C18.2599 0.888856 17.54 0.889158 17.0961 1.33332L7.8321 10.6021C7.674 10.7602 7.56605 10.9615 7.52175 11.1807L6.68649 15.3136Z" stroke="#F8F8F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                        </button>
                                        <button class='btn delete' type="button" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <svg width="21" height="23" viewBox="0 0 21 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1.2998 5.1751H19.6998M8.1998 16.6751V9.7751M12.7998 16.6751V9.7751M15.0998 21.2751H5.8998C4.62955 21.2751 3.5998 20.2454 3.5998 18.9751V6.3251C3.5998 5.68997 4.11468 5.1751 4.7498 5.1751H16.2498C16.8849 5.1751 17.3998 5.68997 17.3998 6.3251V18.9751C17.3998 20.2454 16.3701 21.2751 15.0998 21.2751ZM8.1998 5.1751H12.7998C13.4349 5.1751 13.9498 4.66023 13.9498 4.0251V2.8751C13.9498 2.23997 13.4349 1.7251 12.7998 1.7251H8.1998C7.56468 1.7251 7.0498 2.23997 7.0498 2.8751V4.0251C7.0498 4.66023 7.56468 5.1751 8.1998 5.1751Z" stroke="#F8F8F8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>


    <!-- delete modal  -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body ">
                    <svg width="27" height="29" viewBox="0 0 27 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.09961 5.97495H25.8996M10.3996 21.475V12.175M16.5996 21.475V12.175M19.6996 27.675H7.29961C5.58753 27.675 4.19961 26.287 4.19961 24.575V7.52495C4.19961 6.66891 4.89357 5.97495 5.74961 5.97495H21.2496C22.1056 5.97495 22.7996 6.66891 22.7996 7.52495V24.575C22.7996 26.287 21.4117 27.675 19.6996 27.675ZM10.3996 5.97495H16.5996C17.4556 5.97495 18.1496 5.28099 18.1496 4.42495V2.87495C18.1496 2.01891 17.4556 1.32495 16.5996 1.32495H10.3996C9.54357 1.32495 8.84961 2.01891 8.84961 2.87495V4.42495C8.84961 5.28099 9.54357 5.97495 10.3996 5.97495Z" stroke="#CC0707" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <p>Delete !</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn acceptBtn"  type="button" data-bs-toggle="modal" data-bs-target="#sucssesModal" data-bs-dismiss="modal">Yes</button>
                    <button type="button" class="btn cancelBtn"  data-bs-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </div>

    <!-- sucsses modal  -->
    <div class="modal fade" id="sucssesModal" tabindex="-1" aria-labelledby="sucssesModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body ">
                    <svg width="42" height="41" viewBox="0 0 42 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M27.4233 16.466L18.6996 25L15.726 22.091M20.9996 2.5C10.8376 2.5 2.59961 10.5589 2.59961 20.5C2.59961 30.4411 10.8376 38.5 20.9996 38.5C31.1616 38.5 39.3996 30.4411 39.3996 20.5C39.3996 10.5589 31.1616 2.5 20.9996 2.5Z" stroke="#39A935" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <p>Successful</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn acceptBtn" data-bs-dismiss="modal">Ok</button>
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

    <script></script>




</body>

</html>