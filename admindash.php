<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMINISTRATOR</title>
</head>

<body>
    <style>
        * {
            margin: 0;
            padding: 0;

        }

        .hai {
            width: 100%;
            background: linear-gradient(135deg, rgba(10, 10, 10, 0.8) 0%, rgba(26, 26, 46, 0.8) 100%), url("../images/carbg2.jpg");
            background-position: center;
            background-size: cover;
            min-height: 100vh;
            animation: infiniteScrollBg 50s linear infinite;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .main {
            width: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0)50%, rgba(0, 0, 0, 0)50%);
            background-position: center;
            background-size: cover;
            /* height: 100vh; */
            animation: infiniteScrollBg 50s linear infinite;
        }

        .navbar {
            max-width: 1400px;
            height: 75px;
            margin: 0 auto 30px auto;
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(15px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            width: 100%;
            box-sizing: border-box;
        }

        .icon {
            width: 200px;
            height: 70px;
        }

        .logo {
            color: #00d4ff;
            font-size: 35px;
            font-family: Arial;
            padding-left: 20px;
            padding-top: 10px;
            text-shadow: 0 0 10px #00d4ff;

        }

        .menu {
            flex: 1;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        ul {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 30px;
        }

        ul li {
            font-size: 14px;
        }

        ul li a {
            text-decoration: none;
            color: #ffffff;
            font-family: Arial;
            font-weight: bold;
            transition: 0.4s ease-in-out;

        }

        ul li a:hover {
            color: #00d4ff;
            text-shadow: 0 0 10px #00d4ff;
        }

        .content-table {
            border-collapse: collapse;
            font-size: 0.9em;
            border-radius: 5px 5px 0 0;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
            margin: 25px auto 0 auto;
            width: 90%;
            max-width: 900px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .content-table thead tr {
            background-color: #00d4ff;
            color: #000000;
            text-align: left;
        }

        .content-table th,
        .content-table td {
            padding: 12px 15px;


        }

        .content-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .content-table tbody tr:nth-of-type(even) {
            background-color: rgba(255, 255, 255, 0.05);

        }

        .content-table tbody tr:last-of-type {
            border-bottom: 2px solid #00d4ff;
        }

        .content-table thead .active-row {
            font-weight: bold;
            color: #00d4ff;
        }


        .header {
            margin-top: 0;
            text-align: center;
            color: #00d4ff;
            text-shadow: 0 0 10px #00d4ff;
            font-size: 32px;
            margin-bottom: 30px;
        }

        .content-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }


        .nn {
            width: 100px;
            background: #00d4ff;
            border: none;
            height: 40px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            color: #000000;
            transition: 0.4s ease;
            font-weight: bold;
        }

        .nn:hover {
            box-shadow: 0 0 20px #00d4ff;
        }


        .nn a {
            text-decoration: none;
            color: #000000;
            font-weight: bold;

        }
    </style>

    <?php

    require_once('connection.php');
    $query = "select *from feedback";
    $queryy = mysqli_query($con, $query);
    $num = mysqli_num_rows($queryy);


    ?>
    <div class="hai">
        <div class="navbar">
            <div class="icon">
                <h2 class="logo">Cars Today</h2>
            </div>
            <div class="menu">
                <ul>
                    <li><a href="adminvehicle.php">VEHICLE MANAGEMENT</a></li>
                    <li><a href="adminusers.php">USERS</a></li>
                    <li><a href="admindash.php">FEEDBACKS</a></li>

                    <li><a href="adminbook.php">BOOKING REQUEST</a></li>
                    <li> <button class="nn"><a href="index.php">LOGOUT</a></button></li>
                </ul>
            </div>


        </div>
        <div class="content-wrapper">
            <h1 class="header">FEEDBACKS</h1>
            <table class="content-table">
                        <thead>
                            <tr>
                                <th>FEEDBACK_ID</th>
                                <th>EMAIL</th>
                                <th>COMMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php


                            while ($res = mysqli_fetch_array($queryy)) {


                            ?>
                                <tr class="active-row">
                                    <td><?php echo $res['FED_ID']; ?></td>
                                    <td><?php echo $res['EMAIL']; ?></td>
                                    <td><?php echo $res['COMMENT']; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
        </div>
    </div>
</body>

</html>