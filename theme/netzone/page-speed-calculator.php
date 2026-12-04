<?php
/**
 * Template Name: Speed Calculator
 * (auto-used when the page slug is "speed-calculator")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>স্পিড ক্যালকুলেটর</b></div>
    <h1 class="bn" data-fx="rise3d">কত Mbps দরকার? <span style="color:var(--green-2)">হিসাব করুন</span></h1>
    <p class="bn" data-fx="rise">কতজন ব্যবহার করবেন আর কী কী চালাবেন, এটুকু বললেই যথেষ্ট। কোন প্যাকেজ আপনার জন্য ঠিক, নিচেই দেখিয়ে দেবে।</p>
  </div>
</section>

<!-- ═══════════ CALCULATOR ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="tabs" data-fx="rise">
      <a class="tab bn" href="<?php echo esc_url( home_url('/speed-test/') ); ?>">⚡ স্পিড টেস্ট</a>
      <a class="tab active bn" href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>">🧮 স্পিড ক্যালকুলেটর</a>
    </div>

    <div class="form-card" style="max-width:860px;margin:0 auto" data-fx="rise3d">
      <h3 class="bn">🧮 ইন্টারনেট স্পিড ক্যালকুলেটর</h3>
      <div class="frow">
        <div class="field">
          <label class="bn" for="sc-users">কতজন ব্যবহার করবেন?</label>
          <input type="number" id="sc-users" min="1" max="100" value="4">
        </div>
        <div class="field">
          <label class="bn" for="sc-devices">মোট ডিভাইস কতটি? (ফোন, টিভি, ল্যাপটপ, ক্যামেরা)</label>
          <input type="number" id="sc-devices" min="1" max="100" value="6">
        </div>
      </div>

      <div class="field" style="margin-bottom:16px">
        <label class="bn">বাসায় বা অফিসে যা যা চলে, টিক দিন</label>
        <div class="chk-grid bn">
          <label class="chk"><input type="checkbox" id="sc-browse" checked><span class="box"></span>ওয়েব ব্রাউজিং ও সোশ্যাল মিডিয়া</label>
          <label class="chk"><input type="checkbox" id="sc-stream" checked><span class="box"></span>ভিডিও স্ট্রিমিং</label>
          <label class="chk"><input type="checkbox" id="sc-game"><span class="box"></span>অনলাইন গেমিং</label>
          <label class="chk"><input type="checkbox" id="sc-call"><span class="box"></span>ভিডিও কল</label>
          <label class="chk"><input type="checkbox" id="sc-work"><span class="box"></span>রিমোট ওয়ার্ক / অনলাইন ক্লাস</label>
          <label class="chk"><input type="checkbox" id="sc-cctv"><span class="box"></span>সিসিটিভি (অনলাইনে দেখা)</label>
          <label class="chk"><input type="checkbox" id="sc-dl"><span class="box"></span>বড় ফাইল ডাউনলোড</label>
        </div>
      </div>

      <div class="frow">
        <div class="field">
          <label class="bn" for="sc-quality">স্ট্রিমিং কোয়ালিটি</label>
          <select id="sc-quality" class="bn">
            <option value="hd" selected>HD (৭২০p/১০৮০p)</option>
            <option value="uhd">৪কে (2160p)</option>
          </select>
        </div>
        <div class="field" style="display:flex;align-items:flex-end">
          <button type="button" id="sc-btn" class="btn btn-green btn-lg bn" style="width:100%">হিসাব করুন →</button>
        </div>
      </div>

      <div class="calc-result bn" id="sc-result" aria-live="polite">
        <span class="kick" style="color:var(--green-2)">আপনার জন্য রেকমেন্ডেড</span>
        <div class="pkg-reco" id="sc-pkg"></div>
        <div class="calc-kpis">
          <div class="calc-kpi"><b id="sc-need"></b><span>আনুমানিক প্রয়োজন</span></div>
          <div class="calc-kpi"><b id="sc-price"></b><span>মাসিক খরচ</span></div>
          <div class="calc-kpi"><b id="sc-usage"></b><span>আনুমানিক মাসিক ব্যবহার</span></div>
        </div>
        <p class="calc-why" id="sc-why"></p>
        <p class="mt-2" style="display:flex;gap:12px;flex-wrap:wrap">
          <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-green bn">প্যাকেজটি দেখুন</a>
          <a href="<?php echo esc_url( home_url('/contact/') ); ?>" class="btn btn-ghost bn" style="border-color:var(--line);color:var(--text)">সংযোগ নিতে যোগাযোগ</a>
        </p>
      </div>

      <p class="form-note bn">হিসাবটি আনুমানিক। একসাথে সবাই সব কিছু চালায় না ধরে নিয়ে গড় ব্যস্ততা ও ২৫% হেডরুম যোগ করা হয়েছে। দ্বিধায় থাকলে কল করুন: <?php echo esc_html( nz_opt('general_phone') ); ?></p>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">লাইনের আসল স্পিড জানতে চান?</h2>
      <p class="bn">৩০ সেকেন্ডের স্পিড টেস্টে ডাউনলোড, আপলোড, পিং সব দেখে নিন।</p>
      <div class="btns">
        <a href="<?php echo esc_url( home_url('/speed-test/') ); ?>" class="btn btn-green btn-lg bn">⚡ স্পিড টেস্ট করুন</a>
        <a href="<?php echo esc_url( home_url('/packages/') ); ?>" class="btn btn-white btn-lg bn">প্যাকেজ দেখুন</a>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  "use strict";
  var btn = document.getElementById("sc-btn");
  if (!btn) return;

  var LADDER = [
    [20, "স্টার্টার", 400], [30, "বেসিক", 500], [50, "স্ট্যান্ডার্ড", 600],
    [60, "সিলভার", 700], [80, "গোল্ড", 800], [100, "প্লাটিনাম", 1000],
    [130, "ডায়মন্ড", 1200], [150, "স্যাফায়ার", 1500], [200, "স্টার", 2000]
  ];
  var ACT = {
    browse: { rate: 1.5, gb: 10,  label: "ব্রাউজিং" },
    stream: { rate: 5,   gb: 60,  label: "HD স্ট্রিমিং" },
    game:   { rate: 8,   gb: 30,  label: "অনলাইন গেমিং" },
    call:   { rate: 3.5, gb: 20,  label: "ভিডিও কল" },
    work:   { rate: 5,   gb: 50,  label: "রিমোট ওয়ার্ক" },
    cctv:   { rate: 3,   gb: 80,  label: "সিসিটিভি" },
    dl:     { rate: 25,  gb: 120, label: "বড় ডাউনলোড" }
  };

  function bn(n) { return String(n); }

  btn.addEventListener("click", function () {
    var users = Math.max(1, parseInt(document.getElementById("sc-users").value, 10) || 1);
    var devices = Math.max(1, parseInt(document.getElementById("sc-devices").value, 10) || 1);
    var uhd = document.getElementById("sc-quality").value === "uhd";

    var sel = [];
    for (var key in ACT) {
      var el = document.getElementById("sc-" + key);
      if (el && el.checked) {
        var a = { key: key, rate: ACT[key].rate, gb: ACT[key].gb, label: ACT[key].label };
        if (key === "stream" && uhd) { a.rate = 20; a.gb = 200; a.label = "৪কে স্ট্রিমিং"; }
        sel.push(a);
      }
    }
    var out = document.getElementById("sc-result");
    if (!sel.length) {
      out.classList.add("show");
      document.getElementById("sc-pkg").textContent = "কিছু বাছাই করুন";
      document.getElementById("sc-why").textContent = "কমপক্ষে একটি কাজ টিক দিন, তারপর আবার হিসাব করুন।";
      document.getElementById("sc-need").textContent = "–";
      document.getElementById("sc-price").textContent = "–";
      document.getElementById("sc-usage").textContent = "–";
      return;
    }

    // effective concurrent users
    var u = Math.min(users, devices);
    var conc = Math.max(1, Math.ceil(u * 0.7));
    // heaviest activity at full rate, others partially overlap
    var rates = sel.map(function (a) { return a.rate; });
    var maxRate = Math.max.apply(null, rates);
    var sum = rates.reduce(function (x, y) { return x + y; }, 0);
    var perUserPeak = maxRate + 0.35 * (sum - maxRate);
    var need = perUserPeak * conc * 1.25; // 25% headroom
    need = Math.round(need);

    // pick package
    var pick = null, i;
    for (i = 0; i < LADDER.length; i++) {
      if (LADDER[i][0] >= need) { pick = i; break; }
    }
    var over = false;
    if (pick === null) { pick = LADDER.length - 1; over = true; }
    // value fix: if a faster tier costs the same or less, take it
    var switched = null;
    for (i = pick + 1; i < LADDER.length; i++) {
      if (LADDER[i][2] <= LADDER[pick][2]) { switched = LADDER[pick]; pick = i; }
    }
    var pkg = LADDER[pick];

    // monthly usage estimate
    var gbTotal = 0;
    sel.forEach(function (a) { gbTotal += a.gb; });
    gbTotal = Math.round(gbTotal * users * 0.8 / 10) * 10;
    if (gbTotal < 20) gbTotal = 20;

    var heaviest = sel.reduce(function (a, b) { return a.rate >= b.rate ? a : b; });
    var labels = sel.map(function (a) { return a.label; }).join(", ");

    document.getElementById("sc-pkg").textContent = pkg[1] + " (" + pkg[0] + " Mbps)";
    document.getElementById("sc-need").textContent = "~" + bn(need) + " Mbps";
    document.getElementById("sc-price").textContent = "৳" + pkg[2] + "/মাস";
    document.getElementById("sc-usage").textContent = "~" + bn(gbTotal) + " GB";

    var why = "আপনার " + bn(users) + " জন ব্যবহারকারী ও " + bn(devices) + " ডিভাইসের মধ্যে একসাথে সক্রিয় ধরা হয়েছে " + bn(conc) + " জনকে। " +
      "বাছাই করা কাজ: " + labels + "। সবচেয়ে ভারী কাজ (" + heaviest.label + ") পুরো গতি পায়, বাকিগুলো আংশিক ওভারল্যাপ করে। " +
      "২৫% হেডরুম যোগ করে দরকার দাঁড়ায় প্রায় " + bn(need) + " Mbps, তাই " + pkg[1] + " প্যাকেজটি (" + pkg[0] + " Mbps, ৳" + pkg[2] + "/মাস) আপনার জন্য যথেষ্ট।";
    if (switched) {
      why += " লক্ষ্য করুন: " + switched[1] + " (" + switched[0] + " Mbps, ৳" + switched[2] + ") দিয়েও চলত, কিন্তু " + pkg[1] + " একই বা কম দামে বেশি স্পিড দেয়।";
    }
    if (over) {
      why += " আপনার চাহিদা আমাদের সর্বোচ্চ হোম প্যাকেজ ছাড়িয়ে গেছে। কর্পোরেট বা ডেডিকেটেড লাইনের জন্য সরাসরি কথা বলুন: <?php echo esc_html( nz_opt('general_phone') ); ?>।";
    }
    document.getElementById("sc-why").textContent = why;

    out.classList.add("show");
    out.scrollIntoView({ behavior: "smooth", block: "nearest" });
  });
})();
</script>

<?php get_footer(); ?>
