<template>
    <svg viewBox="0 0 40 40" aria-hidden="true">
        <g fill="currentColor">
            <ellipse v-for="n in 8" :key="n" cx="20" cy="10" rx="5.8" ry="9.8" :transform="'rotate(' + n * 45 + ' 20 20)'" />
        </g>
        <circle cx="20" cy="20" r="7.5" fill="#ffcf66" />
    </svg>
</template>
