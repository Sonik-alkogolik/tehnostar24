(function ($) {
// sliders

var swiper = new Swiper(".banner_slider", {
   pagination: {
      el: ".swiper-pagination",
      type: "custom",
      renderCustom: function (swiper, current, total) {
         return ('<span>0' + current + '</span>').padStart(2, "0") + '<span> / </span>' + ('<span>0' + total + '').padStart(2, "0");
      },

   },
   navigation: {
      nextEl: ".banner_arr_nxt",
      prevEl: ".banner_arr_prv",
   },
});

var swiper = new Swiper(".catalog_slider", {
   spaceBetween: 30,
   slidesPerView: 'auto',

});

var swiper = new Swiper(".blog_slider", {
   spaceBetween: 30,
   slidesPerView: 'auto',

});

var swiper = new Swiper(".photo_slider", {
   
   pagination: {
      clickable: true,
     el: ".swiper-pagination",
   },


 });


 var galleryThumbs = new Swiper('.gallery-thumbs', {
   spaceBetween: 23,
   centeredSlides: false,
   slidesPerView: 'auto',
   freeMode: true,
   watchSlidesProgress: true,
 });

 var swiper2 = new Swiper(".product_media_slider", {
   slidesPerView: 1,
   spaceBetween: 30,
   pagination: {
      clickable: true,
     el: ".swiper-pagination",
   }, 
   thumbs: {
      swiper: galleryThumbs,
    },
 });

// fixed header
$(window).scroll(function () {
   var height = $(window).scrollTop();

   if (height > 50) {
      $('.header').addClass('header-fixed');
      $('.main').addClass('padding');
   } else {
      $('.header').removeClass('header-fixed');
      $('.main').removeClass('padding');
   }

});

// burger
$('.menu-burger__header').click(function () {
   $('.menu-burger__header').toggleClass('open-menu');
   $('.links_group').toggleClass('open-menu');
   $('html').toggleClass('fixed-page');
});

// click
$('#btn').click(function() {
   let title = $('#product_title').text();
   $('#modal_title').text('Заказать ' + title);
   Fancybox.show([{
      src: "#hidden_ord",
   }, ]);
 });

// map
$( document ).ready(function() {
    
   ymaps.ready(function () {
       var myMap = new ymaps.Map('map', {
               center: [55.755864, 37.617698],
               zoom: 5
           }, {
               searchControlProvider: 'yandex#search'
         }),
         
   
           // Создаём макет содержимого.
           MyIconContentLayout = ymaps.templateLayoutFactory.createClass(
               '<div style="color: #FFFFFF; font-weight: bold;">$[properties.iconContent]</div>'
           ),
   
           myPlacemark = new ymaps.Placemark(myMap.getCenter(), {
               hintContent: ''
           }, {
               // Опции.
               // Необходимо указать данный тип макета.
               iconLayout: 'default#image',
               // Своё изображение иконки метки.
               iconImageHref: '/img/map_pointer_sm.png',
               // Размеры метки.
               iconImageSize: [29, 32],
               // Смещение левого верхнего угла иконки относительно
               // её "ножки" (точки привязки).
               iconImageOffset: [0, 0]
           })
         myMap.controls.remove('geolocationControl');
         myMap.controls.remove('searchControl');
         myMap.controls.remove('trafficControl');
         myMap.controls.remove('typeSelector');
         myMap.controls.remove('fullscreenControl');
         myMap.controls.remove('rulerControl');
         /* myMap.behaviors.disable(['scrollZoom']); */
       myMap.geoObjects.add(myPlacemark);
       myMap.geoObjects.add(new ymaps.Placemark([56.129057, 40.406635], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([54.193122, 37.617348], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([56.859625, 35.911860], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([51.660786, 39.200269], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
   
       myMap.geoObjects.add(new ymaps.Placemark([57.626559, 39.893813], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([56.326797, 44.006516], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([55.796127, 49.106414], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
   
       myMap.geoObjects.add(new ymaps.Placemark([53.243562, 34.363425], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([54.782635, 32.045287], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([53.195878, 50.100202], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       myMap.geoObjects.add(new ymaps.Placemark([51.768205, 55.096964], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
   
       myMap.geoObjects.add(new ymaps.Placemark([55.741272, 52.403662], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [29, 32] }));
       

      $(".goto").click(function(e) {
         var lat = parseFloat($(this).attr('data-lat'));
         var lon = parseFloat($(this).attr('data-ling'));
         myMap.setCenter([lat, lon])
      })
   });
   });

   $( document ).ready(function() {
    
      ymaps.ready(function () {
          var myMap = new ymaps.Map('map1', {
                  center: [55.814942, 37.761752],
                  zoom: 10
              }, {
                  searchControlProvider: 'yandex#search'
            }),
            
      
              // Создаём макет содержимого.
              MyIconContentLayout = ymaps.templateLayoutFactory.createClass(
                  '<div style="color: #FFFFFF; font-weight: bold;">$[properties.iconContent]</div>'
              ),
      
              myPlacemark = new ymaps.Placemark(myMap.getCenter(), {
                  hintContent: ''
              }, {
                  // Опции.
                  // Необходимо указать данный тип макета.
                  iconLayout: 'default#image',
                  // Своё изображение иконки метки.
                  iconImageHref: '/img/map_pointer.svg',
                  // Размеры метки.
                  iconImageSize: [66, 75],
                  // Смещение левого верхнего угла иконки относительно
                  // её "ножки" (точки привязки).
                  iconImageOffset: [0, 0]
              })
            myMap.controls.remove('geolocationControl');
            myMap.controls.remove('searchControl');
            myMap.controls.remove('trafficControl');
            myMap.controls.remove('typeSelector');
            myMap.controls.remove('fullscreenControl');
            myMap.controls.remove('rulerControl');
            /* myMap.behaviors.disable(['scrollZoom']); */
          myMap.geoObjects.add(myPlacemark);
          myMap.geoObjects.add(new ymaps.Placemark([55.784450, 38.444858], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.854476, 38.441866], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.780340, 38.650976], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.746436, 38.009049], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
      
          myMap.geoObjects.add(new ymaps.Placemark([55.797007, 37.938118], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.812206, 38.183143], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.760515, 37.855150], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
      
          myMap.geoObjects.add(new ymaps.Placemark([55.805842, 38.981601], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.909665, 37.736132], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.918953, 37.815211], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
          myMap.geoObjects.add(new ymaps.Placemark([55.920220, 37.991532], {hintContent: ''}, {iconLayout: 'default#image', iconImageHref: '/img/map_pointer_sm.png', iconImageSize: [20, 25] }));
      
         $(".goto").click(function(e) {
            var lat = parseFloat($(this).attr('data-lat'));
            var lon = parseFloat($(this).attr('data-ling'));
            myMap.setCenter([lat, lon])
         })
      });
      });
})(jQuery);

