<?php
require_once './helpers/functions.php';
$data = require 'info.php';
?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Asap:ital,wdth,wght@0,101.2,100..900;1,101.2,100..900&family=Inconsolata:wght@200..900&family=Maven+Pro:wght@400..900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'red': '#E3646E',
                        'purple': '#BB72E9',
                        'blue': '#3996DB',
                        'green': '#82BC4F',
                        'yellow': '#EABD5F',
                        'gray-100': '#0D0E11',
                        'gray-200': '#16181D',
                        'gray-300': '#292C34',
                        'gray-400': '#878EA1',
                        'gray-500': '#C0C4CE',
                        'gray-600': '#E2E4E9',
                    },
                    fontFamily: {
                        heading: ['Asap'],
                        subtitle: ['Inconsolata'],
                        tag: ['Inconsolata'],
                        text: ['Maven Pro'],
                    },
                    backgroundImage: {
                        'header-bg': "url('/assets/img/bg_header.png')",
                        'footer-bg': "url('/assets/img/bg_footer.png')",
                    },
                }
            }
        }
    </script>

    <title>Meu Portifólio</title>

</head>

<body class="bg-gray-200">

    <header class="bg-header-bg bg-cover bg-center w-full h-[682px] flex items-center justify-between">
        <div class="mx-auto max-w-screen-lg h-auto flex flex-col items-center space-y-20">

            <div class="flex flex-col items-center space-y-14 h-auto px-4 md:px-[180px]">

                <div class="flex items-center justify-center h-20 w-20 md:h-24 md:w-24 border border-red rounded-full">
                    <img class="h-18 w-18 md:h-22 md:w-22 bg-cover bg-center rounded-full" src="./assets/img/avatar.jpg" alt="Imagem Avatar">
                </div>

                <div class="space-y-5">
                    <div class="flex flex-col items-center justify-center">
                        <span class="font-subtitle font-bold text-lg md:text-xl text-gray-500">
                            <?= $data['title'] ?>
                        </span>
                        <span class="font-heading font-bold text-[56px] text-gray-600">
                            <?= $data['highlighted'] ?>
                        </span>
                    </div>
                    <div class="font-text text-sm text-gray-400 text-center px-2 md:px-0">
                        <?= $data['skills'] ?>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-3">
                <?php foreach ($data['tags'] as $tag): ?>
                    <span class="w-auto h-auto px-3 py-1 text-gray-200 text-tag text-[16px] font-bold rounded-full" style="background-color: <?= $tag['color'] ?>;">
                        <?= $tag['stack'] ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </header>


    <footer class="w-full h-[787px] bg-footer-bg bg-cover bg-center flex flex-col items-center mx-30 pt-32 mb-50 gap-12">

        <div class="flex flex-col items-center gap-2">
            <span class="text-purple font-subtitle text-[20px]">Contato</span>
            <span class="text-gray-600 font-heading font-bold text-[24px]">Gostou do meu trabalho?</span>
            <p class="text-gray-500 text-[16px] font-text">Entre em contato ou acompanhe minhas redes sociais!</p>
        </div>

        <main class="w-full py-16 flex flex-col items-center px-4 md:px-20 pb-36">

            <div class="w-full text-center">
                <span class="text-red font-subtitle">Meu trabalho</span>
                <h2 class="text-gray-600 text-xl font-heading font-bold">Veja os projetos em destaque</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">
                <?php
                foreach ($data['projects'] as $project):
                ?>
                    <div class="w-full bg-gray-300 rounded-[12px] flex flex-row gap-4 p-4 outline-0 hover:outline hover:outline-1 hover:outline-gray-400 transition">
                        <img class="w-[224px] h-[156px] rounded-[8px]" src="<?= htmlspecialchars($project['image']) ?>" alt="Imagem <?= htmlspecialchars($project['title']) ?>">
                        <div class="flex flex-col justify-between w-full space-y-2 px-1 py-2">

                            <div class="space-y-2">
                                <span class="font-heading font-bold text-sm text-gray-600"><?= htmlspecialchars($project['title']) ?></span>
                                <p class="font-text text-sm text-gray-500"><?= htmlspecialchars($project['description']) ?></p>
                            </div>

                            <div class="flex flex-wrap w-full gap-2">
                                <?php foreach ($project['tags'] as $tags): ?>
                                    <span class="w-auto h-auto px-2 py-1 text-gray-200 text-tag text-[12px] font-bold rounded-full" style="background-color: <?= $tags['color'] ?>;">
                                        <?= htmlspecialchars($tags['stack']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </main>


        <div class="w-[400px] flex flex-col gap-4">

            <?php foreach ($data['contacts'] as $contact): ?>
                <div class="bg-gray-300 rounded-[8px] w-full flex items-center justify-between px-5 py-5 gap-3 outline-0 hover:outline hover:outline-1 hover:outline-blue transition group">
                    <span class="text-gray-400 text-[28px] group-hover:text-blue"><i class="<?= htmlspecialchars($contact['logo']) ?>"></i></span>
                    <span class="flex-1 font-text text-[16px] text-gray-500 font-medium"><?= htmlspecialchars($contact['name']) ?></span>
                    <span class="text-blue text-[20px]"><i class="ph ph-arrow-up-right"></i></span>
                </div>
            <?php endforeach; ?>

        </div>
    </footer>

</body>

</html>