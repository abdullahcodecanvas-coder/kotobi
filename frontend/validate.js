

document.addEventListener("DOMContentLoaded", function () {
  var emailRe = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/;

  document.querySelectorAll("form").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      var ok = true;

      form.querySelectorAll("input, select, textarea").forEach(function (f) {
        var v = (f.value || "").trim();
        if (f.type === "hidden") return;

        if (f.required && v === "") { alert("من فضلك كمّل كل الحقول"); ok = false; return; }

        if (f.name === "email" && v && !emailRe.test(v)) {
          alert("الإيميل غير صحيح، اكتبه بالشكل name@gmail.com");
          ok = false;
        }
        if (f.name === "password" && v && v.length < 6) {
          alert("الباسورد لازم 6 حروف على الأقل");
          ok = false;
        }
        if (f.name === "price" && v && (isNaN(v) || Number(v) < 0 || Number(v) > 999999)) {
          alert("السعر لازم رقم بين 0 و 999999");
          ok = false;
        }
      });

      if (!ok) e.preventDefault();
    });
  });
});