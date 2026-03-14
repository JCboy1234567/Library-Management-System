
<?php
    session_start();

    if(!isset($_SESSION['admin'])){
        header("Location: form.php");

        exit();
    }

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System | Admin</title>
    <link rel="stylesheet" href="styles/admin.css">
</head>

<body>
    <header>
        <div class="logo">Library Management System</div>

        <div class="user">
            <img src="icons/face-icon.svg" alt="">
            Welcome <b>Admin!</b>
        </div>

        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <nav id="nav-menu">
            <ul>
                <li>
                    <a href="#" class="align">
                        <img src="icons/home-icons.svg" alt="">
                        Home
                    </a>
                </li>
                <li>
                    <a href="#" class="align">
                        <img src="icons/dashboard-icon.svg" alt="">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="#" class="align">
                        <img src="icons/list-icon.svg" alt="">
                        List Borrowed
                    </a>
                </li>
                <li>
                    <a href="#" class="align">
                        <img src="icons/face-icon.svg" alt="">
                        List New Book
                    </a>
                </li>
            </ul>
        </nav>
        <div class="logout">
            <a href="logout.php">Log Out</a>
        </div>
    </header>
    <section>
        <div class="header-section">
            <p>Make it Organize!</p>
            <div class="button">
                <a href="">Available Books</a>
            </div>
        </div>
        <div class="dashboard">
            <div class="cards card1">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
                    <path d="M216-720h528l-34-40H250l-34 40Zm184 270 80-40 80 40v-190H400v190ZM200-120q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v139q-21 0-41.5 3T760-545v-95H640v205l-77 77-83-42-160 80v-320H200v440h280v80H200Zm440-520h120-120Zm-440 0h363-363Zm360 520v-123l221-220q9-9 20-13t22-4q12 0 23 4.5t20 13.5l37 37q8 9 12.5 20t4.5 22q0 11-4 22.5T903-340L683-120H560Zm300-263-37-37 37 37ZM620-180h38l121-122-18-19-19-18-122 121v38Zm141-141-19-18 37 37-18-19Z" />
                </svg>
                <br>
                <p>Total Books</p>
                <p>90%</p>

            </div>
            <div class="cards card1">


                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
                    <path d="M640-640h120-120Zm-440 0h338-18 14-334Zm16-80h528l-34-40H250l-34 40Zm184 270 80-40 80 40v-190H400v190Zm182 330H200q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v196q-19-7-39-11t-41-4v-122H640v153q-35 20-61 49.5T538-371l-58-29-160 80v-320H200v440h334q8 23 20 43t28 37Zm138 0v-120H600v-80h120v-120h80v120h120v80H800v120h-80Z" />
                </svg>
                <br>
                <p>Newly Borrower</p>
                <p>40%</p>

            </div>
            <div class="cards card1">

                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000">
                    <path d="M200-640v440h560v-440H640v320l-160-80-160 80v-320H200Zm0 520q-33 0-56.5-23.5T120-200v-499q0-14 4.5-27t13.5-24l50-61q11-14 27.5-21.5T250-840h460q18 0 34.5 7.5T772-811l50 61q9 11 13.5 24t4.5 27v499q0 33-23.5 56.5T760-120H200Zm16-600h528l-34-40H250l-34 40Zm184 80v190l80-40 80 40v-190H400Zm-200 0h560-560Z" />
                </svg>
                <br>
                <p>All Student</p>
                <p>100%</p>

            </div>
        </div>
        <table>
            <th colspan="5" class="radius" >
                Student Information
            </th>
            <tr>
                <th style="font-size: 1rem;">Name</th>
                <th style="font-size: 1rem;">ID No.</th>
                <th style="font-size: 1rem;">Course</th>
                <th style="font-size: 1rem;">Borrowed Book</th>
                <th style="font-size: 1rem;">Action</th>
            </tr>
            <tr>
                <td>Jessie Gamulo</td>
                <td>096387820</td>
                <td>BSIT</td>
                <td>Programming Book</td>
                <td>
                    <div class="button-td">
                        <a href="">Returned</a>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Jessie Gamulo</td>
                <td>096387820</td>
                <td>BSIT</td>
                <td>Programming Book</td>
                <td>
                    <div class="button-td">
                        <a href="">Returned</a>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Jessie Gamulo</td>
                <td>096387820</td>
                <td>BSIT</td>
                <td>Programming Book</td>
                <td>
                    <div class="button-td">
                        <a href="">Returned</a>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Jessie Gamulo</td>
                <td>096387820</td>
                <td>BSIT</td>
                <td>Programming Book</td>
                <td>
                    <div class="button-td">
                        <a href="">Returned</a>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Jessie Gamulo</td>
                <td>096387820</td>
                <td>BSIT</td>
                <td>Programming Book</td>
                <td>
                    <div class="button-td">
                        <a href="">Returned</a>
                    </div>
                </td>
            </tr>
        </table>
    </section>
</body>
<script src="javascript.js"></script>

</html>

