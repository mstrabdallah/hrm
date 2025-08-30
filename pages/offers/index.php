<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offers</title>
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
            <?php include '../../layout/header.php'; ?>

            <div class="offersPage">
                <div class="pageS1">

                    <div class='sectionS2'>
                        <div class="head flex align between">
                            <h3 class='small'>All Offers</h3>
                            <div class='flex align gap-3'>
                                <button class='buttonS2 withBorder gap-4'>
                                    Filter
                                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8.9465 0.453125H4.79316H1.05317C0.413166 0.453125 0.0931657 1.22646 0.546499 1.67979L3.99983 5.13312C4.55317 5.68646 5.45317 5.68646 6.0065 5.13312L7.31983 3.81979L9.45983 1.67979C9.9065 1.22646 9.5865 0.453125 8.9465 0.453125Z"
                                            fill="#292D32" />
                                    </svg>
                                </button>
                                <a href='/hrm/pages/offers/add-offer.php'>
                                    <button class='buttonS1 primary'>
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
                                </a>
                            </div>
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

                    <div class="offers">
                        <div class="row gx-5 gy-4">
                            <?php

                            $colors = array(1, 2, 3, 4);

                            foreach ($colors as $value) {
                                ?>
                                <div class="col-lg-4">
                                    <div class="offer flex" data-bs-toggle="offcanvas"
                                        data-bs-target="#id<?php echo $value ?>" aria-controls="id<?php echo $value ?>">
                                        <div class="Img"><img src="/hrm/src/photos/offer.svg" alt="" /></div>
                                        <div class="content">
                                            <h3>mcdonald's</h3>
                                            <div class="discount">50% off</div>
                                            <small class="des">Bundle Meals & Promotions</small>
                                        </div>
                                    </div>
                                </div>

                            <?php } ?>
                        </div>
                        <?php $colors = array(1, 2, 3, 4);

                        foreach ($colors as $value) {
                            ?>
                            <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="id<?php echo $value ?>"
                                aria-labelledby="id1Label">
                                <div class="drawerS1">
                                    <div class="head_ flex align between">
                                        <div class="flex align gap-25">
                                            <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z"
                                                        fill="black" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z"
                                                        fill="black" />
                                                </svg>
                                            </div>
                                            <h3>Offer Details</h3>
                                        </div>
                                        <div class="flex gap-15">
                                            <div data-bs-toggle="offcanvas" data-bs-target="#edit<?php echo $value ?>"
                                                aria-controls="edit<?php echo $value ?>">
                                                <img src="/hrm/src/icons/all/edit.svg" class="iconImg" />
                                            </div>
                                            <img src="/hrm/src/icons/all/delete.svg" class="iconImg" />
                                        </div>
                                    </div>

                                    <div class="contentDrawer scroll">
                                        <div class="sectionDDS1 section">
                                            <div class="ant-collapse-content-box">
                                                <div class="cards">
                                                    <div class="cardS1 flex align">
                                                        <div class="name">Name</div>
                                                        <div class="des">Mcdonald's</div>
                                                    </div>
                                                    <div class="cardS1 flex align">
                                                        <div class="name">Offer</div>
                                                        <div class="des">50% off (Bundle Meals & Promotions)</div>
                                                    </div>
                                                    <div class="cardS1 flex align">
                                                        <div class="name">End Date</div>
                                                        <div class="des">01/02/2023</div>
                                                    </div>
                                                    <div class="cardS1">
                                                        <div class="name">Discerption</div>
                                                        <div class="des">The latest offers from McDonald's Egypt,  which includes the comprehensive gift offer of Chicken McDo as a gift, when you order a regular size Big Mac Combo to get it with the gift, including the order of fries and soft drink, all at a price of 51 Egyptian pounds only for a limited time.</div>
                                                    </div>
                                                    <div class="cardS1">
                                                        <div class="name">Link / promocode</div>
                                                        <div class="des">https://egypt-menu.com/mcdonalds-egypt-meals-prices/</div>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="sectionDDS1 section">
                                            <div class="flex align gap-15">
                                                <div class="title">Offer Photo</div>
                                                <div class="offerImg">
                                                    <img src="/hrm/src/photos/offer.svg" alt="">
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="edit<?php echo $value ?>"
                                aria-labelledby="edit1Label">
                                <div class=" drawerS1">
                                    <div class="head_ flex align between">
                                        <div class="flex align gap-25">
                                            <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z"
                                                        fill="black" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z"
                                                        fill="black" />
                                                </svg>
                                            </div>
                                            <h3>Offer Details</h3>
                                        </div>
                                        <div class="flex gap-15">
                                            <img src="/hrm/src/icons/all/delete.svg" class="iconImg" />
                                        </div>
                                    </div>

                                    <div class="contentDrawer scroll">
                                        <form class="formS1 inputsS1" action="" method="post">
                                            <div class="sectionDDS1 section">

                                                <div class="ant-collapse-content-box">
                                                    <div class="cardS1 my-4">
                                                        <div class="name mb-3">Name</div>
                                                        <div class="inputS1">
                                                            <input type="text" value="Mcdonald's"
                                                                placeholder="Mcdonald's" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="cardS1 my-4">
                                                        <div class="name mb-3">Offer</div>
                                                        <div class="inputS1">
                                                            <input type="text" value="50% off (Bundle Meals & Promotions)" placeholder="50% off (Bundle Meals & Promotions)" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="cardS1 my-4">
                                                        <div class="name mb-3">End Date</div>
                                                        <div class="inputS1">
                                                            <img src="/hrm/src/icons/date2.svg" class="iconImg" />
                                                            <input type="text" vlaue="001/02/2023"
                                                                placeholder="Set The Type" autocomplete="off"
                                                                name="daterange" class="datePickerBasic">
                                                        </div>
                                                    </div>
                                                    <div class="cardS1 my-4">
                                                        <div class="name mb-3">Discerption</div>
                                                        <div class="inputS1">
                                                            <textarea name="" id=""></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="cardS1 my-4">
                                                        <div class="name mb-3">Link / promocode</div>
                                                        <div class="inputS1 url">
                                                            <input type="text" value="https://egypt-menu.com/mcdonalds-egypt-meals-prices/" autocomplete="off">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="sectionDDS1 section">

                                                <div class="flex align gap-15">
                                                    <div class="title">Offer Photo</div>
                                                    <div class="offerImg">
                                                        <img src="/hrm/src/photos/offer.svg" alt="">
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="flex align end gap-15 m-4">
                                                <button class="buttonS1 rejected" type="button">
                                                    Cancel
                                                </button>
                                                <button class="buttonS1 primary" type="submit">
                                                    Save
                                                </button>
                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        <?php } ?>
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



    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>



</body>

</html>