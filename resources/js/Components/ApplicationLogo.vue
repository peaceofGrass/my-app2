<script setup>
import { useId } from 'vue';

// The lawn gradient id must be unique when the logo appears more than once on a page.
const uid = useId();
</script>

<template>
    <!--
        A classic step-through bicycle parked on its kickstand, facing left, with a
        wicker basket of flowers and wildflowers at its feet, between a small tree and a red house-shaped mailbox on a post, all on a green lawn. Colors are set per part (with dark-mode variants),
        so classes on <ApplicationLogo> only size it. The whole bike is skewed a
        little so it stands at a slight angle, rear wheel set further back.
        Generated geometry: wheels at (14,44) and (50,44), bottom bracket at (31,46).
    -->
    <svg viewBox="0 0 82 64" xmlns="http://www.w3.org/2000/svg">
        <!-- A rounded lawn seen from slightly above: shaded grass with a brushed, oil-paint rim. -->
        <defs>
            <!-- Light at the far edge, deeper green toward the viewer; runs across the slanted ground. -->
            <linearGradient
                :id="`${uid}-lawn`"
                gradientUnits="userSpaceOnUse"
                x1="40.5"
                y1="43"
                x2="42.1"
                y2="56.4"
            >
                <stop
                    offset="0"
                    class="[stop-color:#b8de9b] dark:[stop-color:#578d4e]"
                />
                <stop
                    offset=".5"
                    class="[stop-color:#9ccb80] dark:[stop-color:#46743f]"
                />
                <stop
                    offset="1"
                    class="[stop-color:#7bb062] dark:[stop-color:#365d31]"
                />
            </linearGradient>
            <!-- Roughens edges so the lawn reads as brushed oil paint. -->
            <filter
                :id="`${uid}-paint`"
                x="-5%"
                y="-30%"
                width="110%"
                height="160%"
            >
                <feTurbulence
                    type="fractalNoise"
                    baseFrequency=".8"
                    numOctaves="2"
                    seed="4"
                    result="noise"
                />
                <feDisplacementMap
                    in="SourceGraphic"
                    in2="noise"
                    scale="1.5"
                    xChannelSelector="R"
                    yChannelSelector="G"
                />
            </filter>
        </defs>
        <g :filter="`url(#${uid}-paint)`">
            <path
                d="M2 50.46L2.33 50.36L2.65 50.26L2.98 50.16L3.3 50.06L3.62 49.97L3.95 49.87L4.28 49.77L4.6 49.68L4.93 49.58L5.25 49.48L5.58 49.38L5.9 49.28L6.23 49.18L6.55 49.08L6.88 48.98L7.2 48.88L7.53 48.78L7.85 48.69L8.18 48.6L8.5 48.51L8.83 48.43L9.15 48.35L9.48 48.27L9.8 48.2L10.13 48.14L10.45 48.07L10.78 48.02L11.1 47.96L11.43 47.91L11.75 47.86L12.08 47.81L12.4 47.76L12.73 47.72L13.05 47.66L13.38 47.61L13.7 47.55L14.03 47.49L14.35 47.43L14.68 47.35L15 47.28L15.33 47.19L15.65 47.11L15.98 47.01L16.3 46.91L16.62 46.81L16.95 46.71L17.28 46.6L17.6 46.5L17.93 46.39L18.25 46.29L18.58 46.19L18.9 46.1L19.23 46.01L19.55 45.93L19.88 45.85L20.2 45.79L20.53 45.73L20.85 45.68L21.18 45.63L21.5 45.6L21.83 45.57L22.15 45.55L22.48 45.53L22.8 45.52L23.13 45.5L23.45 45.49L23.78 45.48L24.1 45.46L24.43 45.44L24.75 45.41L25.08 45.37L25.4 45.33L25.73 45.28L26.05 45.22L26.38 45.15L26.7 45.07L27.03 44.98L27.35 44.89L27.68 44.79L28 44.69L28.33 44.58L28.65 44.47L28.98 44.36L29.3 44.25L29.63 44.15L29.95 44.05L30.28 43.96L30.6 43.87L30.93 43.8L31.25 43.74L31.58 43.68L31.9 43.64L32.23 43.61L32.55 43.59L32.88 43.58L33.2 43.57L33.53 43.58L33.85 43.58L34.18 43.6L34.5 43.61L34.83 43.62L35.15 43.63L35.48 43.63L35.8 43.63L36.13 43.63L36.45 43.61L36.78 43.58L37.1 43.54L37.43 43.49L37.75 43.44L38.08 43.37L38.4 43.29L38.73 43.2L39.05 43.11L39.38 43.01L39.7 42.91L40.03 42.8L40.35 42.7L40.68 42.6L41 42.5L41.33 42.42L41.65 42.33L41.98 42.26L42.3 42.2L42.63 42.15L42.95 42.11L43.28 42.08L43.6 42.06L43.93 42.06L44.25 42.06L44.58 42.07L44.9 42.09L45.23 42.11L45.55 42.14L45.88 42.17L46.2 42.19L46.53 42.22L46.85 42.23L47.18 42.25L47.5 42.25L47.83 42.25L48.15 42.23L48.48 42.21L48.8 42.17L49.13 42.13L49.45 42.07L49.78 42.01L50.1 41.94L50.43 41.86L50.75 41.78L51.08 41.69L51.4 41.61L51.73 41.52L52.05 41.44L52.38 41.36L52.7 41.29L53.03 41.23L53.35 41.17L53.68 41.13L54 41.09L54.33 41.07L54.65 41.05L54.98 41.04L55.3 41.05L55.63 41.06L55.95 41.08L56.28 41.1L56.6 41.13L56.93 41.16L57.25 41.19L57.58 41.21L57.9 41.24L58.23 41.26L58.55 41.28L58.88 41.29L59.2 41.29L59.53 41.28L59.85 41.27L60.18 41.25L60.5 41.22L60.83 41.18L61.15 41.14L61.48 41.09L61.8 41.04L62.13 40.98L62.45 40.93L62.78 40.87L63.1 40.82L63.43 40.76L63.75 40.71L64.08 40.67L64.4 40.63L64.73 40.6L65.05 40.58L65.38 40.56L65.7 40.55L66.03 40.54L66.35 40.55L66.68 40.56L67 40.57L67.33 40.59L67.65 40.61L67.98 40.63L68.3 40.65L68.63 40.68L68.95 40.7L69.28 40.72L69.6 40.73L69.93 40.75L70.25 40.76L70.58 40.76L70.9 40.77L71.23 40.76L71.55 40.76L71.88 40.75L72.2 40.73L72.53 40.72L72.85 40.7L73.18 40.68L73.5 40.66L73.83 40.65L74.15 40.63L74.48 40.62L74.8 40.6L75.13 40.6L75.45 40.59L75.78 40.59L76.1 40.59L76.43 40.6L76.75 40.61L77.08 40.62L77.4 40.64L77.73 40.66L78.05 40.68L78.38 40.7L78.7 40.73L79.03 40.76L79.35 40.79L79.68 40.82L80 40.85Q81.4 41.12 81.4 42.37T80 44.89L79.68 45L79.35 45.15L79.03 45.43L78.7 45.67L78.38 45.85L78.05 45.95L77.73 45.99L77.4 46.21L77.08 46.52L76.75 46.76L76.43 46.91L76.1 46.97L75.78 46.97L75.45 47.32L75.13 47.62L74.8 47.83L74.48 47.92L74.15 47.9L73.83 47.95L73.5 48.28L73.18 48.53L72.85 48.65L72.53 48.65L72.2 48.53L71.88 48.68L71.55 48.98L71.23 49.17L70.9 49.23L70.58 49.16L70.25 49.01L69.93 49.33L69.6 49.64L69.28 49.83L68.95 49.87L68.63 49.79L68.3 49.79L67.98 50.2L67.65 50.52L67.33 50.69L67 50.71L66.68 50.6L66.35 50.77L66.03 51.17L65.7 51.43L65.38 51.52L65.05 51.44L64.73 51.24L64.4 51.56L64.08 51.87L63.75 52.03L63.43 52L63.1 51.82L62.78 51.66L62.45 52.02L62.13 52.28L61.8 52.37L61.48 52.28L61.15 52.06L60.83 52.14L60.5 52.52L60.18 52.78L59.85 52.86L59.53 52.77L59.2 52.57L58.88 52.91L58.55 53.32L58.23 53.56L57.9 53.61L57.58 53.48L57.25 53.33L56.93 53.79L56.6 54.13L56.28 54.28L55.95 54.2L55.63 53.96L55.3 53.97L54.98 54.34L54.65 54.56L54.33 54.58L54 54.38L53.68 54.06L53.35 54.26L53.03 54.58L52.7 54.74L52.38 54.69L52.05 54.47L51.73 54.19L51.4 54.64L51.08 54.97L50.75 55.13L50.43 55.08L50.1 54.87L49.78 54.88L49.45 55.35L49.13 55.67L48.8 55.78L48.48 55.68L48.15 55.42L47.83 55.65L47.5 56.05L47.18 56.26L46.85 56.24L46.53 56L46.2 55.64L45.88 56.04L45.55 56.32L45.23 56.4L44.9 56.25L44.58 55.92L44.25 55.77L43.93 56.14L43.6 56.36L43.28 56.39L42.95 56.21L42.63 55.88L42.3 56.04L41.98 56.43L41.65 56.66L41.33 56.68L41 56.5L40.68 56.2L40.35 56.65L40.03 57.03L39.7 57.21L39.38 57.16L39.05 56.92L38.73 56.78L38.4 57.21L38.08 57.47L37.75 57.51L37.43 57.33L37.1 56.97L36.78 57.01L36.45 57.33L36.13 57.47L35.8 57.39L35.48 57.1L35.15 56.7L34.83 56.97L34.5 57.25L34.18 57.35L33.85 57.24L33.53 56.96L33.2 56.75L32.88 57.17L32.55 57.45L32.23 57.54L31.9 57.43L31.58 57.16L31.25 57.24L30.93 57.64L30.6 57.87L30.28 57.89L29.95 57.7L29.63 57.36L29.3 57.63L28.98 57.92L28.65 58.02L28.33 57.9L28 57.59L27.68 57.29L27.35 57.6L27.03 57.78L26.7 57.77L26.38 57.56L26.05 57.2L25.73 57.13L25.4 57.42L25.08 57.58L24.75 57.54L24.43 57.33L24.1 57L23.78 57.21L23.45 57.52L23.13 57.66L22.8 57.62L22.48 57.4L22.15 57.16L21.83 57.52L21.5 57.78L21.18 57.85L20.85 57.72L20.53 57.44L20.2 57.35L19.88 57.63L19.55 57.76L19.23 57.71L18.9 57.47L18.58 57.11L18.25 57.18L17.93 57.37L17.6 57.41L17.28 57.28L16.95 57L16.62 56.65L16.3 56.91L15.98 57.07L15.65 57.09L15.33 56.96L15 56.7L14.68 56.6L14.35 56.86L14.03 57.02L13.7 57.02L13.38 56.87L13.05 56.62L12.73 56.7L12.4 56.91L12.08 56.99L11.75 56.92L11.43 56.71L11.1 56.42L10.78 56.59L10.45 56.7L10.13 56.68L9.8 56.52L9.48 56.25L9.15 56.06L8.83 56.19L8.5 56.22L8.18 56.15L7.85 55.96L7.53 55.69L7.2 55.66L6.88 55.76L6.55 55.78L6.23 55.69L5.9 55.51L5.58 55.29L5.25 55.37L4.93 55.44L4.6 55.41L4.28 55.3L3.95 55.11L3.62 54.96L3.3 55.01L2.98 54.98L2.65 54.87L2.33 54.7L2 54.48Q0.6 53.56 0.6 52.31T2 50.46z"
                :fill="`url(#${uid}-lawn)`"
            />
            <ellipse
                cx="2.2"
                cy="54.03"
                rx="1.02"
                ry="0.63"
                transform="rotate(7.12 2.2 54.03)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="2.86"
                cy="53.98"
                rx="1.63"
                ry="0.48"
                transform="rotate(-9.93 2.86 53.98)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="3.5"
                cy="54.75"
                rx="1.24"
                ry="0.69"
                transform="rotate(12.68 3.5 54.75)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="4.48"
                cy="54.41"
                rx="0.95"
                ry="0.6"
                transform="rotate(13.94 4.48 54.41)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="5.1"
                cy="54.02"
                rx="1.13"
                ry="0.45"
                transform="rotate(-3.89 5.1 54.02)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="6.04"
                cy="54.47"
                rx="0.98"
                ry="0.6"
                transform="rotate(-12.63 6.04 54.47)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="6.97"
                cy="55.54"
                rx="0.95"
                ry="0.47"
                transform="rotate(-10.2 6.97 55.54)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="7.76"
                cy="54.91"
                rx="1.26"
                ry="0.5"
                transform="rotate(1.74 7.76 54.91)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="8.5"
                cy="55.26"
                rx="1.32"
                ry="0.71"
                transform="rotate(-16.34 8.5 55.26)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="9.69"
                cy="56.16"
                rx="1.23"
                ry="0.66"
                transform="rotate(12.05 9.69 56.16)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="10.55"
                cy="55.14"
                rx="0.96"
                ry="0.6"
                transform="rotate(-14.05 10.55 55.14)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="11.36"
                cy="55.8"
                rx="1.54"
                ry="0.42"
                transform="rotate(12.55 11.36 55.8)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="12.24"
                cy="55.87"
                rx="0.95"
                ry="0.65"
                transform="rotate(14.68 12.24 55.87)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="13.33"
                cy="56.32"
                rx="1.21"
                ry="0.63"
                transform="rotate(12.38 13.33 56.32)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="14.15"
                cy="55.96"
                rx="1.29"
                ry="0.48"
                transform="rotate(-23.32 14.15 55.96)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="14.9"
                cy="55.92"
                rx="1.6"
                ry="0.43"
                transform="rotate(-11.34 14.9 55.92)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="15.66"
                cy="56.79"
                rx="1.24"
                ry="0.59"
                transform="rotate(14.39 15.66 56.79)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="16.67"
                cy="56.02"
                rx="1.08"
                ry="0.43"
                transform="rotate(-18.81 16.67 56.02)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="17.41"
                cy="56.52"
                rx="1.37"
                ry="0.49"
                transform="rotate(-22.6 17.41 56.52)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="18.33"
                cy="56.1"
                rx="1.15"
                ry="0.44"
                transform="rotate(12.8 18.33 56.1)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="19.33"
                cy="56.53"
                rx="1.27"
                ry="0.7"
                transform="rotate(-11.75 19.33 56.53)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="20.16"
                cy="57.13"
                rx="1.41"
                ry="0.42"
                transform="rotate(14.31 20.16 57.13)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="21.03"
                cy="57.55"
                rx="1.38"
                ry="0.44"
                transform="rotate(-22.36 21.03 57.55)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="21.69"
                cy="57"
                rx="0.92"
                ry="0.71"
                transform="rotate(-12.46 21.69 57)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="22.67"
                cy="56.01"
                rx="1.38"
                ry="0.57"
                transform="rotate(8.34 22.67 56.01)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="23.87"
                cy="56.31"
                rx="1.29"
                ry="0.43"
                transform="rotate(3.97 23.87 56.31)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="24.91"
                cy="56.76"
                rx="1.45"
                ry="0.58"
                transform="rotate(12.83 24.91 56.76)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="25.83"
                cy="56.71"
                rx="1.33"
                ry="0.41"
                transform="rotate(-15.9 25.83 56.71)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="26.81"
                cy="57.56"
                rx="1.58"
                ry="0.58"
                transform="rotate(-13.36 26.81 57.56)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="27.55"
                cy="56.51"
                rx="1.3"
                ry="0.62"
                transform="rotate(6.69 27.55 56.51)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="28.74"
                cy="56.64"
                rx="1.54"
                ry="0.69"
                transform="rotate(-20.22 28.74 56.64)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="29.63"
                cy="56.18"
                rx="1.69"
                ry="0.68"
                transform="rotate(-17.61 29.63 56.18)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="30.65"
                cy="56.31"
                rx="1.26"
                ry="0.73"
                transform="rotate(13.01 30.65 56.31)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="31.47"
                cy="56.62"
                rx="1.08"
                ry="0.47"
                transform="rotate(-7.78 31.47 56.62)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="32.66"
                cy="56.36"
                rx="0.9"
                ry="0.72"
                transform="rotate(6.17 32.66 56.36)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="33.31"
                cy="55.63"
                rx="1.63"
                ry="0.67"
                transform="rotate(-7.98 33.31 55.63)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="34.02"
                cy="56.04"
                rx="1.17"
                ry="0.68"
                transform="rotate(-8.63 34.02 56.04)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="35.06"
                cy="56.48"
                rx="1.03"
                ry="0.75"
                transform="rotate(-22.36 35.06 56.48)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="36.21"
                cy="56.14"
                rx="1.02"
                ry="0.69"
                transform="rotate(-0.09 36.21 56.14)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="37.02"
                cy="55.94"
                rx="1"
                ry="0.4"
                transform="rotate(-5.84 37.02 55.94)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="38.18"
                cy="56.66"
                rx="1.6"
                ry="0.69"
                transform="rotate(-27.78 38.18 56.66)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="38.9"
                cy="55.92"
                rx="1.51"
                ry="0.51"
                transform="rotate(-10.58 38.9 55.92)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="39.58"
                cy="55.75"
                rx="1.18"
                ry="0.56"
                transform="rotate(6.85 39.58 55.75)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="40.49"
                cy="55.1"
                rx="1.6"
                ry="0.45"
                transform="rotate(-5.98 40.49 55.1)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="41.1"
                cy="55.82"
                rx="1.05"
                ry="0.4"
                transform="rotate(-21.43 41.1 55.82)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="41.99"
                cy="55.23"
                rx="1.35"
                ry="0.51"
                transform="rotate(-5.66 41.99 55.23)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="42.88"
                cy="54.88"
                rx="1.61"
                ry="0.42"
                transform="rotate(-16.83 42.88 54.88)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="43.94"
                cy="55.26"
                rx="1.35"
                ry="0.67"
                transform="rotate(-9.51 43.94 55.26)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="44.91"
                cy="55.4"
                rx="1.31"
                ry="0.64"
                transform="rotate(-6.65 44.91 55.4)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="45.99"
                cy="55.04"
                rx="1.1"
                ry="0.58"
                transform="rotate(11.59 45.99 55.04)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="47.13"
                cy="55.87"
                rx="1.26"
                ry="0.55"
                transform="rotate(-9.56 47.13 55.87)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="47.77"
                cy="55.27"
                rx="0.96"
                ry="0.63"
                transform="rotate(10.46 47.77 55.27)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="48.46"
                cy="54.5"
                rx="1.43"
                ry="0.45"
                transform="rotate(13.56 48.46 54.5)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="49.2"
                cy="54.09"
                rx="1.22"
                ry="0.57"
                transform="rotate(-21.91 49.2 54.09)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="50.06"
                cy="53.96"
                rx="1.17"
                ry="0.47"
                transform="rotate(-24.96 50.06 53.96)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="50.87"
                cy="54.49"
                rx="1.27"
                ry="0.65"
                transform="rotate(-14.43 50.87 54.49)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="51.85"
                cy="53.41"
                rx="0.95"
                ry="0.74"
                transform="rotate(13.74 51.85 53.41)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="52.51"
                cy="54.24"
                rx="0.93"
                ry="0.67"
                transform="rotate(4.24 52.51 54.24)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="53.6"
                cy="52.6"
                rx="1.44"
                ry="0.73"
                transform="rotate(-22.44 53.6 52.6)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="54.76"
                cy="53.56"
                rx="1.46"
                ry="0.43"
                transform="rotate(6.17 54.76 53.56)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="55.47"
                cy="52.37"
                rx="1.12"
                ry="0.41"
                transform="rotate(6.26 55.47 52.37)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="56.12"
                cy="52.88"
                rx="0.95"
                ry="0.7"
                transform="rotate(-28.5 56.12 52.88)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="57.31"
                cy="52.57"
                rx="1.63"
                ry="0.62"
                transform="rotate(-5.83 57.31 52.57)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="58.06"
                cy="53.35"
                rx="1.03"
                ry="0.42"
                transform="rotate(12.01 58.06 53.35)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="59.03"
                cy="51.78"
                rx="1.06"
                ry="0.56"
                transform="rotate(-17.11 59.03 51.78)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="60.11"
                cy="51.22"
                rx="0.93"
                ry="0.41"
                transform="rotate(-4.77 60.11 51.22)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="60.83"
                cy="51.32"
                rx="1.65"
                ry="0.44"
                transform="rotate(-0.13 60.83 51.32)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="61.76"
                cy="50.94"
                rx="1.68"
                ry="0.51"
                transform="rotate(14.22 61.76 50.94)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="62.56"
                cy="50.56"
                rx="1.47"
                ry="0.62"
                transform="rotate(14.52 62.56 50.56)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="63.75"
                cy="50.67"
                rx="0.91"
                ry="0.62"
                transform="rotate(-10.06 63.75 50.67)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="64.38"
                cy="50.48"
                rx="1.2"
                ry="0.58"
                transform="rotate(-2.67 64.38 50.48)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="65.4"
                cy="51.35"
                rx="1.05"
                ry="0.49"
                transform="rotate(-17.43 65.4 51.35)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="66.58"
                cy="48.99"
                rx="1.34"
                ry="0.49"
                transform="rotate(-19.43 66.58 48.99)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="67.29"
                cy="50.1"
                rx="0.97"
                ry="0.5"
                transform="rotate(-18.09 67.29 50.1)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="68.35"
                cy="49.48"
                rx="1.55"
                ry="0.45"
                transform="rotate(-27.18 68.35 49.48)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="68.97"
                cy="49.31"
                rx="1.09"
                ry="0.6"
                transform="rotate(8.53 68.97 49.31)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="69.66"
                cy="48.15"
                rx="1.53"
                ry="0.61"
                transform="rotate(2.7 69.66 48.15)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="70.56"
                cy="48.63"
                rx="1.39"
                ry="0.45"
                transform="rotate(-1.41 70.56 48.63)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="71.6"
                cy="47.62"
                rx="1.01"
                ry="0.58"
                transform="rotate(-4 71.6 47.62)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="72.68"
                cy="48.54"
                rx="1.45"
                ry="0.68"
                transform="rotate(-25.27 72.68 48.54)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="73.31"
                cy="47.38"
                rx="1.67"
                ry="0.53"
                transform="rotate(-4.44 73.31 47.38)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="74.29"
                cy="46.88"
                rx="1.44"
                ry="0.57"
                transform="rotate(-8.91 74.29 46.88)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="74.93"
                cy="46.26"
                rx="1.62"
                ry="0.43"
                transform="rotate(-26.11 74.93 46.26)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="75.97"
                cy="46.5"
                rx="0.96"
                ry="0.49"
                transform="rotate(-18.86 75.97 46.5)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="76.96"
                cy="45.82"
                rx="1.58"
                ry="0.43"
                transform="rotate(4.73 76.96 45.82)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="77.93"
                cy="44.91"
                rx="0.96"
                ry="0.45"
                transform="rotate(-0.34 77.93 44.91)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="78.95"
                cy="44.46"
                rx="1.01"
                ry="0.57"
                transform="rotate(-17.19 78.95 44.46)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="4"
                cy="52.24"
                rx="1.27"
                ry="0.37"
                transform="rotate(-8.57 4 52.24)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="5.96"
                cy="53.56"
                rx="1.43"
                ry="0.35"
                transform="rotate(12.18 5.96 53.56)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="7.38"
                cy="53.05"
                rx="1.37"
                ry="0.54"
                transform="rotate(14.72 7.38 53.05)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="9.24"
                cy="52.76"
                rx="1.45"
                ry="0.32"
                transform="rotate(-22.78 9.24 52.76)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="11.27"
                cy="53.25"
                rx="0.89"
                ry="0.51"
                transform="rotate(10.01 11.27 53.25)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="13.52"
                cy="54.78"
                rx="1.43"
                ry="0.42"
                transform="rotate(-22.01 13.52 54.78)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="16.06"
                cy="54.15"
                rx="1.08"
                ry="0.48"
                transform="rotate(-13.88 16.06 54.15)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="17.84"
                cy="54.25"
                rx="0.8"
                ry="0.49"
                transform="rotate(-23.73 17.84 54.25)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="20.35"
                cy="54.31"
                rx="1.43"
                ry="0.37"
                transform="rotate(-26.15 20.35 54.31)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="22.22"
                cy="53.97"
                rx="0.85"
                ry="0.53"
                transform="rotate(8.58 22.22 53.97)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="23.95"
                cy="55.12"
                rx="1.26"
                ry="0.46"
                transform="rotate(-18.04 23.95 55.12)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="25.67"
                cy="54.57"
                rx="0.93"
                ry="0.39"
                transform="rotate(9.9 25.67 54.57)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="28.05"
                cy="54.84"
                rx="1.44"
                ry="0.54"
                transform="rotate(2.65 28.05 54.84)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="29.51"
                cy="54.41"
                rx="1.12"
                ry="0.49"
                transform="rotate(-7.65 29.51 54.41)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="32"
                cy="54.8"
                rx="0.92"
                ry="0.4"
                transform="rotate(-15.91 32 54.8)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="34.29"
                cy="53.98"
                rx="0.98"
                ry="0.46"
                transform="rotate(-7.75 34.29 53.98)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="36.49"
                cy="55.3"
                rx="1.25"
                ry="0.32"
                transform="rotate(-4.8 36.49 55.3)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="38.43"
                cy="54.84"
                rx="1.33"
                ry="0.41"
                transform="rotate(-18.27 38.43 54.84)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="40.04"
                cy="54.32"
                rx="1.02"
                ry="0.39"
                transform="rotate(10.03 40.04 54.32)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="42.34"
                cy="53.52"
                rx="1.09"
                ry="0.43"
                transform="rotate(-17.12 42.34 53.52)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="44.65"
                cy="53.41"
                rx="1.2"
                ry="0.39"
                transform="rotate(-24.94 44.65 53.41)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="47.12"
                cy="53.86"
                rx="1.25"
                ry="0.41"
                transform="rotate(8.33 47.12 53.86)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="49.57"
                cy="53.36"
                rx="0.82"
                ry="0.48"
                transform="rotate(13.59 49.57 53.36)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="51.56"
                cy="52.51"
                rx="1.45"
                ry="0.53"
                transform="rotate(13.77 51.56 52.51)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="53.25"
                cy="52.39"
                rx="0.91"
                ry="0.43"
                transform="rotate(12.41 53.25 52.39)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="55.52"
                cy="51.03"
                rx="1.34"
                ry="0.41"
                transform="rotate(-28.95 55.52 51.03)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="57.07"
                cy="50.88"
                rx="0.83"
                ry="0.48"
                transform="rotate(-1.45 57.07 50.88)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="59.11"
                cy="50.07"
                rx="1.33"
                ry="0.32"
                transform="rotate(-5.94 59.11 50.07)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="61.21"
                cy="49.69"
                rx="0.96"
                ry="0.45"
                transform="rotate(-5.36 61.21 49.69)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="63.8"
                cy="49.77"
                rx="1.02"
                ry="0.51"
                transform="rotate(-8.1 63.8 49.77)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="65.48"
                cy="49.32"
                rx="1.47"
                ry="0.48"
                transform="rotate(-26.58 65.48 49.32)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="67.12"
                cy="47.5"
                rx="1.25"
                ry="0.32"
                transform="rotate(0.35 67.12 47.5)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="69.63"
                cy="47.46"
                rx="0.82"
                ry="0.38"
                transform="rotate(-13.07 69.63 47.46)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="71.5"
                cy="47.2"
                rx="1"
                ry="0.51"
                transform="rotate(-19.98 71.5 47.2)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="74.07"
                cy="45.58"
                rx="1.37"
                ry="0.36"
                transform="rotate(-17.35 74.07 45.58)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="76.53"
                cy="44.9"
                rx="1.24"
                ry="0.45"
                transform="rotate(-7.67 76.53 44.9)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="1.69"
                cy="52.82"
                rx="1.25"
                ry="0.31"
                transform="rotate(13.85 1.69 52.82)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="2.12"
                cy="50.91"
                rx="0.74"
                ry="0.4"
                transform="rotate(3.23 2.12 50.91)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="6.49"
                cy="55.14"
                rx="0.9"
                ry="0.35"
                transform="rotate(-27.61 6.49 55.14)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="4.79"
                cy="51.93"
                rx="0.92"
                ry="0.38"
                transform="rotate(-24.22 4.79 51.93)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="1.8"
                cy="51.1"
                rx="0.95"
                ry="0.52"
                transform="rotate(-12.29 1.8 51.1)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="5.32"
                cy="51.42"
                rx="1.18"
                ry="0.32"
                transform="rotate(-20.4 5.32 51.42)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="4.16"
                cy="52.31"
                rx="0.89"
                ry="0.48"
                transform="rotate(-27.68 4.16 52.31)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="3.5"
                cy="53.94"
                rx="1.16"
                ry="0.31"
                transform="rotate(-8.59 3.5 53.94)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="5.5"
                cy="50.04"
                rx="0.82"
                ry="0.32"
                transform="rotate(-13.04 5.5 50.04)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="3.11"
                cy="54.6"
                rx="0.73"
                ry="0.49"
                transform="rotate(11.65 3.11 54.6)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="2.92"
                cy="53.57"
                rx="1.06"
                ry="0.5"
                transform="rotate(-27.94 2.92 53.57)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="2.59"
                cy="52.51"
                rx="1.27"
                ry="0.54"
                transform="rotate(5.74 2.59 52.51)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="6.06"
                cy="54.32"
                rx="0.78"
                ry="0.42"
                transform="rotate(6.3 6.06 54.32)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="5.17"
                cy="54.24"
                rx="1.16"
                ry="0.45"
                transform="rotate(8.88 5.17 54.24)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="77.85"
                cy="44.74"
                rx="1.06"
                ry="0.43"
                transform="rotate(4.11 77.85 44.74)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="76.76"
                cy="41.27"
                rx="0.72"
                ry="0.44"
                transform="rotate(-21.94 76.76 41.27)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="77.68"
                cy="41.46"
                rx="0.74"
                ry="0.46"
                transform="rotate(-24.77 77.68 41.46)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="78.04"
                cy="44.37"
                rx="0.97"
                ry="0.36"
                transform="rotate(-8.73 78.04 44.37)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="80.05"
                cy="41.98"
                rx="1.02"
                ry="0.49"
                transform="rotate(5.3 80.05 41.98)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="77"
                cy="42.44"
                rx="0.86"
                ry="0.36"
                transform="rotate(-20.25 77 42.44)"
                class="fill-[#9fcd83] dark:fill-[#4e8046]"
            />
            <ellipse
                cx="76.76"
                cy="42.29"
                rx="0.79"
                ry="0.52"
                transform="rotate(-14.65 76.76 42.29)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="77.52"
                cy="45.85"
                rx="1"
                ry="0.36"
                transform="rotate(-0.27 77.52 45.85)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="80.55"
                cy="41.54"
                rx="0.98"
                ry="0.5"
                transform="rotate(11.22 80.55 41.54)"
                class="fill-[#bfe2a3] dark:fill-[#5f9356]"
            />
            <ellipse
                cx="75.71"
                cy="42.64"
                rx="0.77"
                ry="0.35"
                transform="rotate(11.92 75.71 42.64)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="77.4"
                cy="45.33"
                rx="0.97"
                ry="0.36"
                transform="rotate(-24.36 77.4 45.33)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="78.54"
                cy="43.84"
                rx="0.83"
                ry="0.39"
                transform="rotate(-27.07 78.54 43.84)"
                class="fill-[#7fb465] dark:fill-[#3f6b39]"
            />
            <ellipse
                cx="80.6"
                cy="41.34"
                rx="1.14"
                ry="0.53"
                transform="rotate(7.02 80.6 41.34)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
            <ellipse
                cx="77.59"
                cy="42.76"
                rx="1.07"
                ry="0.32"
                transform="rotate(5.98 77.59 42.76)"
                class="fill-[#6a9f52] dark:fill-[#335a2e]"
            />
        </g>
        <path
            d="M29.76 48.25l-0.17 -0.74M59.35 50.86l0.02 -1.35M19.64 54.1l-0.06 -1.22M19.11 48.51l0.17 -0.62M64.53 47l-0.02 -1.07M45.72 45.99l0.28 -0.7M29.84 52.11l0.19 -1.07M65.03 45.6l-0.12 -0.92M44.67 44.86l0.2 -0.61M29.96 54.3l-0.14 -1.27M31.59 47.8l-0.04 -0.73M17.13 48.07l0.13 -0.5M24.37 49.07l-0.12 -0.72M39.45 49.01l0.08 -0.89M53.1 46.35l0.26 -0.83M67.94 42.41l0.2 -0.55M71.84 46.22l-0.22 -1.21M66.18 46.63l-0.29 -1.07M3.87 53.63l0.09 -1.36M22 47.86l-0.21 -0.59M20.76 53.88l-0.09 -1.2M14.6 54.79l0.18 -1.31M15.76 54.76l0.07 -1.3M62.38 47.81l0.24 -1.1M62.89 49.06l-0.18 -1.25M55.65 47.7l0.15 -0.98M36.33 54.25l0.03 -1.29M23.1 49.01l-0.22 -0.71M40.47 44.7l-0.02 -0.55M13.98 52.08l0 -0.94M44.01 53.06l-0.3 -1.28M66.9 45.31l0.04 -0.92M53.56 51.17l-0.08 -1.26M34.83 55.18l-0.25 -1.36M51.42 49.54l-0.28 -1.07M49.34 50.45l0.26 -1.11M28.11 55.73l0.01 -1.38M39.84 54.02l-0.28 -1.31M57.58 48.39l-0.1 -1.06M68.49 44.45l-0.02 -0.83M42.94 52.16l-0.17 -1.19M36.07 49.45l0.03 -0.88M65.83 44.15l0.2 -0.76M33.68 50.37l-0.14 -0.95M41.49 54.65l0.09 -1.38M63.19 44.88l-0.11 -0.8M25.74 52.1l0.08 -1.03M62.6 42.63l0.13 -0.54M70.31 45.3l-0.27 -0.99M25.83 46.72l-0.19 -0.51M73.03 45l0.09 -1.05M62.97 49.62l0.07 -1.32M49.87 49.78l0.12 -1.06M48.32 50.6l-0.17 -1.11M53.69 47.22l0.16 -0.91M10.7 50.44l-0.28 -0.66M61.86 49.97l0.09 -1.32M31.03 53.93l0.17 -1.24M45.72 46.33l-0.12 -0.73M35.06 48.39l-0.04 -0.79M51.77 52.52l-0.27 -1.34M46.13 44.01l-0.23 -0.54M64.59 46.53l0.25 -1.02M36.93 45.11l-0.07 -0.51M47.99 53.29l0.29 -1.34M39.13 48.91l-0.24 -0.87M51.98 45.04l-0.21 -0.69M4.18 51.21l0.11 -0.5M12.25 54.99l-0.25 -1.37M69.09 42.91l-0.29 -0.62M57.67 44.85l0.14 -0.72M17.24 48.4l0.16 -0.55M57.23 50.59l0.14 -1.27M9.41 52.91l0.13 -1.07M38 54.61l-0.15 -1.34M76.29 44.5l-0.29 -1.15M4.12 52.91l0.19 -1.09M9.06 51.32l0.14 -0.78M15.62 54.55l-0.01 -1.27M7.54 51.77l0.04 -0.83M36.34 52.1l-0.21 -1.11M63.6 45.05l0.09 -0.83M50.86 47.43l-0.07 -0.88M62.75 49.97l0.17 -1.35M46.08 46.71l-0.26 -0.76M77.02 44.22l0.2 -1.13M28.24 52l0.29 -1.05M66.18 46.39l-0.11 -1.04M35.57 54.36l-0.07 -1.3M55.05 48.48l0.24 -1.04M64.37 44.27l-0.3 -0.75M22.99 50.71l0.05 -0.88M65.01 48.85l-0.27 -1.3M66.33 47.91l0.22 -1.23M46.47 46.51l0.21 -0.75M64.33 47.44l0.25 -1.12M29.36 46.5l0.03 -0.58M63.6 43.74l0.15 -0.68M73.81 43.1l0.06 -0.71M54.5 47.18l-0.18 -0.92M22.36 53.66l0.17 -1.18M37.94 45.72l0.18 -0.58M61.68 44.38l0.05 -0.71M71.17 46.97l0.01 -1.3M39.22 50.79l-0.19 -1.03M17.62 49.3l0.12 -0.66M30.57 51.24l-0.06 -1.01M42.31 45.27l-0.27 -0.63M78.78 42.94l-0.24 -0.84M51.09 51.16l-0.21 -1.21M48.39 47.15l0.01 -0.81M4.56 51.18l0.29 -0.53M68.82 45.18l0.04 -0.94M22.88 53.92l-0.04 -1.2M74.93 45.14l0.19 -1.19M76.22 42.89l-0.28 -0.73M18.28 49.13l-0.25 -0.66M6.88 52.62l0.22 -1M37.83 54.78l0.25 -1.35M7.88 52.77l-0.06 -1.04M12.11 54.93l-0.15 -1.36M45.9 50.44l0.27 -1.08M53.9 46.52l-0.03 -0.85M15.14 55.25l0.3 -1.37M19.85 47.59l-0.15 -0.53M29.75 54.86l0.24 -1.31M66.63 42.3l0.17 -0.54M56.93 48.67l0.29 -1.08M7.24 50.88l0.15 -0.63M74.39 44.93l-0.12 -1.11M47.95 51.45l-0.24 -1.18M27.62 48.7l-0.23 -0.73M39.58 46.17l-0.16 -0.65M13.88 53.29l-0.29 -1.11M57.51 44.41l-0.28 -0.68M73.5 43.08l0.26 -0.7M68.87 47.72l-0.22 -1.3M36.99 45.97l0.26 -0.59M67.01 46.43l-0.03 -1.07M28.82 54.11l-0.01 -1.24M50.74 44.64l-0.17 -0.63M7.31 53.27l0.03 -1.14M14 54.54l-0.14 -1.28M34.3 46.66l-0.14 -0.64M66.81 44.36l-0.2 -0.8M40.32 47.6l0.24 -0.79M11.68 55l-0.27 -1.38M71.02 45.83l-0.17 -1.1M39.29 47.51l-0.15 -0.76M18.32 50.6l0.29 -0.83"
            fill="none"
            stroke-width=".32"
            stroke-linecap="round"
            class="stroke-[#78ad5f] dark:stroke-[#355b30]"
        />
        <path
            d="M1.8 51.23q-0.07 -1.23 -0.24 -2.04M2.64 50.96q0.05 -1.25 0.18 -2.08M3.76 50.63q0.2 -1.06 0.67 -1.76M4.74 50.33q0.08 -1.19 0.28 -1.99M5.96 49.96q0.09 -0.88 0.31 -1.47M7 49.64q-0.12 -0.78 -0.4 -1.3M8.07 49.33q0.17 -0.6 0.58 -1M8.86 49.12q-0.17 -0.56 -0.55 -0.93M10.12 48.84q-0.15 -0.81 -0.5 -1.35M10.83 48.71q0.08 -0.57 0.27 -0.95M11.91 48.54q0.1 -1.08 0.33 -1.81M12.65 48.43q-0.06 -1 -0.19 -1.67M13.84 48.23q0.16 -1.18 0.55 -1.97M14.58 48.07q0.17 -1.22 0.58 -2.03M15.85 47.75q-0.12 -0.62 -0.41 -1.04M16.62 47.52q0.15 -0.57 0.49 -0.94M17.8 47.13q0.14 -1.03 0.46 -1.72M18.88 46.8q-0.17 -0.76 -0.56 -1.27M19.64 46.6q-0.12 -1.13 -0.41 -1.88M20.53 46.43q-0.2 -0.87 -0.67 -1.45M21.39 46.31q0.09 -0.76 0.3 -1.27M22.31 46.24q0.19 -0.79 0.65 -1.32M23.31 46.2q0.05 -1.2 0.17 -2.01M24.03 46.16q-0.03 -0.86 -0.09 -1.44M25.19 46.06q0.09 -0.81 0.29 -1.35M26.21 45.88q0.15 -0.71 0.51 -1.18M26.97 45.7q-0.14 -1.18 -0.46 -1.97M27.67 45.49q0.11 -0.7 0.37 -1.16M28.96 45.06q0 -0.54 -0.01 -0.91M29.95 44.75q-0.13 -1.16 -0.44 -1.94M30.95 44.5q0.14 -0.81 0.46 -1.35M31.8 44.35q-0.09 -1.28 -0.3 -2.13M32.63 44.29q0 -1.09 0 -1.81M33.4 44.27q-0.18 -1.04 -0.59 -1.73M34.57 44.31q0.12 -1.08 0.4 -1.81M35.65 44.34q-0.04 -0.82 -0.14 -1.36M36.59 44.3q-0.17 -1.23 -0.58 -2.06M37.82 44.12q-0.12 -0.56 -0.41 -0.93M38.68 43.92q0 -1.24 0 -2.07M39.6 43.64q-0.11 -1.23 -0.37 -2.05M40.58 43.33q0.11 -0.95 0.36 -1.59M41.73 43.01q-0.06 -1.04 -0.21 -1.74M42.63 42.85q0.14 -0.66 0.48 -1.1M43.73 42.76q-0.14 -1.12 -0.46 -1.86M44.69 42.78q0.03 -1.14 0.11 -1.91M45.46 42.83q0.16 -0.9 0.54 -1.5M46.31 42.9q-0.08 -0.69 -0.28 -1.15M47.43 42.95q-0.15 -1.2 -0.48 -2M48.22 42.93q-0.07 -0.73 -0.24 -1.22M49.24 42.81q-0.07 -0.67 -0.24 -1.11M50.05 42.65q0.1 -1.3 0.32 -2.17M50.81 42.46q-0.17 -1.29 -0.56 -2.15M51.74 42.22q0.12 -1.31 0.41 -2.18M52.88 41.96q-0.13 -0.88 -0.43 -1.47M53.96 41.8q-0.12 -0.62 -0.41 -1.04M54.9 41.75q-0.04 -0.57 -0.14 -0.94M56.07 41.79q0 -1.08 0 -1.8M57.15 41.88q-0.15 -0.9 -0.5 -1.5M58.21 41.96q0.1 -0.86 0.34 -1.43M59.46 41.98q0.03 -0.88 0.1 -1.46M60.61 41.91q-0.11 -0.87 -0.38 -1.45M61.74 41.75q0.12 -1.23 0.38 -2.04M62.86 41.56q0.08 -1.2 0.25 -2.01M63.95 41.39q-0.08 -0.89 -0.26 -1.49M65.02 41.28q-0.03 -0.62 -0.11 -1.03M66.19 41.25q0.05 -1.1 0.18 -1.83M67.04 41.27q-0.02 -0.87 -0.06 -1.45M68.12 41.34q0.07 -0.86 0.25 -1.43M69.37 41.42q0.06 -0.68 0.22 -1.14M70.54 41.46q0 -0.84 -0.01 -1.41M71.83 41.45q0.02 -0.57 0.06 -0.95M72.62 41.41q0.19 -1.15 0.62 -1.92M73.63 41.36q0.03 -0.62 0.1 -1.03M74.66 41.31q0.01 -1.1 0.02 -1.83M75.74 41.29q0.01 -1.19 0.03 -1.98M76.69 41.31q-0.12 -1.28 -0.41 -2.13M77.8 41.36q0.11 -0.85 0.37 -1.41M78.57 41.42q-0.06 -1.31 -0.2 -2.18M79.31 41.48q-0.04 -0.75 -0.14 -1.26M80.01 41.55q-0.03 -0.87 -0.11 -1.44"
            fill="none"
            stroke-width=".45"
            stroke-linecap="round"
            class="stroke-[#8fc274] dark:stroke-[#5f9452]"
        />
        <path
            d="M2.6 54.75q-0.13 -0.74 -0.44 -1.24M3.25 54.91q0.02 -0.67 0.05 -1.12M4.17 55.15q-0.1 -0.52 -0.34 -0.87M5.12 55.31q-0.07 -0.68 -0.22 -1.13M5.87 55.39q-0.06 -0.94 -0.19 -1.56M6.76 55.68q-0.03 -0.65 -0.08 -1.09M7.79 55.81q-0.04 -0.96 -0.14 -1.6M8.49 56.12q-0.09 -0.83 -0.3 -1.38M9.09 55.99q-0.02 -0.91 -0.08 -1.52M10.1 56.57q0.11 -0.67 0.38 -1.12M10.93 56.4q-0.15 -0.56 -0.49 -0.93M11.81 56.84q0.12 -0.79 0.41 -1.31M12.45 56.79q-0.04 -0.78 -0.13 -1.3M13.3 56.72q-0.07 -0.55 -0.22 -0.92M14.16 56.87q-0.12 -0.92 -0.39 -1.54M15.01 56.61q0.14 -0.87 0.47 -1.44M15.71 57q0.13 -0.54 0.44 -0.9M16.79 56.73q-0.13 -0.71 -0.45 -1.19M17.86 57.29q0.12 -0.67 0.4 -1.11M18.77 57.23q-0.1 -0.88 -0.34 -1.46M19.76 57.6q-0.03 -0.59 -0.1 -0.98M20.78 57.57q-0.1 -0.88 -0.32 -1.46M21.49 57.68q0.01 -0.67 0.02 -1.12M22.28 57.13q-0.08 -0.54 -0.25 -0.9M23.25 57.53q-0.14 -0.91 -0.46 -1.52M24.13 56.93q-0.14 -0.84 -0.46 -1.41M25.15 57.46q0.03 -0.54 0.1 -0.89M26.02 57.07q-0.06 -0.78 -0.19 -1.3M26.83 57.7q-0.02 -0.76 -0.07 -1.27M27.76 57.19q-0.02 -0.69 -0.06 -1.16M28.37 57.83q0 -0.78 -0.01 -1.3M29.09 57.74q0.08 -0.85 0.28 -1.41M29.92 57.57q-0.01 -0.57 -0.03 -0.94M30.57 57.78q-0.02 -0.54 -0.07 -0.9M31.22 57.18q0 -0.69 0.01 -1.15M31.84 57.29q-0.13 -0.79 -0.42 -1.31M32.81 57.14q0 -0.85 0.01 -1.42M33.43 56.76q-0.04 -0.72 -0.12 -1.2M34.51 57.15q0.11 -0.55 0.36 -0.91M35.61 57.14q0.09 -0.83 0.31 -1.39M36.3 57.32q0 -0.95 -0.01 -1.59M37.38 57.19q-0.1 -0.92 -0.33 -1.53M38.38 57.13q-0.13 -0.93 -0.43 -1.54M39.15 56.91q-0.1 -0.84 -0.34 -1.4M40.2 56.74q0.09 -0.61 0.32 -1.02M40.87 56.29q0.13 -0.72 0.42 -1.2M41.58 56.58q0 -0.61 0.01 -1.01M42.34 55.89q-0.1 -0.5 -0.32 -0.83M43.02 56.16q0.05 -0.93 0.18 -1.55M44.06 55.89q0.09 -0.56 0.28 -0.93M44.72 55.99q0.04 -0.73 0.14 -1.22M45.5 56.25q0.02 -0.9 0.06 -1.5M46.39 55.76q-0.12 -0.9 -0.4 -1.51M47.49 55.96q-0.03 -0.78 -0.11 -1.3M48.49 55.58q0.15 -0.61 0.49 -1.01M49.38 55.34q0.08 -0.65 0.26 -1.09M50.2 54.84q0.07 -0.56 0.24 -0.94M50.82 55.01q-0.07 -0.87 -0.25 -1.46M51.74 54.07q0.03 -0.95 0.09 -1.59M52.67 54.64q-0.15 -0.63 -0.5 -1.05M53.29 54.23q0.03 -0.55 0.12 -0.92M54.11 54.37q0.12 -0.73 0.4 -1.21M54.77 54.4q0.05 -0.59 0.15 -0.98M55.38 53.76q-0.04 -0.48 -0.15 -0.8M56.04 54.14q-0.08 -0.65 -0.28 -1.09M56.93 53.69q-0.09 -0.76 -0.3 -1.27M57.84 53.5q-0.11 -0.71 -0.37 -1.18M58.91 52.77q-0.11 -0.6 -0.35 -0.99M59.56 52.69q0.11 -0.79 0.37 -1.31M60.55 52.37q-0.07 -0.67 -0.24 -1.12M61.15 51.97q0.02 -0.79 0.06 -1.32M61.93 52.26q-0.02 -0.79 -0.06 -1.32M63 51.63q-0.08 -0.83 -0.25 -1.39M64.05 51.79q0.01 -0.5 0.03 -0.84M64.85 51.23q-0.13 -0.59 -0.44 -0.99M65.84 51.24q0.02 -0.49 0.05 -0.81M66.91 50.59q-0.09 -0.55 -0.3 -0.91M67.81 50.27q0.04 -0.72 0.14 -1.21M68.82 49.75q-0.06 -0.56 -0.19 -0.94M69.57 49.56q0.12 -0.5 0.39 -0.84M70.56 49.06q-0.15 -0.82 -0.49 -1.37M71.59 48.85q-0.01 -0.84 -0.03 -1.4M72.56 48.55q-0.08 -0.7 -0.27 -1.16M73.21 48.41q-0.14 -0.59 -0.46 -0.99M73.98 47.76q0.06 -0.84 0.2 -1.4M75 47.62q-0.07 -0.82 -0.23 -1.37M75.88 46.87q0.09 -0.69 0.29 -1.15M76.74 46.67q0.04 -0.61 0.14 -1.01M77.82 45.88q0.11 -0.58 0.38 -0.97M78.43 45.73q-0.08 -0.6 -0.26 -1.01M79.4 45q0.07 -0.93 0.25 -1.56"
            fill="none"
            stroke-width=".45"
            stroke-linecap="round"
            class="stroke-[#6fa657] dark:stroke-[#3f6e39]"
        />

        <!-- A small tree on the left, standing behind the bike. -->
        <g
            transform="translate(-1 -8) translate(9.4 59.4) scale(.85) translate(-9.4 -59.4)"
        >
            <!-- Grass and a daisy around the foot of the trunk. -->
            <path
                d="M4.6 59.6q-.2-1.4-.9-2.4M5.6 59.6q.1-1.8-.3-3M13.2 59.6q.2-1.6.9-2.6M14.2 59.6q.4-1 1.2-1.6M6.6 59.6q.4-1.2 1-1.8"
                fill="none"
                stroke-width=".55"
                stroke-linecap="round"
                class="stroke-[#6a9a5b] dark:stroke-[#8fc47e]"
            />
            <ellipse
                cx="9.4"
                cy="59.4"
                rx="6"
                ry=".9"
                class="fill-stone-400/30 dark:fill-black/40"
            />
            <path
                d="M7.4 59.6c.9-4.6 1.2-10.4.9-16.4-.2-4.4-.8-9-1.6-13.4h2.6c.3 4.6.8 9.2 1 13.6.3 6 .2 11.6.9 16.2z"
                class="fill-[#8a6448] dark:fill-[#a27a5a]"
            />
            <path
                d="M8.4 38.4c-1.6-2.2-3.2-3.8-5-5M9.6 34.6c1.4-2 3.2-3.4 5.2-4.4M8.8 30.6c-.6-2-1.6-3.6-2.8-5"
                fill="none"
                stroke-width="1"
                stroke-linecap="round"
                class="stroke-[#8a6448] dark:stroke-[#a27a5a]"
            />
            <path
                d="M8.9 58.6c.4-5 .5-10.6.3-16"
                fill="none"
                stroke-width=".5"
                stroke-linecap="round"
                class="stroke-[#6e4e38] dark:stroke-[#86634a]"
            />
            <g class="fill-[#4f8a4c] dark:fill-[#5f9e5a]">
                <circle cx="5.4" cy="30.2" r="4" />
                <circle cx="11.6" cy="32.4" r="3" />
                <circle cx="14" cy="28.6" r="5" />
                <circle cx="9" cy="24" r="6.6" />
                <circle cx="9.6" cy="31.6" r="4.4" />
            </g>
            <g class="fill-[#6aa65b] dark:fill-[#7dbb6c]">
                <circle cx="5.4" cy="25" r="4.6" />
                <circle cx="12.8" cy="22.4" r="5" />
                <circle cx="8.6" cy="17.6" r="4.8" />
                <circle cx="13.4" cy="27.2" r="3.4" />
                <circle cx="5.6" cy="29.4" r="3" />
            </g>
            <g class="fill-[#93c47a] dark:fill-[#a8d68f]" opacity=".75">
                <circle cx="7.6" cy="15.6" r="2.4" />
                <circle cx="11.4" cy="18.8" r="2" />
                <circle cx="4.8" cy="22.4" r="1.7" />
                <circle cx="8.6" cy="20.6" r="1.4" />
            </g>
            <g class="fill-[#fff6e3]">
                <circle cx="5.2" cy="27" r=".55" />
                <circle cx="12.4" cy="25.2" r=".55" />
                <circle cx="9.6" cy="20" r=".5" />
                <circle cx="14.6" cy="20.8" r=".45" />
                <circle cx="3.6" cy="24.6" r=".45" />
            </g>
        </g>

        <g transform="matrix(.74 -.091 0 .74 16.1 8.2)">
            <!-- Soft shadow on the ground. -->
            <ellipse
                cx="32"
                cy="57.9"
                rx="28"
                ry="1.5"
                class="fill-stone-400/30 dark:fill-black/40"
            />

            <!-- Wildflowers growing behind the bike. -->
            <g transform="translate(33 57.6) scale(1.35) translate(-33 -57.6)">
                <path
                    d="M29.4 57.6q-0.18 -2.3 -0.6 -4.6M31 57.6q0.15 -1.7 0.5 -3.4M35.4 57.6q0.12 -2 0.4 -4M37 57.6q-0.09 -1.4 -0.3 -2.8M27.4 57.6q-.1-1 -.6-1.8M28.2 57.6q.1-1.4-.2-2.4M28.9 57.6q.3-.9.8-1.5M32.2 57.6q-.1-1 -.6-1.8M33 57.6q.1-1.4-.2-2.4M33.7 57.6q.3-.9.8-1.5M33.6 57.6q-.1-1 -.6-1.8M34.4 57.6q.1-1.4-.2-2.4M35.1 57.6q.3-.9.8-1.5M37.6 57.6q-.1-1 -.6-1.8M38.4 57.6q.1-1.4-.2-2.4M39.1 57.6q.3-.9.8-1.5"
                    fill="none"
                    stroke-width=".42"
                    stroke-linecap="round"
                    class="stroke-[#6a9a5b] dark:stroke-[#8fc47e]"
                />
                <ellipse
                    cx="30"
                    cy="56.3"
                    rx="1.1"
                    ry="0.44"
                    transform="rotate(-40 30 56.3)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="30.8"
                    cy="56.7"
                    rx="0.9"
                    ry="0.36"
                    transform="rotate(35 30.8 56.7)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="36.2"
                    cy="56.5"
                    rx="0.9"
                    ry="0.36"
                    transform="rotate(-30 36.2 56.5)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <g class="fill-[#9b86c9] dark:fill-[#b7a5e0]">
                    <ellipse cx="28.55" cy="52.4" rx=".42" ry=".55" />
                    <ellipse cx="29.05" cy="53.15" rx=".42" ry=".55" />
                    <ellipse cx="28.55" cy="53.9" rx=".42" ry=".55" />
                    <ellipse cx="29.05" cy="54.65" rx=".42" ry=".55" />
                    <ellipse cx="28.55" cy="55.4" rx=".42" ry=".55" />
                </g>
                <g class="fill-[#fffaf0]">
                    <circle cx="32.2" cy="53.78" r="0.41" />
                    <circle cx="31.84" cy="53.27" r="0.41" />
                    <circle cx="31.22" cy="53.24" r="0.41" />
                    <circle cx="30.81" cy="53.71" r="0.41" />
                    <circle cx="30.92" cy="54.32" r="0.41" />
                    <circle cx="31.46" cy="54.61" r="0.41" />
                    <circle cx="32.03" cy="54.37" r="0.41" />
                </g>
                <circle cx="31.5" cy="53.9" r="0.41" class="fill-[#f0b83a]" />
                <g class="fill-[#f2a7a0]">
                    <circle cx="35.8" cy="52.84" r="0.42" />
                    <circle cx="35.27" cy="53.23" r="0.42" />
                    <circle cx="35.47" cy="53.85" r="0.42" />
                    <circle cx="36.13" cy="53.85" r="0.42" />
                    <circle cx="36.33" cy="53.23" r="0.42" />
                </g>
                <circle cx="35.8" cy="53.4" r="0.28" class="fill-[#e0786d]" />
                <g class="fill-[#f0c45a]">
                    <circle cx="36.8" cy="54.16" r="0.33" />
                    <circle cx="36.38" cy="54.46" r="0.33" />
                    <circle cx="36.54" cy="54.96" r="0.33" />
                    <circle cx="37.06" cy="54.96" r="0.33" />
                    <circle cx="37.22" cy="54.46" r="0.33" />
                </g>
                <circle cx="36.8" cy="54.6" r="0.22" class="fill-[#c98a2a]" />
            </g>

            <g fill="none" stroke-linecap="round" stroke-linejoin="round">
                <!-- Far crank arm and pedal, behind the frame. -->
                <path
                    d="M31 46l2.9-3.6M32.6 42.2h2.6"
                    stroke-width="1.1"
                    opacity=".5"
                    class="stroke-stone-600 dark:stroke-stone-300"
                />

                <!-- Wheels: laced spokes, rims, tan-wall tires, valves. -->
                <path
                    d="M15.6 44L21.29 52.1M15.48 43.39L17.64 33.73M15.13 42.87L24.89 44.57M14.61 42.52L9.31 34.16M14 42.4L22.1 36.71M13.39 42.52L3.73 40.36M12.87 42.87L14.57 33.11M12.52 43.39L4.16 48.69M12.4 44L6.71 35.9M12.52 44.61L10.36 54.27M12.87 45.13L3.11 43.43M13.39 45.48L18.69 53.84M14 45.6L5.9 51.29M14.61 45.48L24.27 47.64M15.13 45.13L13.43 54.89M15.48 44.61L23.84 39.31M51.6 44L57.29 52.1M51.48 43.39L53.64 33.73M51.13 42.87L60.89 44.57M50.61 42.52L45.31 34.16M50 42.4L58.1 36.71M49.39 42.52L39.73 40.36M48.87 42.87L50.57 33.11M48.52 43.39L40.16 48.69M48.4 44L42.71 35.9M48.52 44.61L46.36 54.27M48.87 45.13L39.11 43.43M49.39 45.48L54.69 53.84M50 45.6L41.9 51.29M50.61 45.48L60.27 47.64M51.13 45.13L49.43 54.89M51.48 44.61L59.84 39.31"
                    stroke-width=".28"
                    class="stroke-stone-400 dark:stroke-stone-500"
                />
                <g
                    stroke-width=".9"
                    class="stroke-stone-400 dark:stroke-stone-500"
                >
                    <circle cx="14" cy="44" r="11.1" />
                    <circle cx="50" cy="44" r="11.1" />
                </g>
                <g
                    stroke-width="2.4"
                    class="stroke-[#3a3632] dark:stroke-stone-400"
                >
                    <circle cx="14" cy="44" r="12.6" />
                    <circle cx="50" cy="44" r="12.6" />
                </g>
                <g stroke-width=".55" class="stroke-[#d8c49e]">
                    <circle cx="14" cy="44" r="11.75" />
                    <circle cx="50" cy="44" r="11.75" />
                </g>
                <path
                    d="M21.6 52.3l.8.8M42.4 35.7l-.8-.8"
                    stroke-width=".7"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />

                <!-- Fenders with their stays and a rear reflector. -->
                <path
                    d="M0.94 39.25A13.9 13.9 0 0 1 20.53 31.73M43.47 31.73A13.9 13.9 0 0 1 62.49 37.91"
                    stroke-width="1.5"
                    class="stroke-[#e27a54] dark:stroke-[#f0936e]"
                />
                <path
                    d="M14 44L1.96 37.05M50 44L60.65 35.07"
                    stroke-width=".4"
                    class="stroke-stone-400 dark:stroke-stone-500"
                />

                <!-- Chain running from the chainring to the rear cog. -->
                <path
                    d="M31 42.1 50 42.6M31 49.9l19-4.5"
                    stroke-width=".55"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />
                <circle
                    cx="50"
                    cy="44"
                    r="1.4"
                    stroke-width=".8"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />

                <!-- Kickstand, folded down behind the bottom bracket. -->
                <path
                    d="M32.4 46.8 35.4 57.1h1.2"
                    stroke-width=".9"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />

                <!-- Rear rack: deck rails, struts to the axle and seat stays. -->
                <path
                    d="M37.8 30.8h16.4M38.6 32.2h15.2M54.2 30.8 50.4 43.6M45.6 32.2l2.6 8.4M37.8 30.8l.8 1.4"
                    stroke-width=".8"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />

                <!-- Frame: twin curved step-through tubes, seat tube, stays. -->
                <g
                    stroke-width="1.9"
                    class="stroke-[#4fb39c] dark:stroke-[#8fdcc9]"
                >
                    <path d="M31 46c-4.4-2.4-8.8-7-10.6-15.4" />
                    <path
                        d="M20.8 27.8c1.8 7.2 5.4 11.6 11.5 12.8"
                        stroke-width="1.4"
                    />
                    <path d="M31 46 35.5 27.4" />
                    <path d="M31 46h19" stroke-width="1.5" />
                    <path d="M35.2 28.8 50 44" stroke-width="1.3" />
                </g>

                <!-- Head tube, fork with a gentle rake, headset. -->
                <path
                    d="M21.3 25.9 20 30.6"
                    stroke-width="2.7"
                    class="stroke-[#4fb39c] dark:stroke-[#8fdcc9]"
                />
                <path
                    d="M20 30.6 17.7 38.6c-.7 2.4-2 4-3.7 5.4"
                    stroke-width="1.5"
                    class="stroke-[#4fb39c] dark:stroke-[#8fdcc9]"
                />
                <path
                    d="M21.5 25.4l.3-1.4M19.3 30.9h1.6"
                    stroke-width="1"
                    class="stroke-stone-600 dark:stroke-stone-300"
                />

                <!-- Seat post, stem and swept-back handlebar. -->
                <path
                    d="M35.5 27.4 36.2 24.4"
                    stroke-width="1.2"
                    class="stroke-stone-400 dark:stroke-stone-500"
                />
                <path
                    d="M21.8 24c-1.8-.6-2.6-1.6-1.8-2.4.6-.6 2.4-.8 4.8-.6l2 .3"
                    stroke-width="1.15"
                    class="stroke-stone-600 dark:stroke-stone-300"
                />
                <path
                    d="M25.6 21.4l2.8.6"
                    stroke-width="1.9"
                    class="stroke-[#8a5a3b] dark:stroke-[#b07a52]"
                />

                <!-- Chainring with a crank arm and pedal in front. -->
                <circle
                    cx="31"
                    cy="46"
                    r="3.9"
                    stroke-width=".9"
                    stroke-dasharray=".6 .45"
                    class="stroke-stone-600 dark:stroke-stone-300"
                />
                <circle
                    cx="31"
                    cy="46"
                    r="2.9"
                    stroke-width=".5"
                    class="stroke-stone-600 dark:stroke-stone-300"
                />
                <path
                    d="M31 46 28.4 49.8"
                    stroke-width="1.2"
                    class="stroke-stone-600 dark:stroke-stone-300"
                />

                <!-- Saddle springs. -->
                <path
                    d="M37.4 24.6c.5.3-.5.6 0 .9s-.5.6 0 .9M39.2 24.4c.5.3-.5.6 0 .9s-.5.6 0 .9"
                    stroke-width=".45"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />
                <path
                    d="M34.6 24.6h4.8"
                    stroke-width=".5"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />

                <!-- Basket bracket to the head tube, and its stay to the front axle. -->
                <path
                    d="M17.6 22.8l3.6 2.6M16.6 28.6l2.9.6"
                    stroke-width=".7"
                    class="stroke-stone-500 dark:stroke-stone-400"
                />
                <path
                    d="M10.4 28.6 13.6 43.4"
                    stroke-width=".4"
                    class="stroke-stone-400 dark:stroke-stone-500"
                />
            </g>

            <!-- Chain guard over the top run of the chain. -->
            <path
                d="M28.4 42.9c1.6-1.4 4-1.8 6.4-1.7l14.6.6c.7 0 .7.8 0 .8l-14.6.4c-2.2 0-4.2.4-5.8 1.1z"
                class="fill-[#e27a54] dark:fill-[#f0936e]"
            />

            <!-- Hubs, pedal, bell, headlight, reflector. -->
            <g class="fill-stone-600 dark:fill-stone-300">
                <circle cx="14" cy="44" r="1.3" />
                <circle cx="31" cy="46" r=".9" />
                <rect x="26.6" y="49.4" width="3.4" height="1.2" rx=".5" />
                <path d="M22.4 21.2a1.1 1.1 0 0 1 2.2 0z" />
            </g>
            <circle
                cx="50"
                cy="44"
                r=".7"
                class="fill-stone-600 dark:fill-stone-300"
            />
            <circle
                cx="18.6"
                cy="31.6"
                r="1.25"
                class="fill-[#f7eccf] stroke-stone-500 dark:stroke-stone-400"
                stroke-width=".5"
            />
            <rect
                x="61.71"
                y="36.05"
                width="1"
                height="1.8"
                rx=".3"
                class="fill-[#d9483b]"
                transform="rotate(-60 62.21 36.95)"
            />

            <!-- Sprung leather saddle. -->
            <path
                d="M33.2 23.4c1.8-1.3 5.8-1.6 8-.8.8.3.7 1.3-.1 1.6l-2.6.7c-1.6.4-3.4.4-5 .1-.8-.2-.9-1.1-.3-1.6z"
                class="fill-[#8a5a3b] dark:fill-[#b07a52]"
            />
            <path
                d="M34.2 23.2c1.8-.8 4.6-.9 6.4-.4"
                fill="none"
                stroke-width=".35"
                stroke-linecap="round"
                class="stroke-[#b98560] dark:stroke-[#d29b72]"
            />

            <!-- Wicker basket with a small bouquet. -->
            <g
                fill="none"
                stroke-linecap="round"
                stroke-width=".5"
                class="stroke-[#5f8f55] dark:stroke-[#8fbf7f]"
            >
                <path
                    d="M8.4 20.2c-.4-1.2-.8-2.2-1.6-3M11 20.2c0-1.4.2-2.8.6-4.2M13.6 20.2c.4-1 .8-1.8 1.6-2.6M10 20.2c-.2-.8-.4-1.4-.8-2"
                />
            </g>
            <g class="fill-[#7fa86f] dark:fill-[#9cc98a]">
                <ellipse
                    cx="6.6"
                    cy="19"
                    rx="1.5"
                    ry=".65"
                    transform="rotate(-35 6.6 19)"
                />
                <ellipse
                    cx="15.6"
                    cy="19.2"
                    rx="1.4"
                    ry=".6"
                    transform="rotate(30 15.6 19.2)"
                />
                <ellipse
                    cx="12.4"
                    cy="18.4"
                    rx="1"
                    ry=".45"
                    transform="rotate(60 12.4 18.4)"
                />
            </g>
            <g class="fill-[#f2a7a0]">
                <circle cx="6.4" cy="16.4" r=".75" />
                <circle cx="7.6" cy="16.6" r=".75" />
                <circle cx="7" cy="15.6" r=".75" />
                <circle cx="6.4" cy="17.4" r=".6" />
                <circle cx="7.6" cy="17.5" r=".6" />
            </g>
            <circle cx="7" cy="16.6" r=".45" class="fill-[#e0786d]" />
            <g class="fill-[#fff6e3]">
                <circle cx="11.1" cy="14.9" r=".8" />
                <circle cx="12.4" cy="15.3" r=".8" />
                <circle cx="11.8" cy="14.2" r=".8" />
                <circle cx="11.2" cy="16.2" r=".7" />
                <circle cx="12.4" cy="16.4" r=".7" />
            </g>
            <circle cx="11.8" cy="15.4" r=".55" class="fill-[#f0c45a]" />
            <g class="fill-[#f0c45a]">
                <circle cx="15.4" cy="17" r=".9" />
                <circle cx="9" cy="17.8" r=".6" />
            </g>
            <circle cx="15.4" cy="17" r=".35" class="fill-[#c98a2a]" />
            <path d="M5.2 20.4h13l-1.5 8.2H6.6z" class="fill-[#c99a5b]" />
            <path
                d="M5.6 22.4h12.2M5.9 24.4h11.6M6.3 26.4h10.8M8 20.6l.4 7.8M10.4 20.6l.1 7.8M12.8 20.6l-.1 7.8M15.2 20.6l-.4 7.8"
                fill="none"
                stroke-width=".35"
                class="stroke-[#a2753e]"
            />
            <path
                d="M4.9 20.4h13.6M6.5 28.6h10.4"
                fill="none"
                stroke-width=".9"
                stroke-linecap="round"
                class="stroke-[#a2753e]"
            />

            <!-- Wildflowers in front: daisies, lavender and buttercups. -->
            <g transform="translate(6 57.6) scale(1.6) translate(-6 -57.6)">
                <path
                    d="M3.6 57.6q-0.15 -2.4 -0.5 -4.8M5.4 57.6q0.09 -3.2 0.3 -6.4M6.8 57.6q0.21 -2 0.7 -4M8.6 57.6q-0.06 -1.5 -0.2 -3M4.6 57.6q-0.24 -1.6 -0.8 -3.2M1.2 57.6q-.1-1 -.6-1.8M2 57.6q.1-1.4-.2-2.4M2.7 57.6q.3-.9.8-1.5M9 57.6q-.1-1 -.6-1.8M9.8 57.6q.1-1.4-.2-2.4M10.5 57.6q.3-.9.8-1.5M10.2 57.6q-.1-1 -.6-1.8M11 57.6q.1-1.4-.2-2.4M11.7 57.6q.3-.9.8-1.5"
                    fill="none"
                    stroke-width=".42"
                    stroke-linecap="round"
                    class="stroke-[#6a9a5b] dark:stroke-[#8fc47e]"
                />
                <ellipse
                    cx="4.4"
                    cy="56.3"
                    rx="1.1"
                    ry="0.44"
                    transform="rotate(-35 4.4 56.3)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="6.2"
                    cy="56"
                    rx="1.1"
                    ry="0.44"
                    transform="rotate(40 6.2 56)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="8"
                    cy="56.7"
                    rx="0.9"
                    ry="0.36"
                    transform="rotate(-25 8 56.7)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="2.8"
                    cy="56.8"
                    rx="0.8"
                    ry="0.32"
                    transform="rotate(-50 2.8 56.8)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <g class="fill-[#fffaf0]">
                    <circle cx="3.9" cy="52.86" r="0.47" />
                    <circle cx="3.49" cy="52.29" r="0.47" />
                    <circle cx="2.79" cy="52.26" r="0.47" />
                    <circle cx="2.32" cy="52.78" r="0.47" />
                    <circle cx="2.44" cy="53.47" r="0.47" />
                    <circle cx="3.06" cy="53.81" r="0.47" />
                    <circle cx="3.71" cy="53.53" r="0.47" />
                </g>
                <circle cx="3.1" cy="53" r="0.47" class="fill-[#f0b83a]" />
                <g class="fill-[#9b86c9] dark:fill-[#b7a5e0]">
                    <ellipse cx="5.45" cy="50.4" rx=".42" ry=".55" />
                    <ellipse cx="5.95" cy="51.15" rx=".42" ry=".55" />
                    <ellipse cx="5.45" cy="51.9" rx=".42" ry=".55" />
                    <ellipse cx="5.95" cy="52.65" rx=".42" ry=".55" />
                    <ellipse cx="5.45" cy="53.4" rx=".42" ry=".55" />
                    <ellipse cx="5.95" cy="54.15" rx=".42" ry=".55" />
                </g>
                <g class="fill-[#f2a7a0]">
                    <circle cx="7.5" cy="53.24" r="0.42" />
                    <circle cx="6.97" cy="53.63" r="0.42" />
                    <circle cx="7.17" cy="54.25" r="0.42" />
                    <circle cx="7.83" cy="54.25" r="0.42" />
                    <circle cx="8.03" cy="53.63" r="0.42" />
                </g>
                <circle cx="7.5" cy="53.8" r="0.28" class="fill-[#e0786d]" />
                <g class="fill-[#f0c45a]">
                    <circle cx="8.4" cy="54.4" r="0.3" />
                    <circle cx="8.02" cy="54.68" r="0.3" />
                    <circle cx="8.16" cy="55.12" r="0.3" />
                    <circle cx="8.64" cy="55.12" r="0.3" />
                    <circle cx="8.78" cy="54.68" r="0.3" />
                </g>
                <circle cx="8.4" cy="54.8" r="0.2" class="fill-[#c98a2a]" />
                <g class="fill-[#f7c6d9]">
                    <circle cx="3.8" cy="54.2" r="0.3" />
                    <circle cx="3.42" cy="54.48" r="0.3" />
                    <circle cx="3.56" cy="54.92" r="0.3" />
                    <circle cx="4.04" cy="54.92" r="0.3" />
                    <circle cx="4.18" cy="54.48" r="0.3" />
                </g>
                <circle cx="3.8" cy="54.6" r="0.2" class="fill-[#e08aa8]" />
            </g>
            <g
                transform="translate(57.6 57.6) scale(1.45) translate(-57.6 -57.6)"
            >
                <path
                    d="M56.4 57.6q-0.12 -2 -0.4 -4M58 57.6q0.15 -2.8 0.5 -5.6M59.6 57.6q0.12 -1.6 0.4 -3.2M57.2 57.6q-0.18 -1.3 -0.6 -2.6M54.2 57.6q-.1-1 -.6-1.8M55 57.6q.1-1.4-.2-2.4M55.7 57.6q.3-.9.8-1.5M60.2 57.6q-.1-1 -.6-1.8M61 57.6q.1-1.4-.2-2.4M61.7 57.6q.3-.9.8-1.5"
                    fill="none"
                    stroke-width=".42"
                    stroke-linecap="round"
                    class="stroke-[#6a9a5b] dark:stroke-[#8fc47e]"
                />
                <ellipse
                    cx="57.2"
                    cy="56.2"
                    rx="1.1"
                    ry="0.44"
                    transform="rotate(35 57.2 56.2)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="59"
                    cy="56.6"
                    rx="0.9"
                    ry="0.36"
                    transform="rotate(-40 59 56.6)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <ellipse
                    cx="55.4"
                    cy="56.8"
                    rx="0.8"
                    ry="0.32"
                    transform="rotate(-30 55.4 56.8)"
                    class="fill-[#7fae6c] dark:fill-[#9cd08a]"
                />
                <g class="fill-[#f0c45a]">
                    <circle cx="56" cy="53.2" r="0.45" />
                    <circle cx="55.43" cy="53.61" r="0.45" />
                    <circle cx="55.65" cy="54.29" r="0.45" />
                    <circle cx="56.35" cy="54.29" r="0.45" />
                    <circle cx="56.57" cy="53.61" r="0.45" />
                </g>
                <circle cx="56" cy="53.8" r="0.3" class="fill-[#c98a2a]" />
                <g class="fill-[#fffaf0]">
                    <circle cx="59.34" cy="52.05" r="0.5" />
                    <circle cx="58.91" cy="51.45" r="0.5" />
                    <circle cx="58.17" cy="51.41" r="0.5" />
                    <circle cx="57.68" cy="51.97" r="0.5" />
                    <circle cx="57.81" cy="52.7" r="0.5" />
                    <circle cx="58.46" cy="53.05" r="0.5" />
                    <circle cx="59.14" cy="52.77" r="0.5" />
                </g>
                <circle cx="58.5" cy="52.2" r="0.5" class="fill-[#f0b83a]" />
                <g class="fill-[#9b86c9] dark:fill-[#b7a5e0]">
                    <ellipse cx="59.75" cy="53.4" rx=".42" ry=".55" />
                    <ellipse cx="60.25" cy="54.15" rx=".42" ry=".55" />
                    <ellipse cx="59.75" cy="54.9" rx=".42" ry=".55" />
                    <ellipse cx="60.25" cy="55.65" rx=".42" ry=".55" />
                </g>
                <g class="fill-[#f2a7a0]">
                    <circle cx="56.7" cy="54.8" r="0.3" />
                    <circle cx="56.32" cy="55.08" r="0.3" />
                    <circle cx="56.46" cy="55.52" r="0.3" />
                    <circle cx="56.94" cy="55.52" r="0.3" />
                    <circle cx="57.08" cy="55.08" r="0.3" />
                </g>
                <circle cx="56.7" cy="55.2" r="0.2" class="fill-[#e0786d]" />
            </g>
        </g>

        <!-- A red house-shaped mailbox on a thin post, a little to the right of the bike. -->
        <g transform="translate(74.4 44.2) scale(.95)">
            <ellipse
                cx=".4"
                cy=".2"
                rx="3.6"
                ry=".7"
                class="fill-stone-400/30 dark:fill-black/40"
            />
            <!-- Thin wooden post pushed into the ground, with grass at its foot. -->
            <path
                d="M-.6 .2-.5-12.6H.6L.7 .2z"
                class="fill-[#8a6448] dark:fill-[#a27a5a]"
            />
            <path
                d="M.2-11.8V-.4"
                fill="none"
                stroke-width=".3"
                class="stroke-[#6e4e38] dark:stroke-[#86634a]"
            />
            <path
                d="M-2.6 .3q-.2-1.6-.9-2.6M-1.6 .3q0-1.8-.5-3M1.6 .3q.2-1.6.8-2.6M2.6 .3q.4-1.2 1.1-1.8M-.8 .3q-.1-1-.5-1.6"
                fill="none"
                stroke-width=".5"
                stroke-linecap="round"
                class="stroke-[#6a9a5b] dark:stroke-[#8fc47e]"
            />
            <!-- Shelf the box sits on. -->
            <rect
                x="-2.8"
                y="-13.2"
                width="5.6"
                height=".9"
                rx=".2"
                class="fill-[#6e4e38] dark:fill-[#86634a]"
            />
            <!-- Box: front, side face turned slightly away, gable roof. -->
            <path
                d="M4.4-13.2 5.6-13.8V-20.2l-1.2.4z"
                class="fill-[#a92f28] dark:fill-[#c2403a]"
            />
            <path
                d="M-4.4-13.2V-19.8L0-23.6l4.4 3.8v6.6z"
                class="fill-[#d9433a] dark:fill-[#e85a4f]"
            />
            <path
                d="M-5.6-19.4 0-24.4l5.6 5"
                fill="none"
                stroke-width="1.3"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="stroke-[#8f2620] dark:stroke-[#b8352d]"
            />
            <path
                d="M0-24.4l1.4-.5 5.4 4.8-1.2.7"
                class="fill-[#8f2620] dark:fill-[#b8352d]"
            />
            <path
                d="M-3.4-14.2v-5.2l1.6-1.4"
                fill="none"
                stroke-width=".55"
                stroke-linecap="round"
                stroke-linejoin="round"
                class="stroke-[#ec7a6f]"
                opacity=".7"
            />
            <!-- Mail slot, envelope badge. -->
            <rect
                x="-2.4"
                y="-19.4"
                width="4.8"
                height=".9"
                rx=".45"
                class="fill-[#3a2a28]"
            />
            <circle cx="0" cy="-16" r="1.6" class="fill-[#fff4e6]" />
            <rect
                x="-.95"
                y="-16.6"
                width="1.9"
                height="1.25"
                rx=".15"
                fill="none"
                stroke-width=".26"
                class="stroke-[#d9433a]"
            />
            <path
                d="M-.95-16.6 0-15.9l.95-.7"
                fill="none"
                stroke-width=".26"
                stroke-linejoin="round"
                class="stroke-[#d9433a]"
            />
            <!-- A little flag raised on the side. -->
            <path
                d="M5.4-14.6V-20"
                fill="none"
                stroke-width=".4"
                stroke-linecap="round"
                class="stroke-stone-500 dark:stroke-stone-400"
            />
            <path d="M5.4-20h2.2l-.5.75.5.75H5.4z" class="fill-[#f0c45a]" />
        </g>
    </svg>
</template>
