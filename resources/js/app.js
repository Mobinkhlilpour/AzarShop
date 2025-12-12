// resources/js/app.js — نسخه نهایی، تمیز و 100% کارکرده

import './bootstrap';
import '../css/app.css';

// SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

// ==================== Swiper فقط یک بار! ====================
import { Swiper } from 'swiper';
import { Navigation, Autoplay, Pagination } from 'swiper/modules';

// استایل‌های ضروری (فقط یک بار!)
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

// فعال‌سازی اسلایدر محصولات جدید (فقط یک بار!)
document.addEventListener('DOMContentLoaded', () => {
    new Swiper('.productsSwiper', {
        modules: [Navigation], // فقط Navigation کافیه (Autoplay رو بعداً می‌تونی اضافه کنی)

        slidesPerView: 2,
        spaceBetween: 10,
        grabCursor: true,
        loop: false, // اگر تعداد محصول کمه false باشه بهتره

        navigation: {
            nextEl: '.products-next',  // دقیقاً همون کلاسی که توی HTML داری
            prevEl: '.products-prev',
        },

        breakpoints: {
            640:  { slidesPerView: 2,  spaceBetween: 15 },
            768:  { slidesPerView: 3,  spaceBetween: 20 },
            1024: { slidesPerView: 4,  spaceBetween: 20 },
            1280: { slidesPerView: 5,  spaceBetween: 25 },
        },
    });
    new Swiper('.productsSwiper-2', {
        modules: [Navigation], // فقط Navigation کافیه (Autoplay رو بعداً می‌تونی اضافه کنی)

        slidesPerView: 2,
        spaceBetween: 10,
        grabCursor: true,
        loop: false, // اگر تعداد محصول کمه false باشه بهتره

        navigation: {
            nextEl: '.products-special-next',  // دقیقاً همون کلاسی که توی HTML داری
            prevEl: '.products-special-prev',
        },

        breakpoints: {
            640:  { slidesPerView: 2,  spaceBetween: 15 },
            768:  { slidesPerView: 3,  spaceBetween: 20 },
            1024: { slidesPerView: 4,  spaceBetween: 20 },
            1280: { slidesPerView: 5,  spaceBetween: 25 },
        },
    });




    new Swiper('.category-Swiper', {
        modules: [Navigation],

        slidesPerView: 2,
        spaceBetween: 8,
        grabCursor: true,
        loop: false,

        navigation: {
            nextEl: '.category-next',
            prevEl: '.category-prev',
        },

        breakpoints: {
            640:  { slidesPerView: 3,  spaceBetween: 10 },
            768:  { slidesPerView: 4,  spaceBetween: 12 },
            1024: { slidesPerView: 6,  spaceBetween: 12 },
            1280: { slidesPerView: 7,  spaceBetween: 14 },
        },
    });



});
