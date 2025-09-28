<?php

$page_title = "Adicinar Imagem";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- component -->
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/head-settings.php') ?>      
</head>
<body class="w-screen h-screen bg-amber-100">
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/sidebar.php') ?>      

    <div class="w-[80%] h-full absolute left-[20%] p-2">
        <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/header.php') ?>      

        <main class="rounded-lg bg-amber-300 overflow-hidden">
            <div class="flex justify-center items-center">
                <?php include($_SERVER['DOCUMENT_ROOT'] . '/esteganografia/views/partials/add-image-form.php') ?>      
            </div>
        </main>
    </div>
</body>
<script src="../assets/js/api/createFile.js">
</script>

</html>
