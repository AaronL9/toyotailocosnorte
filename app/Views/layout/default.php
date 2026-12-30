<?php

use App\Libraries\Vite;

$vite = new Vite();
$tags = $vite->tags(
    "main.ts",
)
?>

<!DOCTYPE html>
<html lang="en" data-page="<?= isset($page) ? $page : "" ?>">

<head>
    <meta charset="UTF-8">
    <title>Toyota Ilocos Norte</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <base href="<?= base_url() ?>">
    <?= $tags->css ?>
</head>

<body class="flex flex-col min-h-screen">
    <?= $this->include('data-privacy') ?>

    <header id="header"
        class="sticky inset-x-0 top-0 z-50 border-b border-gray-200 bg-white text-black shadow-none transition-colors duration-300">
        <nav class="mx-auto flex flex-wrap items-center justify-between max-w-7xl px-6 py-4">

            <!-- Logo -->
            <a href="/" class="shrink-0" aria-label="Home">
                <img id="header-logo" class="w-50 h-auto" src="/static/toyota-ilocos-norte-logo.jpeg" alt="Logo" />
            </a>

            <!-- Mobile toggle and schedule button -->
            <div class="sm:order-3 flex items-center gap-x-2">
                <button type="button"
                    class="sm:hidden hs-collapse-toggle relative size-9 inline-flex items-center justify-center text-current"
                    id="hs-navbar-alignment-collapse" aria-expanded="false" aria-controls="hs-navbar-alignment"
                    aria-label="Toggle navigation" data-hs-collapse="#hs-navbar-alignment">
                    <svg class="hs-collapse-open:hidden shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" x2="21" y1="6" y2="6" />
                        <line x1="3" x2="21" y1="12" y2="12" />
                        <line x1="3" x2="21" y1="18" y2="18" />
                    </svg>

                    <svg class="hs-collapse-open:block hidden shrink-0 size-4" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>

                <a href="/schedule"
                    class="inline-flex h-10 items-center justify-center whitespace-nowrap rounded-none border border-red-600 bg-red-600 px-3 text-sm font-semibold text-white">
                    Schedule Now
                </a>
            </div>

            <!-- Right-aligned navigation -->
            <div id="hs-navbar-alignment"
                class="hs-collapse hidden basis-full grow overflow-hidden transition-all duration-300 sm:order-2 sm:ms-auto sm:me-6 sm:block sm:basis-auto sm:grow-0"
                aria-labelledby="hs-navbar-alignment-collapse">
                <div class="mt-5 flex flex-col gap-5 sm:mt-0 sm:flex-row sm:items-center sm:ps-5">
                    <?php
                    $links = [
                        "Home" => "/",
                        "Showroom" => "/showroom",
                        "About us" => "/about-us",
                        "Contact us" => "/contact",
                        "CSR" => "/csr"
                    ];
                    ?>

                    <?php foreach ($links as $key => $value): ?>
                        <?php $isActive = url_is($value); ?>

                        <a class="<?= $isActive ? 'underline decoration-red-600 ' : '' ?>text-current font-medium whitespace-nowrap hover:underline hover:decoration-red-600 underline-offset-2"
                            href="<?= $value ?>">
                            <?= $key ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </nav>
    </header>

    <main>
        <?= $this->renderSection("mainContent") ?>
    </main>

    <!-- FOOTER -->
    <footer class="mt-auto border-t-4 bg-black text-white">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid grid-cols-2 gap-x-8 gap-y-10 py-12 md:grid-cols-3 lg:grid-cols-12">

                <!-- Brand -->
                <div class="col-span-2 md:col-span-3 lg:col-span-4">
                    <a href="/" class="inline-block" aria-label="Home">
                        <img src="/static/toyota-ilocosnorte-white.png" class="-my-4 -ml-4 h-20 w-auto max-w-none" alt="Toyota Ilocos Norte" />
                    </a>
                    <p class="mt-4 text-sm text-gray-300">Ilocos Norte, 2900</p>
                </div>

                <!-- Quick links -->
                <div class="lg:col-span-2">
                    <h2 class="mb-4 text-sm font-semibold text-white">Quick Links</h2>
                    <ul class="space-y-2.5 text-sm">
                        <?php foreach ($links as $label => $url): ?>
                            <li>
                                <a href="<?= $url ?>" class="text-gray-300 hover:text-white hover:underline underline-offset-4"><?= $label ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Office hours -->
                <div class="lg:col-span-3">
                    <h2 class="mb-4 text-sm font-semibold text-white">Office Hours</h2>
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-gray-400">Monday – Saturday</dt>
                            <dd class="mt-1 text-gray-200">8:00 AM – 5:00 PM</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400">Sunday</dt>
                            <dd class="mt-1 text-gray-200">Closed</dd>
                        </div>
                    </dl>
                </div>

                <!-- Data privacy -->
                <div class="col-span-2 md:col-span-1 lg:col-span-3">
                    <h2 class="mb-4 text-sm font-semibold text-white">Data Privacy</h2>
                    <div class="flex items-start gap-4">
                        <img class="h-36 w-auto shrink-0" src="/static/CORSeal-trimmed.png"
                            alt="National Privacy Commission DPO/DPS registration seal" />
                        <div class="text-sm">
                            <p class="text-gray-300">Registered with the National Privacy Commission</p>
                            <a href="/privacy-policy"
                                class="mt-3 inline-block text-white underline decoration-red-600 underline-offset-4 hover:decoration-white">Privacy Policy</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-2 border-t border-white/15 py-6 text-xs text-gray-400 md:flex-row md:justify-between">
                <p>© 2026 Toyota Ilocos Norte. All rights reserved.</p>
                <p>Made with passion and commitment by BStech Solutions</p>
            </div>
        </div>
    </footer>

    <?= $tags->js ?>
</body>

</html>