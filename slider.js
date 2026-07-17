const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

let current = 0;
let slideInterval;

function showSlide(index) {
    // إزالة الكلاس النشط من جميع الصور والدوائر
    slides.forEach(slide => slide.classList.remove("active"));
    dots.forEach(dot => dot.classList.remove("active"));

    // إضافة الكلاس النشط للصورة والدائرة الحالية
    slides[index].classList.add("active");
    dots[index].classList.add("active");

    current = index;
}

// دالة لتشغيل وإعادة ضبط العداد التلقائي (كل 4 ثوانٍ)
function startAutoSlide() {
    clearInterval(slideInterval); // تنظيف العداد السابق لمنع التداخل
    slideInterval = setInterval(() => {
        current = (current + 1) % slides.length;
        showSlide(current);
    }, 4000); 
}

// زر الصورة التالية
document.querySelector(".next").addEventListener("click", () => {
    current = (current + 1) % slides.length;
    showSlide(current);
    startAutoSlide(); // إعادة تشغيل الـ 4 ثوانٍ من جديد
});

// زر الصورة السابقة
document.querySelector(".prev").addEventListener("click", () => {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
    startAutoSlide(); // إعادة تشغيل الـ 4 ثوانٍ من جديد
});

// التحكم عن طريق الدوائر السفلية
dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
        showSlide(index);
        startAutoSlide(); // إعادة تشغيل الـ 4 ثوانٍ من جديد
    });
});

// تشغيل العداد التلقائي فور تحميل الصفحة
startAutoSlide();