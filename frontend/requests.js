// أزرار الاستعارة والشراء في index.php: بتبعت الطلب من غير ما تفتح صفحة الكتاب
(function () {
  var toastEl = document.getElementById("toast");
  var timer = null;

  function toast(message, type) {
    if (!toastEl) return;
    toastEl.textContent = message;
    toastEl.className = "toast show " + (type === "error" ? "toast-error" : "toast-success");
    clearTimeout(timer);
    timer = setTimeout(function () { toastEl.className = "toast"; }, 4000);
  }

  function setBadge(card, selector, cls, text) {
    var badge = card.querySelector(selector);
    if (!badge) return;
    badge.className = "badge " + cls + " " + selector.slice(1);
    badge.textContent = text;
  }

  function markDone(btn) {
    var card = btn.closest(".book");
    btn.disabled = true;
    if (card) card.classList.add("has-request");
    if (btn.dataset.type === "borrow") {
      btn.innerHTML = '<i class="fa-solid fa-hourglass-half"></i> تم طلب الاستعارة';
      if (card) setBadge(card, ".js-loan-badge", "badge-mine", "طلب استعارتك قيد الانتظار");
    } else {
      btn.innerHTML = '<i class="fa-solid fa-hourglass-half"></i> تم طلب الشراء';
      if (card) setBadge(card, ".js-buy-badge", "badge-mine", "طلب شرائك قيد الانتظار");
    }
  }

  document.addEventListener("click", function (e) {
    var btn = e.target.closest(".js-request");
    if (!btn || btn.disabled) return;

    btn.disabled = true;
    var data = new FormData();
    data.append("book_id", btn.dataset.book);

    fetch(btn.dataset.url, {
      method: "POST",
      body: data,
      headers: { "X-Requested-With": "fetch" },
      credentials: "same-origin"
    })
      .then(function (res) {
        if (res.status === 401) { window.location.href = "login.php"; throw new Error("auth"); }
        return res.json();
      })
      .then(function (r) {
        toast(r.message, r.ok ? "success" : "error");
        if (r.ok) { markDone(btn); } else { btn.disabled = false; }
      })
      .catch(function (err) {
        if (err.message === "auth") return;
        toast("حصل خطأ، حاول تاني", "error");
        btn.disabled = false;
      });
  });

  // لو الصفحة اتفتحت من رد عادي (من غير JavaScript)
  var notices = {
    borrow_ok: ["تم إرسال طلب الاستعارة بنجاح، هيجيلك رد أول ما الأدمن يوافق ✅", "success"],
    buy_ok: ["تم إرسال طلب الشراء بنجاح، هيجيلك رد أول ما الأدمن يوافق ✅", "success"],
    borrow_exists: ["إنت بعتّ طلب استعارة للكتاب ده قبل كده", "error"],
    buy_already_requested: ["إنت بعتّ طلب شراء للكتاب ده قبل كده", "error"],
    borrow_own: ["مينفعش تستعير كتابك انت", "error"],
    buy_own_book: ["مينفعش تشتري كتابك انت", "error"],
    borrow_unavailable: ["الكتاب ده مش متاح حاليًا", "error"],
    buy_unavailable: ["الكتاب ده مش متاح للشراء حاليًا", "error"]
  };
  var notice = new URLSearchParams(window.location.search).get("notice");
  if (notice && notices[notice]) {
    toast(notices[notice][0], notices[notice][1]);
    if (window.history.replaceState) {
      window.history.replaceState(null, "", window.location.pathname);
    }
  }
})();
