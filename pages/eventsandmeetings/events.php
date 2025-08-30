<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Events</title>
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


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.3.1/main.min.css"/>

    <link rel="stylesheet" href="../../styles/meetingsAndEvents.css" />
</head>

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>
        <?php include '../../layout/navFoChild.php'; ?>

        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>

            <div class="meetingsPage">
                <div class="pageS1">

                    <h3 class="heading">Incoming Events</h3>

                    <div class="row">
                        <?php
                        $colors = array(1, 2);
                        foreach ($colors as $value) {
                            echo ' 
                                <div class="col col-lg-6 ant-table-row ant-table-row-level-0" data-row-key="' . $value . '" >
                                    <div class="meetingsCard sectionS1 cardS1">
                                            <div class="date">
                                            <span>22</span>
                                            <span>Dec</span>
                                        </div>
                                        <div class="content">
                                            <h3>Creative Designers </h3>
                                            <p>Friday 09:30 am - 10:30 am</p>
                                            <div class="details" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                Details
                                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M8.3765 3.50049L12.8775 8.00147L8.3765 12.5024" stroke="#066163" stroke-width="1.00189" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M12.2528 8.00195H3.12581" stroke="#066163" stroke-width="1.00189" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="id' . $value . '" aria-labelledby="id1Label">
                                    <div class="drawerS1">
                                        <div class="head_ flex align between">
                                            <div class="flex align gap-25">
                                                <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z" fill="black"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z" fill="black"/>
                                                    </svg>
                                                </div>
                                                <h3>Event Details</h3>
                                            </div>
                                            <div class="flex gap-15">
                                                <div data-bs-toggle="offcanvas" data-bs-target="#edit' . $value . '" aria-controls="edit' . $value . '">
                                                    <img src="/hrm/src/icons/edit.svg" alt="" />
                                                </div>

                                                <img src="/hrm/src/icons/delete.svg" alt="" />

                                            </div>
                                        </div>

                                        <div class="contentDrawer scroll">
                                            <div class="sectionHistory sectionDDS1 section">
                                                <div class="ant-collapse">
                                                    <span class="ant-collapse-header-text">Event information</span>
                                                </div>

                                                <div class="collapse show" id="informations">
                                                    <div class="ant-collapse-content-box">
                                                        <div class="cards">
                                                            <div class="cardS1 flex align">
                                                                <div class="name">Name</div>
                                                                <div class="des">Mariam Osama</div>
                                                            </div>
                                                            <div class="cardS1 flex align">
                                                                <div class="name">Date</div>
                                                                <div class="des">27/2/2023</div>
                                                            </div>
                                                            <div class="cardS1 flex align">
                                                                <div class="name">Time</div>
                                                                <div class="des">05:00 PM</div>
                                                            </div>
                                                            <div class="cardS1 flex align">
                                                                <div class="name">The Lecturers</div>
                                                                <div class="des">Ahmed Mohamed (Art Director)</div>
                                                            </div>
                                                            <div class="cardS1 flex align">
                                                                <div class="name">Location</div>
                                                                <div class="des">Naser city</div>
                                                            </div>
                                                            <div class="cardS1">
                                                                <div class="name">About</div>
                                                                <textarea readonly>A meeting summary is a less formal version of meeting minutes. It’s often an email that is sent as a recap or follow-up of the meeting which gives a general overview of the discussion that was had and serves as a reminder of the tasks that have been assigned to different members of the team.</textarea>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="edit' . $value . '" aria-labelledby="edit1Label">
                                    <div class="drawerS1">
                                        <div class="head_ flex align between">
                                            <h3>Event Details</h3>
                                            <img src="/hrm/src/icons/delete.svg" alt="" />
                                        </div>

                                        <div class="contentDrawer scroll">
                                            <div class="sectionDDS1 section">
                                                <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                    <div class="ant-collapse-content-box">
                                                        <div class="">
                                                            <span class="ant-collapse-header-text">Event information</span>
                                                        </div>

                                                        <form class="formS1">

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">Name</div>
                                                                <div class="inputS1">
                                                                    <input type="text" value="" placeholder="Enter Name"  />
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">Start Date </div>
                                                                <div class="inputS1">
                                                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                    <input type="text" value="" placeholder="Enter Start Date" name="daterange" class="datePickerBasic" />
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">End Date </div>
                                                                <div class="inputS1">
                                                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                    <input type="text" value="" placeholder="Enter End Date" name="daterange" class="datePickerBasic" />
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">Time </div>
                                                                <div class="inputS1">
                                                                    <img src="/hrm/src/icons/clock.svg" class="iconImg" />
                                                                    <input value="09:00 am" class="time-pickable" id="CompanyStart" name="CompanyStart" readonly>
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">Duration </div>
                                                                <div class="inputS1">
                                                                    <input type="text" value="" placeholder="Enter Duration" />
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">Persons </div>
                                                                <div class="inputS1">
                                                                    <input type="text" value="" placeholder="Enter Persons" />
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">Location </div>
                                                                <div class="inputS1">
                                                                    <input type="text" value="" placeholder="Enter Location"/>
                                                                </div>
                                                            </div>

                                                            <div class="cardS1 my-4">
                                                                <div class="name mb-3">About </div>
                                                                <div class="inputS1">
                                                                    <textarea placeholder="Enter About">3D Event Designer is 3D CAD-like software made simple.</textarea>
                                                                </div>
                                                            </div>

                                                            <div class="flex align end gap-3 my-3">
                                                                <button class="buttonS1 rejected" type="button" data-bs-dismiss="offcanvas" aria-label="Close">Cancel</button>
                                                                <button class="buttonS1 primary">Save</button>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            ';
                        }
                        ?>
                    </div>

                    <div class='sectionS2'>
                        <div class="head withBorder flex align between">
                            <h3 class='small'>all Events</h3>
                            <div class='flex align gap-3'>
                                <button class='buttonS2  withBorder'>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.4375 5.25H12.5625V3.75C12.5625 2.25 12 1.5 10.3125 1.5H7.6875C6 1.5 5.4375 2.25 5.4375 3.75V5.25Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12 11.25V14.25C12 15.75 11.25 16.5 9.75 16.5H8.25C6.75 16.5 6 15.75 6 14.25V11.25H12Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M15.75 7.5V11.25C15.75 12.75 15 13.5 13.5 13.5H12V11.25H6V13.5H4.5C3 13.5 2.25 12.75 2.25 11.25V7.5C2.25 6 3 5.25 4.5 5.25H13.5C15 5.25 15.75 6 15.75 7.5Z" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.75 11.25H11.8425H5.25" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M5.25 8.25H7.5" stroke="#292D32" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Print
                                </button>
                                <button class='buttonS2 withBorder'>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.3299 6.67505C15.0299 6.90755 16.1324 8.29505 16.1324 11.3325V11.43C16.1324 14.7825 14.7899 16.125 11.4374 16.125H6.55486C3.20236 16.125 1.85986 14.7825 1.85986 11.43V11.3325C1.85986 8.31755 2.94736 6.93005 5.60236 6.68255" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9 1.5V11.16" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M11.5123 9.48755L8.99981 12L6.4873 9.48755" stroke="#292D32" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Export
                                </button>
                                <a href="/hrm/pages/eventsandmeetings/add-event.php">
                                    <button class='buttonS1 primary' data-bs-toggle="modal" data-bs-target="#addNewMeetingModal">
                                        <svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.58087 9C2.58087 8.68934 2.86975 8.4375 3.22609 8.4375H17.4209C17.7773 8.4375 18.0662 8.68934 18.0662 9C18.0662 9.31066 17.7773 9.5625 17.4209 9.5625H3.22609C2.86975 9.5625 2.58087 9.31066 2.58087 9Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.3235 2.25C10.6799 2.25 10.9687 2.50184 10.9687 2.8125V15.1875C10.9687 15.4982 10.6799 15.75 10.3235 15.75C9.96717 15.75 9.6783 15.4982 9.6783 15.1875V2.8125C9.6783 2.50184 9.96717 2.25 10.3235 2.25Z" fill="white" />
                                        </svg>
                                        Add New
                                    </button>
                                </a>
                            </div>
                        </div>

                        <div class="search ">
                            <div class="inputS1">
                                <input type="text" placeholder="Search....">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                    <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                    <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                    <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                                </svg>
                            </div>
                            
                        </div>

                        <div class="calendar p-4 pt-0">
                            <div class="inputS1 calendarSelect">
                                <img src="/hrm/src/icons/arrowDown.svg" class="iconImg" />
                                <input type="text" id="dateCalendar" value="Mar 2023" placeholder="Set The Time" name="datepicker" class="datePickerMonth2" autocomplete="off" onchange="setCalender(event)" />
                            </div>
                            <div id='calendar'></div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>




    <!--  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="../../js/timePicker.js"></script>
    <script src="../../js/app.js"></script>
    <!--  -->


    <!-- calender -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.3.1/main.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/popper.js/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/tooltip.js/dist/umd/tooltip.min.js" crossorigin="anonymous"></script>


    <!-- datePicker -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="/hrm/js/datePicker.js"></script>


    <script>
        let initialDate = new Date().toISOString().slice(0, 10);
        const events = [
            {
                title: '',
                start: '2023-02-02',
                image_url: '/hrm/src/photos/avatar.svg',
                title: "Creative x 2"
            },
            {
                title: '',
                start: '2023-03-02',
                image_url: '/hrm/src/photos/avatar.svg',
                title: "Creative x3"
            },
            {
                title: '',
                start: '2023-03-01',
                image_url: '/hrm/src/photos/avatar.svg',
                title: "Creative x"
            },
            {
                title: '',
                start: '2023-03-17',
                image_url: '/hrm/src/photos/avatar.svg',
                title: "Creative x"
            },
            {
                title: '',
                start: '2023-03-19',
                image_url: '/hrm/src/photos/avatar.svg',
                title: "Creative x"
            },
        ];

        // ------------ change data-bs-target with the same data-bs-target modal in top

        const setCalender = (event) => {
            let month = getMonthFromString(event.target.value.slice(0,3));
            let year = event.target.value.slice(4)

            let calendarEl = document.getElementById('calendar');
            let setCalander = new FullCalendar.Calendar(calendarEl, {
                initialDate: `${year}-${month.length === 1 ? `0${month}` : month}-01`,
                initialView: 'dayGridMonth',
                events,
                eventContent: function(arg) {
                    let arrayOfDomNodes = [];
                    let titleEvent = document.createElement('div');
                    // image event
                    let imgEventWrap = document.createElement('div')
                    if(arg.event.extendedProps.image_url) {
                        let imgEvent = `
                            <div class="tooltipS1 show" data-bs-toggle="offcanvas" data-bs-target="#id1" aria-controls="id1">
                                <div class="tooltip">${arg.event._def.title}</div>
                            </div>
                        `
                        imgEventWrap.classList = "fc-event-img"
                        imgEventWrap.innerHTML = imgEvent;
                    }
                    arrayOfDomNodes = [ titleEvent,imgEventWrap ]
                    return { domNodes: arrayOfDomNodes }
                },
            });  
            setCalander.render();
        }


        document.addEventListener('DOMContentLoaded', function() {
            let calendarEl = document.getElementById('calendar');
            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                initialDate: initialDate,
                events,
                eventContent: function(arg) {
                    let arrayOfDomNodes = [];
                    let titleEvent = document.createElement('div');
                    // image event
                    let imgEventWrap = document.createElement('div')
                    if(arg.event.extendedProps.image_url) {
                        let imgEvent = `
                            <div class="tooltipS1 show" data-bs-toggle="offcanvas" data-bs-target="#id1" aria-controls="id1">
                                <div class="tooltip">${arg.event._def.title}</div>
                            </div>
                        `
                        imgEventWrap.classList = "fc-event-img"
                        imgEventWrap.innerHTML = imgEvent;
                    }
                    arrayOfDomNodes = [ titleEvent,imgEventWrap ]
                    return { domNodes: arrayOfDomNodes }
                },
            });

            calendar.render();
        });
    </script>


    <script>
        function getMonthFromString(monthStr){
            let getMonth = new Date(monthStr+'-1-01').getMonth()+1

            return getMonth.toString()
        }

        flatpickr(".datePickerMonth2", {
            plugins: [
                new monthSelectPlugin({
                    shorthand: true, //defaults to false
                    dateFormat: "M Y", //defaults to "F Y"
                    altFormat: "F Y", //defaults to "F Y"
                }),
            ],
        });
    </script>

</body>

</html>