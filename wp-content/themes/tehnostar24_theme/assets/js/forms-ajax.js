(function ($) {
  function formus1() {
    $.ajax({
      type: 'POST',
      url: '/ajx_form.php',
      data: 'formus1=1&hash=' + Math.random(),
      timeout: 10000,
      cache: false,
      error: function () {},
      success: function (html) {
        $('#formus1').html(html);
      }
    });
  }

  function formus2() {
    $.ajax({
      type: 'POST',
      url: '/ajx_form.php',
      data: 'formus2=1&hash=' + Math.random(),
      timeout: 10000,
      cache: false,
      error: function () {},
      success: function (html) {
        $('#formus2').html(html);
      }
    });
  }

  function formus3() {
    $.ajax({
      type: 'POST',
      url: '/ajx_form.php',
      data: 'formus3=1&hash=' + Math.random(),
      timeout: 10000,
      cache: false,
      error: function () {},
      success: function (html) {
        $('#formus3').html(html);
      }
    });
  }

  function formus4() {
    $.ajax({
      type: 'POST',
      url: '/ajx_form.php',
      data: 'formus4=1&hash=' + Math.random(),
      timeout: 10000,
      cache: false,
      error: function () {},
      success: function (html) {
        $('body').append(html);
      }
    });
  }

  $(function () {
    if ($('#formus1 .wpcf7').length === 0) {
      formus1();
    }
    if ($('#formus2 .wpcf7').length === 0) {
      formus2();
    }
    formus3();
    setTimeout(formus4, 1000);
  });
})(jQuery);
