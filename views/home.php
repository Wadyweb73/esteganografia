<?php

$page_title = "Home";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
    <!-- component -->
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/head-settings.php') ?>      
</head>
<body class="w-screen h-screen bg-amber-100">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/sidebar.php') ?>      

    <div class="w-[80%] h-full absolute left-[20%] border border-black p-2">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/header.php') ?>      

        <main class="rounded-lg border bg-amber-300">
            <div class="flex justify-center items-center p-5">
                <h1 class="font-bold text-4xl text-red-500 text-center">Welcome! <br> Hide Your Private Things Here!</h1>   
            </div>
        </main>
    </div>
</body>
</html>
