/* Lokal: obaveštenje posle dodavanja u korpu i najraniji datum dostave. */
(function () {
  if (window.jQuery) {
    var tm;
    jQuery(document.body).on("added_to_cart", function () {
      var t = document.getElementById("mp-toast"); if (!t) return;
      t.classList.add("on"); clearTimeout(tm); tm = setTimeout(function () { t.classList.remove("on"); }, 1800);
    });
  }
  // Datum dostave (funkcija delivery_date): ne može pre danas, po vremenu posetioca.
  var d = document.getElementById("cd_delivery_date");
  if (d) {
    var n = new Date(), p = function (x) { return (x < 10 ? "0" : "") + x; };
    d.min = n.getFullYear() + "-" + p(n.getMonth() + 1) + "-" + p(n.getDate());
  }
})();
