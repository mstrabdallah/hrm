<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Document library</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/flatpickr@latest/dist/plugins/monthSelect/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../styles/all.css" />
    <link rel="stylesheet" href="../../styles/global.css" />
    <link rel="stylesheet" href="../../styles/sections.css" />

    <!--  -->
    <link rel="stylesheet" href="../../styles/document-library.css" />
</head>

<body class='layout'>
    <div class="app">

        <?php include '../../layout/nav.php'; ?>

        <div class="containerS1 ">
            <?php include '../../layout/header.php'; ?>


            <div class="documentLibraryPage">

                <div class="pageS1">

                    <div class='sectionS2'>
                        <div class="head withBorder flex align between">
                            <h3 class='small'>All Folders</h3>
                            <div class='flex align gap-3'>
                                <a href="/hrm/pages/document-library/add-folder.php">
                                    <button class='buttonS1 primary'>
                                        <svg width="21" height="18" viewBox="0 0 21 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M2.58105 9C2.58105 8.68934 2.86993 8.4375 3.22628 8.4375H17.4211C17.7775 8.4375 18.0663 8.68934 18.0663 9C18.0663 9.31066 17.7775 9.5625 17.4211 9.5625H3.22628C2.86993 9.5625 2.58105 9.31066 2.58105 9Z" fill="white" />
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.3237 2.25C10.68 2.25 10.9689 2.50184 10.9689 2.8125V15.1875C10.9689 15.4982 10.68 15.75 10.3237 15.75C9.96736 15.75 9.67848 15.4982 9.67848 15.1875V2.8125C9.67848 2.50184 9.96736 2.25 10.3237 2.25Z" fill="white" />
                                        </svg>
                                        Add New
                                    </button>
                                </a>
                            </div>
                        </div>

                        <div class="searchWithDate ">
                            <div class="inputS1">
                                <input type="text" placeholder="Search....">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 20.75C5.62 20.75 1.25 16.38 1.25 11C1.25 5.62 5.62 1.25 11 1.25C11.41 1.25 11.75 1.59 11.75 2C11.75 2.41 11.41 2.75 11 2.75C6.45 2.75 2.75 6.45 2.75 11C2.75 15.55 6.45 19.25 11 19.25C15.55 19.25 19.25 15.55 19.25 11C19.25 10.59 19.59 10.25 20 10.25C20.41 10.25 20.75 10.59 20.75 11C20.75 16.38 16.38 20.75 11 20.75Z" fill="#D9D9D9"></path>
                                    <path d="M20 5.75H14C13.59 5.75 13.25 5.41 13.25 5C13.25 4.59 13.59 4.25 14 4.25H20C20.41 4.25 20.75 4.59 20.75 5C20.75 5.41 20.41 5.75 20 5.75Z" fill="#D9D9D9"></path>
                                    <path d="M17 8.75H14C13.59 8.75 13.25 8.41 13.25 8C13.25 7.59 13.59 7.25 14 7.25H17C17.41 7.25 17.75 7.59 17.75 8C17.75 8.41 17.41 8.75 17 8.75Z" fill="#D9D9D9"></path>
                                    <path d="M20.1601 22.79C20.0801 22.79 20.0001 22.78 19.9301 22.77C19.4601 22.71 18.6101 22.39 18.1301 20.96C17.8801 20.21 17.9701 19.46 18.3801 18.89C18.7901 18.32 19.4801 18 20.2701 18C21.2901 18 22.0901 18.39 22.4501 19.08C22.8101 19.77 22.7101 20.65 22.1401 21.5C21.4301 22.57 20.6601 22.79 20.1601 22.79ZM19.5601 20.49C19.7301 21.01 19.9701 21.27 20.1301 21.29C20.2901 21.31 20.5901 21.12 20.9001 20.67C21.1901 20.24 21.2101 19.93 21.1401 19.79C21.0701 19.65 20.7901 19.5 20.2701 19.5C19.9601 19.5 19.7301 19.6 19.6001 19.77C19.4801 19.94 19.4601 20.2 19.5601 20.49Z" fill="#D9D9D9"></path>
                                </svg>
                            </div>
                            <div class='datePickerContainer'>
                                <div class='datePicker'>
                                    <h3>Start date</h3>
                                    <div class="inputS1">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="daterange" class="datePickerBasic" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="datePicker">
                                    <h3>End date</h3>
                                    <div class="inputS1">
                                        <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                        <input style="width: 225px;" type="text" value="" placeholder="Set The Time" name="daterange" class="datePickerBasic" autocomplete="off" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tableS1 scroll trPointer">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Folder N...</th>
                                        <th>Name</th>
                                        <th>Documents N..,</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $colors = array(1, 2, 3, 4);

                                    foreach ($colors as $value) {
                                        echo ' 
                                                <tr data-row-key="' . $value . '" class="ant-table-row ant-table-row-level-0" >
                                                
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        01
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td  class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        UI/UX Design
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        05
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                    <td class="tooltipS1" data-bs-toggle="offcanvas" data-bs-target="#id' . $value . '" aria-controls="id' . $value . '">
                                                        01/02/2023 
                                                        <div class="tooltip">View Details</div>
                                                    </td>
                                                </tr>
    
                                                <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="id' . $value . '" aria-labelledby="id1Label">
                                                        <div class=" drawerS1">
                                                            <div class="head_ flex align between">
                                                                <div class="flex align gap-25">
                                                                    <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z" fill="black"/>
                                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z" fill="black"/>
                                                                        </svg>
                                                                    </div>
                                                                    <h3>Folder Details</h3>
                                                                </div>
                                                                <div class="flex gap-15">
                                                                    <div  data-bs-toggle="offcanvas" data-bs-target="#edit' . $value . '" aria-controls="edit' . $value . '">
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
                                                                                <div class="name">Folder Name</div>
                                                                                <div class="des">UI/UX design</div>
                                                                            </div>
                                                                            <div class="cardS1 flex align">
                                                                                <div class="name">Date</div>
                                                                                <div class="des">001/02/2023</div>
                                                                            </div>
                                                                            <div class="cardS1 flex align">
                                                                                <div class="name">Documents n..</div>
                                                                                <div class="des">03</div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                            
                                                                </div>

                                                                <div class="sectionDDS1 section">
                                                                    <div data-bs-toggle="collapse" data-bs-target="#documentList" aria-expanded="true" aria-controls="documentList">
                                                                        <div class="ant-collapse">
                                                                            <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                                <div class="ant-collapse-expand-icon">
                                                                                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                        <g></g>
                                                                                        <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                                    </svg>
                                                                                </div>
                                                                                <span class="ant-collapse-header-text">Documents list</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="collapse show" id="documentList">
                                                                        <div class="ant-collapse ant-collapse-icon-position-start ant-collapse-borderless css-dev-only-do-not-override-ilhm5s">
                                                                            <div class="ant-collapse-item ant-collapse-item-active">
                                                                                <div class="ant-collapse-content ant-collapse-content-active">
                                                                                    <div class="ant-collapse-content-box">
                                                                                        
                                                                                        <div class="cards">
                                                                                            <div class="cardS1 filePreviewCard flex align">
                                                                                                <div class="name" style="width: 30%">Document File</div>
                                                                                                <div class="des" style="width: 70%">
                                                                                                    <div class="filePreview">
                                                                                                        <div class="icon">
                                                                                                            <img src="/hrm/src/icons/folder.svg" alt="" />
                                                                                                        </div>
                                                                                                        <div class="info">
                                                                                                            <h4>file attachment</h4>
                                                                                                            <p>127.15Kb</p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="cardS1 filePreviewCard flex align">
                                                                                                <div class="name" style="width: 30%">Document File</div>
                                                                                                <div class="des" style="width: 70%">
                                                                                                    <div class="filePreview">
                                                                                                        <div class="icon">
                                                                                                            <img src="/hrm/src/icons/folder.svg" alt="" />
                                                                                                        </div>
                                                                                                        <div class="info">
                                                                                                            <h4>file attachment</h4>
                                                                                                            <p>127.15Kb</p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>

                                                            </div>
    
                                                        </div>
    
                                                    </div>
                                                </div>

                                                <div style="width: 470px;" class="offcanvas offcanvas-end" tabindex="-1" id="edit' . $value . '" aria-labelledby="edit1Label">
                                                        <div class=" drawerS1">
                                                            <div class="head_ flex align between">
                                                                <div class="flex align gap-25">
                                                                    <div class="" data-bs-dismiss="offcanvas" aria-label="Close">
                                                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.29289 5.29289C6.68342 4.90237 7.31658 4.90237 7.70711 5.29289L17.7071 15.2929C18.0976 15.6834 18.0976 16.3166 17.7071 16.7071L7.70711 26.7071C7.31658 27.0976 6.68342 27.0976 6.29289 26.7071C5.90237 26.3166 5.90237 25.6834 6.29289 25.2929L15.5858 16L6.29289 6.70711C5.90237 6.31658 5.90237 5.68342 6.29289 5.29289Z" fill="black"/>
                                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M16.2929 5.29289C16.6834 4.90237 17.3166 4.90237 17.7071 5.29289L27.7071 15.2929C28.0976 15.6834 28.0976 16.3166 27.7071 16.7071L17.7071 26.7071C17.3166 27.0976 16.6834 27.0976 16.2929 26.7071C15.9024 26.3166 15.9024 25.6834 16.2929 25.2929L25.5858 16L16.2929 6.70711C15.9024 6.31658 15.9024 5.68342 16.2929 5.29289Z" fill="black"/>
                                                                        </svg>
                                                                    </div>
                                                                    <h3>Folder Details</h3>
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
                                                                                <div class="name mb-3">Folder Name </div>
                                                                                <div class="inputS1">
                                                                                    <input type="text" value="UI/UX design" placeholder="Set The Name" autocomplete="off">
                                                                                </div>
                                                                            </div>
                                                                            <div class="cardS1 my-4">
                                                                                <div class="name mb-3">Date </div>
                                                                                <div class="inputS1">
                                                                                    <img src="/hrm/src/icons/date.svg" class="iconImg" />
                                                                                    <input type="text" vlaue="001/02/2023"  placeholder="Set The Type" autocomplete="off"  name="daterange" class="datePickerBasic" >
                                                                                </div>
                                                                            </div>
                                                                            <div class="cardS1 my-4">
                                                                                <div class="name mb-3">Documents n.. </div>
                                                                                <div class="inputS1">
                                                                                    <input type="text" value="03"  placeholder="Set The Type" value="31H9GV1" autocomplete="off">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="sectionDDS1 section">
                                                                        <div data-bs-toggle="collapse" data-bs-target="#documentList" aria-expanded="true" aria-controls="documentList">
                                                                            <div class="ant-collapse">
                                                                                <div class="ant-collapse-header" aria-expanded="true" aria-disabled="false" role="button" tabindex="0">
                                                                                    <div class="ant-collapse-expand-icon">
                                                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" version="1.1" viewBox="0 0 17 17" class="ant-collapse-arrow" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                                                            <g></g>
                                                                                            <path d="M12.146 6.146l0.707 0.707-4.353 4.354-4.354-4.353 0.707-0.707 3.647 3.646 3.646-3.647zM17 8.5c0 4.687-3.813 8.5-8.5 8.5s-8.5-3.813-8.5-8.5 3.813-8.5 8.5-8.5 8.5 3.813 8.5 8.5zM16 8.5c0-4.136-3.364-7.5-7.5-7.5s-7.5 3.364-7.5 7.5 3.364 7.5 7.5 7.5 7.5-3.364 7.5-7.5z"></path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <span class="ant-collapse-header-text">Documents list</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="collapse show" id="documentList">
                                                                            <div class="ant-collapse-content-box">
                                                                                <div class="cards">
                                                                                    <div class="cardS1 filePreviewCard mb-4">
                                                                                        <div class="name mb-3">Document File</div>
                                                                                        <div class="des" style="width: 100%">
                                                                                            <div class="filePreview">
                                                                                                <div class="icon">
                                                                                                    <img src="/hrm/src/icons/folder.svg" alt="" />
                                                                                                </div>
                                                                                                <div class="info flex align between">
                                                                                                    <div>
                                                                                                        <h4>file attachment</h4>
                                                                                                        <p>127.15Kb</p>
                                                                                                    </div>
                                                                                                    <div class="flex align gap-3">
                                                                                                        <img src="/hrm/src/icons/view.svg" class="iconImg" />
                                                                                                        <img src="/hrm/src/icons/all/delete.svg" class="iconImg" />
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="cardS1 filePreviewCard mb-4">
                                                                                        <div class="name mb-3">Document File</div>
                                                                                        <div class="des" style="width: 100%">
                                                                                            <div class="filePreview">
                                                                                                <div class="icon">
                                                                                                    <img src="/hrm/src/icons/folder.svg" alt="" />
                                                                                                </div>
                                                                                                <div class="info flex align between">
                                                                                                    <div>
                                                                                                        <h4>file attachment</h4>
                                                                                                        <p>127.15Kb</p>
                                                                                                    </div>
                                                                                                    <div class="flex align gap-3">
                                                                                                        <img src="/hrm/src/icons/view.svg" class="iconImg" />
                                                                                                        <img src="/hrm/src/icons/all/delete.svg" class="iconImg" />
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="uploadFileBox" id="folderUpload' . $value . '" >
                                                                                        <div class="uploadFileBoxContent flex align gap-3">
                                                                                            <div class="uploadInput">
                                                                                                <img src="/hrm/src/icons/upload.svg" alt="" />
                                                                                                <input type="file"  onchange="onUploadFilePreviewCard(this,\'folderUpload' . $value . '\');"/>
                                                                                            </div>
                                                                                            <div class="title">Upload File</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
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
                                                </div>
    
    
    
                                            ';
                                    }
                                    ?>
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


    <script>
        $(function() {
            $('input[name="daterange"]').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,

                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                },


                maxYear: parseInt(moment().format('YYYY'), 10)
            }, function(start, end, label) {

            });

            $('input[name="daterange"]').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            });

            $('input[name="daterange"]').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        });
    </script>

</body>

</html>