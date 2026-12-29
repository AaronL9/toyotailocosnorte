<?= $this->extend("layout/default"); ?>
<?= $this->section("mainContent"); ?>
<?php
$variantData = array_map(static fn($row) => [
    'id' => (int) $row->variant_no,
    'model' => $row->variant_model,
    'image' => 'uploads/img/variants/' . $row->variant_filename,
    'showPrice' => (bool) $row->variant_isshowprice,
    'price' => $row->variant_isshowprice ? number_format((float) $row->variant_price) : '',
    'priceMonth' => $row->variant_isshowprice ? number_format((float) $row->variant_price_month) : '',
    'colors' => array_map(static fn($asset) => [
        'name' => $asset['color_title'],
        'hex' => $asset['color_hex_value'],
        'image' => 'uploads/img/variants/' . $asset['variant_filename'],
    ], $row->assets),
], $variants);
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>

<section class="relative bg-black text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <h1 class="text-4xl md:text-5xl font-bold mt-4 mb-4"><?= $cc->vehicle_title ?></h1>
    </div>
</section>

<div x-data='vehiclePage(<?= json_encode($variantData, $jsonFlags) ?>, <?= (int) $cc->variant_no ?>)'>
    <!-- Main Layout -->
    <main id="vehicle-overview" class="scroll-mt-20 flex-1 max-w-7xl mx-auto px-6 md:px-8 py-16 md:py-20">
        <div x-data="variantViewer(findVariant(selectedId))"
            @variant-selected.window="show($event.detail.variant, $event.detail.colorIndex)"
            class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start lg:items-center">
            <!-- Left: Vehicle Image -->
            <div class="w-full flex justify-center">
                <div class="w-full max-w-4xl aspect-21/9 lg:aspect-video flex justify-center items-center">
                    <img @load="isLoading = false" @error="$el.src.endsWith('no-vehicle.webp') ? isLoading = false : $el.src = 'static/no-vehicle.webp'" x-cloak x-show="!isLoading" :src="image"
                        :alt="`<?= esc($cc->vehicle_title, 'attr') ?> ${variant.model} ${colorName}`"
                        class="w-full h-full object-contain" />
                    <div x-show="isLoading"
                        class="m-auto animate-spin inline-block size-8 border-3 border-current border-t-transparent rounded-[999px] text-primary"
                        role="status" aria-label="loading">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>

            <!-- Right: Product Info -->
            <div class="space-y-6 max-w-md mx-auto text-center lg:text-left lg:mx-0">
                <!-- Color Selector -->
                <div>
                    <p class="text-xs tracking-widest text-gray-500 mb-3">
                        EXPLORE COLORS*
                    </p>
                    <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                        <template x-for="(color, index) in variant.colors" :key="color.image">
                            <button type="button" @click="pickColor(index)" :title="color.name" :aria-label="color.name"
                                :aria-pressed="index === colorIndex" :style="{ backgroundColor: color.hex }"
                                :class="index === colorIndex ? 'scale-125 ring-1 ring-gray-400 ring-offset-2' : 'hover:scale-110'"
                                class="size-8 cursor-pointer rounded-full border border-gray-300 transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2"></button>
                        </template>
                    </div>
                    <!-- Selected color name: re-created on every change so the animation replays -->
                    <div class="mt-3 min-h-5 text-sm font-medium text-gray-800" aria-live="polite">
                        <template x-for="name in [colorName]" :key="`${variant.id}-${colorIndex}`">
                            <p x-text="name" class="motion-safe:animate-[color-name-in_0.3s_ease-out]"></p>
                        </template>
                    </div>
                </div>

                <!-- Vehicle Name -->
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">
                        <?= $cc->vehicle_title ?>
                    </h1>
                    <p class="text-sm text-gray-500 mt-1" x-text="variant.model"><?= esc($cc->variant_model) ?></p>
                </div>

                <!-- Pricing -->
                <div class="space-y-1" x-show="variant.showPrice" x-cloak>
                    <p class="text-xs tracking-widest text-gray-500">STARTS AT</p>
                    <p class="text-3xl font-semibold">
                        PHP <span x-text="variant.price"></span><span class="text-sm font-normal">*</span>
                        <span class="text-sm text-gray-500">MSRP</span>
                    </p>
                    <p class="text-sm text-gray-600">PHP <span x-text="variant.priceMonth"></span>* / mo</p>
                </div>

                <!-- Disclaimer -->
                <div class="text-xs text-gray-400 leading-relaxed">
                    <p class="mt-2">
                        * Vehicle image shown may not reflect actual unit.
                    </p>
                </div>

                <!-- CTA -->
                <div>
                    <a href="<?= url_title($cc->vehicle_title, '-', true) ?>/#vehicle-contact-form"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-red-600 hover:underline">
                        Inquire Now
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <span class="flex items-center">
        <span class="h-px flex-1 bg-linear-to-r from-transparent to-gray-300"></span>

        <span class="h-px flex-1 bg-linear-to-l from-transparent to-gray-300"></span>
    </span>
    <section class="max-w-7xl mx-auto px-6 md:px-8 py-20">
        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-semibold tracking-tight">
                Choose your <?= $cc->vehicle_title ?> variant
            </h2>
            <p class="text-gray-600 mt-4">
                Browse full specifications per variant and find the <?= $cc->vehicle_title ?> that fits
                your lifestyle.
            </p>
        </div>

        <!-- Variant Carousel -->
        <div x-data="variantSlider()" role="region" aria-roledescription="carousel" aria-label="Variants">
            <div x-ref="track" @scroll.debounce.50ms="update()"
                class="relative flex snap-x snap-mandatory justify-center-safe gap-6 overflow-x-auto pb-1 motion-safe:scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <!-- Card -->
                <?php foreach ($variants as $row): ?>
                    <div x-data="variantViewer(findVariant(<?= (int) $row->variant_no ?>))"
                        :class="selectedId === variant.id ? 'border-red-600' : 'border-gray-200'"
                        class="flex w-full shrink-0 snap-start flex-col gap-4 rounded-xl border p-4 transition-colors duration-300 sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4.5rem)/4)]">
                        <div @click="selectVariant(variant, colorIndex)"
                            @keydown.enter="selectVariant(variant, colorIndex)" @keydown.space.prevent="selectVariant(variant, colorIndex)"
                            role="button" tabindex="0" :aria-label="`Show ${variant.model} at the top`"
                            :aria-pressed="selectedId === variant.id"
                            class="w-full max-w-4xl aspect-21/9 lg:aspect-video flex cursor-pointer justify-center items-center">
                            <img @load="isLoading = false" @error="$el.src.endsWith('no-vehicle.webp') ? isLoading = false : $el.src = 'static/no-vehicle.webp'" x-cloak x-show="!isLoading" :src="image"
                                :alt="`<?= esc($cc->vehicle_title, 'attr') ?> ${variant.model} ${colorName}`"
                                class="w-full h-full object-contain" />
                            <div x-show="isLoading"
                                class="m-auto animate-spin inline-block size-8 border-3 border-current border-t-transparent rounded-[999px] text-primary"
                                role="status" aria-label="loading">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap justify-center items-center lg:justify-start gap-3">
                            <span class="text-xs text-primary-700">Available in</span>
                            <template x-for="(color, index) in variant.colors" :key="color.image">
                                <button type="button" @click="pickColor(index)" :title="color.name" :aria-label="color.name"
                                    :aria-pressed="index === colorIndex" :style="{ backgroundColor: color.hex }"
                                    :class="index === colorIndex ? 'scale-125 ring-1 ring-gray-400 ring-offset-2' : 'hover:scale-110'"
                                    class="size-5 cursor-pointer rounded-full border border-gray-300 transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-2"></button>
                            </template>
                        </div>

                        <div>
                            <h4 class="font-bold text-xl"><?= $row->variant_model ?></h4>
                            <?php if ($row->variant_isshowprice): ?>
                                <!-- Price -->
                                <p class="text-md text-gray-600">PHP <?= number_format($row->variant_price, 0) ?> MSRP</p>
                                <p class="text-md text-gray-500">PHP <?= number_format($row->variant_price_month, 0) ?> / mo</p>
                            <?php endif; ?>
                        </div>

                        <?php foreach ($row->specifications as $spec): ?>
                            <p class="text-sm md:text-black text-gray-800 leading-relaxed">
                                <span class="font-bold"><?= $spec['scat_title'] ?>:</span>
                                <?= $spec['vs_value'] ?>
                            </p>
                        <?php endforeach; ?>

                        <button type="button" @click='showSpecs(variant.model, <?= json_encode($row->fullSpecifications, $jsonFlags) ?>)'
                            class="self-start text-sm font-semibold text-red-600 hover:underline">
                            Full specs →
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Arrows: only shown when there are more cards than fit -->
            <div class="mt-8 flex justify-center gap-3" x-show="!(atStart && atEnd)" x-cloak>
                <button type="button" @click="slide(-1)" :disabled="atStart" aria-label="Previous variants"
                    class="inline-flex size-10 cursor-pointer items-center justify-center rounded-full border border-gray-300 text-gray-800 transition-colors hover:border-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 disabled:cursor-default disabled:opacity-30 disabled:hover:border-gray-300">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>
                <button type="button" @click="slide(1)" :disabled="atEnd" aria-label="Next variants"
                    class="inline-flex size-10 cursor-pointer items-center justify-center rounded-full border border-gray-300 text-gray-800 transition-colors hover:border-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 disabled:cursor-default disabled:opacity-30 disabled:hover:border-gray-300">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>

    </section>
    <span class="flex items-center">
        <span class="h-px flex-1 bg-linear-to-r from-transparent to-gray-300"></span>

        <span class="h-px flex-1 bg-linear-to-l from-transparent to-gray-300"></span>
    </span>

    <!-- Gallery Section -->
    <section class="py-16 md:py-24 px-4 md:px-8" aria-labelledby="gallery-heading">
        <div class="max-w-7xl mx-auto">
            <!-- Section header -->
            <header class="text-center mb-8 md:mb-10">
                <p class="text-auto-accent text-sm font-semibold tracking-widest uppercase mb-2">
                    Explore
                </p>
                <h2 id="gallery-heading" class="text-3xl md:text-4xl lg:text-5xl font-bold tracking-tight">
                    Vehicle Gallery
                </h2>
                <p class="text-auto-silver/80 mt-3 max-w-xl mx-auto text-lg">
                    Exterior styling and interior craftsmanship in every detail.
                </p>
            </header>

            <!-- Carousel -->
            <div data-hs-carousel='{
    "loadingClasses": "opacity-0"
  }' class="relative">
                <div class="hs-carousel flex flex-col sm:flex-row gap-2">
                    <div class="sm:order-2 relative grow overflow-hidden min-h-[500px] rounded-lg">
                        <div
                            class="hs-carousel-body absolute top-0 bottom-0 start-0 flex flex-nowrap transition-transform duration-700 opacity-0">
                            <?php foreach ($gallery as $photo): ?>
                                <div class="hs-carousel-slide">
                                    <!-- <div class="flex justify-center h-full bg-surface p-6">
                                        <span class="self-center text-4xl text-foreground transition duration-700">First slide</span>
                                    </div> -->
                                    <img class="w-full h-full object-cover transition-transform duration-500 rounded"
                                        src="/img/gallery/<?= $photo->variant_filename ?>" onerror="this.onerror=null; this.src='/static/no-vehicle.webp'"
                                        alt="Dashboard and steering wheel" loading="lazy" />
                                </div>
                            <?php endforeach ?>
                        </div>

                        <!-- Arrows -->
                        <button type="button"
                            class="hs-carousel-prev hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute top-1/2 start-2 inline-flex justify-center items-center size-10 bg-layer text-layer-foreground rounded-full shadow-2xs hover:bg-layer-hover -translate-y-1/2 focus:outline-hidden">
                            <span class="text-2xl" aria-hidden="true">
                                <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </span>
                            <span class="sr-only">Previous</span>
                        </button>
                        <button type="button"
                            class="hs-carousel-next hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute top-1/2 end-2 inline-flex justify-center items-center size-10 bg-layer text-layer-foreground rounded-full shadow-2xs hover:bg-layer-hover -translate-y-1/2 focus:outline-hidden">
                            <span class="sr-only">Next</span>
                            <span class="text-2xl" aria-hidden="true">
                                <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </span>
                        </button>
                        <!-- End Arrows -->
                    </div>

                    <!-- Thumbnails -->
                    <div class="sm:order-1 flex-none">

                        <div
                            class="hs-carousel-pagination max-h-[500px] flex flex-row sm:flex-col gap-2 overflow-x-auto sm:overflow-x-hidden sm:overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
                            <?php foreach ($gallery as $photo): ?>
                                <div
                                    class="hs-carousel-pagination-item shrink-0 border border-line-2 rounded-md overflow-hidden cursor-pointer size-20 sm:size-32 hs-carousel-active:border-primary">
                                    <div class="flex justify-center items-center text-center size-full bg-surface p-2">
                                        <!-- <span class="text-xs text-foreground transition duration-700">First slide</span> -->
                                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 rounded"
                                            src="/img/gallery/<?= $photo->variant_filename ?>" onerror="this.onerror=null; this.src='/static/no-vehicle.webp'"
                                            alt="Dashboard and steering wheel" loading="lazy" />
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                    <!-- End Thumbnails -->
                </div>
            </div>
            <!-- End Carousel -->
    </section>

    <!-- Divider -->
    <span class="mb-8 flex items-center">
        <span class="h-px flex-1 bg-linear-to-r from-transparent to-gray-300"></span>

        <span class="h-px flex-1 bg-linear-to-l from-transparent to-gray-300"></span>
    </span>

    <!-- Contact form -->
    <section id="vehicle-contact-form" class="max-w-7xl mx-auto scroll-mt-24 px-6 md:px-8 pt-8 pb-20"
        aria-labelledby="inquiry-heading">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-5 lg:gap-16">
            <div class="text-center lg:col-span-2 lg:text-left">
                <h2 id="inquiry-heading" class="text-3xl md:text-4xl font-semibold tracking-tight">
                    Inquire about the <?= esc($cc->vehicle_title) ?>
                </h2>
                <p class="mt-4 text-gray-600">
                    Send us your details and questions, and our team will get back to you.
                </p>
            </div>

            <form @submit.prevent="onSubmitContact($event)" class="space-y-5 lg:col-span-3" action="#" method="post">
                <?= csrf_field('csrf_field') ?>
                <input type="hidden" name="vehicle" value="<?= $cc->vehicle_no ?>">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="contact-name" class="mb-1.5 block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" id="contact-name" name="name" autocomplete="name" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition-colors hover:border-gray-400 focus:border-gray-900 focus:ring-1 focus:ring-gray-900"
                            placeholder="Your name" />
                    </div>
                    <div>
                        <label for="contact-email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="contact-email" name="email" autocomplete="email" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition-colors hover:border-gray-400 focus:border-gray-900 focus:ring-1 focus:ring-gray-900"
                            placeholder="you@example.com" />
                    </div>
                </div>
                <div>
                    <label for="contact-phone" class="mb-1.5 block text-sm font-medium text-gray-700">Phone <span class="font-normal text-gray-400">(optional)</span></label>
                    <input type="tel" id="contact-phone" name="phone" autocomplete="tel"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition-colors hover:border-gray-400 focus:border-gray-900 focus:ring-1 focus:ring-gray-900"
                        placeholder="+63 912 345 6789" />
                </div>
                <div>
                    <label for="contact-message" class="mb-1.5 block text-sm font-medium text-gray-700">Message</label>
                    <textarea id="contact-message" name="message" rows="5" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition-colors hover:border-gray-400 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 resize-y"
                        placeholder="How can we help?"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="w-full cursor-pointer rounded-lg bg-red-600 px-8 py-3 text-sm font-semibold text-white transition-colors hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 sm:w-auto">
                        Send message
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Specifications dialog: only the list scrolls, header stays in place -->
    <dialog id="spec-dialog" x-ref="specDialog" @click.self="$el.close()" aria-labelledby="spec-dialog-title"
        class="m-auto max-h-[85dvh] w-[calc(100%-2rem)] max-w-2xl flex-col overflow-hidden rounded-xl bg-white p-0 text-gray-900 backdrop:bg-black/60 open:flex">
        <header class="flex shrink-0 items-start justify-between gap-4 border-b border-gray-200 px-6 py-5">
            <div>
                <p class="text-xs tracking-widest text-gray-500">SPECIFICATIONS</p>
                <h2 id="spec-dialog-title" class="mt-1 text-xl font-semibold tracking-tight">
                    <?= esc($cc->vehicle_title) ?> <span x-text="specsTitle"></span>
                </h2>
            </div>
            <button type="button" @click="$refs.specDialog.close()" aria-label="Close"
                class="inline-flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-gray-300 transition-colors hover:border-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </header>

        <div x-ref="specBody" class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-6">
            <!-- Sections are open by default and can be collapsed -->
            <template x-for="(rows, category) in specs" :key="`${specsTitle}-${category}`">
                <details open class="group border-b border-gray-200 last:border-b-0">
                    <summary class="flex cursor-pointer list-none items-center justify-between py-4 text-sm font-semibold [&::-webkit-details-marker]:hidden">
                        <span x-text="category"></span>
                        <svg class="size-4 text-gray-500 transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <dl class="pb-4">
                        <template x-for="row in rows">
                            <div class="flex justify-between gap-6 border-t border-gray-100 py-2.5 text-sm">
                                <dt x-text="row.spec_title" class="capitalize text-gray-500"></dt>
                                <dd x-text="row.vs_value" class="max-w-[60%] text-right text-gray-900"></dd>
                            </div>
                        </template>
                    </dl>
                </details>
            </template>
            <p x-show="Object.keys(specs).length === 0" class="py-10 text-center text-sm text-gray-500">
                Specifications for this variant are not available yet.
            </p>
        </div>
    </dialog>
</div>

<!-- At the bottom before </body> -->
<script>
    // function changeColor(btn) {
    //     // Swap image
    //     document.getElementById('variant-image').src = btn.dataset.image;

    //     // Reset all buttons
    //     document.querySelectorAll('[data-image]').forEach(b => {
    //         b.classList.remove('ring-2', 'ring-offset-2', 'ring-gray-400');
    //     });

    //     // Highlight selected
    //     btn.classList.add('ring-2', 'ring-offset-2', 'ring-gray-400');
    // }
</script>

<?= $this->endSection() ?>