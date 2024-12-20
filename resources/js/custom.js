require('./bootstrap');

// // Additional Custom Scripts
// // document.addEventListener("DOMContentLoaded", function(){
// //     // Auto Hide Nav Bar on Scroll Event
// //     el_autohide = document.querySelector('.autohide');

// //     // add padding-top to bady (if necessary)
// //     navbar_height = document.querySelector('.navbar').offsetHeight;
// //     // document.body.style.paddingTop = navbar_height + 'px';

// //     // if(el_autohide){
// //     // var last_scroll_top = 0;
// //     // window.addEventListener('scroll', function() {
// //     //     let scroll_top = window.scrollY;
// //     //     if(scroll_top < last_scroll_top) {
// //     //         el_autohide.classList.remove('scrolled-down');
// //     //         el_autohide.classList.add('scrolled-up');
// //     //     }
// //     //     else {
// //     //         el_autohide.classList.remove('scrolled-up');
// //     //         el_autohide.classList.add('scrolled-down');
// //     //     }
// //     //     last_scroll_top = scroll_top;

// //     //     if (scroll_top == 0){
            
// //     //     }
// //     // }); 
// //     // // window.addEventListener
// //     // }
// //     // if
// // }); 

// window.onscroll = function() {
//     // "use strict";
//     // if (document.body.scrollTop >= 100 || document.documentElement.scrollTop >= 100) {
//     //     el_autohide.classList.add("scrolled-down");
//     // } else {
//     //     el_autohide.classList.remove("scrolled-down");
//     // }
// };
// // DOMContentLoaded  end

// // Mobile Nav Bar Script
// (function() {
//     // const navbarMobileToggler = document.getElementById("navbarMobileToggler");
//     // const navbarSupportedContent = document.getElementById("navbarSupportedContent");
//     // var navbarBg = document.querySelector('.navbar-bg');
//     // var navLinkMobile1 = document.querySelector('.nav-link-mobile1');
//     // var navLinkMobile2 = document.querySelector('.nav-link-mobile2');
//     // var navLinkMobile3 = document.querySelector('.nav-link-mobile3');
//     // var navLinkMobile4 = document.querySelector('.nav-link-mobile4');
    
//     // navbarMobileToggler.addEventListener("click", function(){
//     //     navbarBg.classList.toggle('color-changed');
//     // });

//     // navLinkMobile1.addEventListener("click", function(){
//     //     navbarBg.classList.toggle('color-changed');
//     //     navbarSupportedContent.classList.toggle('show')
//     // });

//     // navLinkMobile2.addEventListener("click", function(){
//     //     navbarBg.classList.toggle('color-changed');
//     //     navbarSupportedContent.classList.toggle('show')
//     // });

//     // navLinkMobile3.addEventListener("click", function(){
//     //     navbarBg.classList.toggle('color-changed');
//     //     navbarSupportedContent.classList.toggle('show')
//     // });

//     // navLinkMobile4.addEventListener("click", function(){
//     //     navbarBg.classList.toggle('color-changed');
//     //     navbarSupportedContent.classList.toggle('show')
//     // });

//     // var navbarMobile = document.getElementById("navbarMobile");

//     // document.addEventListener('click', function(event) {
//     //   var isClickInside = navbarMobile.contains(event.target);
    
//     //   if (!isClickInside) {
//     //     if (navbarSupportedContent.classList.contains('show')) {
//     //         navbarBg.classList.toggle('color-changed');
//     //         navbarSupportedContent.classList.toggle('show');
//     //     }
//     //   }
//     // });


//     // // OPEN MODAL via URL
//     // var urlVal = location.hash;
//     // var contactUsModal = new bootstrap.Modal(document.getElementById('contactUsModal'), {})
//     // // console.log(urlVal);

//     // function popContactUs() {
//     //     contactUsModal.show();
//     // }

//     // if (urlVal.substring(1) == 'contact') {
//     //     popContactUs();
//     // }

// })();

// // Loading Screen Script
// window.onload = function() {
//     var preloader = document.getElementsByClassName('preloader')[0];

//     preloader.className += ' fade';

//     setTimeout(function(){
//         preloader.style.display = 'none';
//     }, 300);

// };

// // Search Select Feature
// $(function() {
//     // $('.select-form-option').select2({
//     //     width: 'resolve'
//     // });

//     // $('.select-form-option-MTM').select2({
//     //     width: 'resolve'
//     // });
// });
