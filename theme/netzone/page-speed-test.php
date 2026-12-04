<?php
/**
 * Template Name: Speed Test
 * (auto-used when the page slug is "speed-test")
 *
 * @package netzone
 */

get_header();
?>
<!-- ═══════════ PAGE HERO ═══════════ -->
<section class="page-hero">
  <div class="bg-grid"></div>
  <div class="wrap">
    <div class="crumb bn" data-fx="drop"><a href="<?php echo esc_url( home_url('/') ); ?>">হোম</a> <span class="sep">/</span> <b>স্পিড টেস্ট</b></div>
    <h1 class="bn" data-fx="rise3d">ইন্টারনেট <span style="color:var(--green-2)">স্পিড টেস্ট</span></h1>
    <p class="bn" data-fx="rise">ডাউনলোড, আপলোড, পিং, জিটার আর প্যাকেট লস। এক ক্লিকে আপনার লাইনের আসল চেহারা।</p>
  </div>
</section>

<!-- ═══════════ SPEED TEST ═══════════ -->
<section class="section on-paper fx3d">
  <div class="wrap">
    <div class="tabs" data-fx="rise">
      <a class="tab active bn" href="<?php echo esc_url( home_url('/speed-test/') ); ?>">⚡ স্পিড টেস্ট</a>
      <a class="tab bn" href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>">🧮 স্পিড ক্যালকুলেটর</a>
    </div>

    <div class="st-wrap" data-fx="rise3d">
      <svg class="gauge" viewBox="0 0 400 300" style="margin:0 auto" aria-hidden="true">
        <defs>
          <linearGradient id="stArc" x1="0" y1="1" x2="1" y2="0">
            <stop offset="0" stop-color="#2f8f27"/><stop offset=".6" stop-color="#47BA3D"/><stop offset="1" stop-color="#6BE05A"/>
          </linearGradient>
          <radialGradient id="stHub" cx=".5" cy=".5" r=".5">
            <stop offset="0" stop-color="#6BE05A"/><stop offset="1" stop-color="#1d5718"/>
          </radialGradient>
        </defs>
        <path d="M60 244 A155 155 0 1 1 340 244" fill="none" stroke="rgba(21,42,24,.12)" stroke-width="26" stroke-linecap="round"/>
        <path d="M60 244 A155 155 0 1 1 340 244" fill="none" stroke="url(#stArc)" stroke-width="26" stroke-linecap="round" stroke-dasharray="520 700" style="filter:drop-shadow(0 0 14px rgba(71,186,61,.4))"/>
        <path d="M84 232 A128 128 0 1 1 316 232" fill="none" stroke="rgba(21,42,24,.2)" stroke-width="2.5" stroke-dasharray="2 21"/>
        <g id="st-needle" style="transform-origin:200px 200px;transform:rotate(-96deg);transition:transform .5s cubic-bezier(.3,1.2,.4,1)">
          <path d="M200 200 L193 192 L200 74 L207 192 Z" fill="#15221A"/>
        </g>
        <circle cx="200" cy="200" r="17" fill="url(#stHub)" stroke="#F3F8F3" stroke-width="4"/>
        <text id="st-num" x="200" y="258" text-anchor="middle" font-size="42" font-weight="800" fill="#15221A">0<tspan font-size="17" fill="#2f8f27"> Mbps</tspan></text>
        <text x="52" y="272" font-size="13" font-weight="700" fill="#5B6E60">0</text>
        <text x="322" y="272" font-size="13" font-weight="700" fill="#5B6E60">250+</text>
      </svg>

      <div class="st-phase bn" id="st-phase" aria-live="polite">টেস্ট শুরু করতে বাটনে চাপ দিন</div>
      <button type="button" id="st-btn" class="btn btn-green btn-lg bn" style="margin-top:6px">⚡ টেস্ট শুরু করুন</button>

      <div class="st-results bn">
        <div class="st-card"><small>ডাউনলোড</small><b id="st-dl">–</b></div>
        <div class="st-card"><small>আপলোড</small><b id="st-ul">–</b></div>
        <div class="st-card"><small>পিং</small><b id="st-ping">–</b></div>
        <div class="st-card"><small>জিটার</small><b id="st-jit">–</b></div>
        <div class="st-card"><small>প্যাকেট লস</small><b id="st-loss">–</b></div>
      </div>

      <p class="st-note bn">ব্রাউজারভিত্তিক আনুমানিক ফলাফল, টেস্ট সার্ভার: Cloudflare। পুরো টেস্টে ৩০-৫০ MB পর্যন্ত ডেটা খরচ হতে পারে। ওয়াই-ফাইয়ের বদলে ক্যাবলে টেস্ট করলে ফলাফল আরও নির্ভুল হয়। স্পিড প্রত্যাশার চেয়ে কম মনে হলে <a href="<?php echo esc_url( home_url('/support/') ); ?>" style="color:var(--green-dark);font-weight:700">সাপোর্ট পেজের চেকলিস্ট</a> দেখুন বা কল করুন: <?php echo esc_html( nz_opt('support_phone') ); ?></p>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="section tight fx3d">
  <div class="wrap">
    <div class="cta-band" data-fx="zoom">
      <h2 class="bn">স্পিড কম পাচ্ছেন? কত দরকার জানেন তো?</h2>
      <p class="bn">ক্যালকুলেটরে ৩০ সেকেন্ডে দেখে নিন আপনার পরিবারের জন্য কোন প্যাকেজ ঠিক।</p>
      <div class="btns">
        <a href="<?php echo esc_url( home_url('/speed-calculator/') ); ?>" class="btn btn-green btn-lg bn">🧮 ক্যালকুলেটর খুলুন</a>
        <a href="tel:<?php echo esc_attr( nz_tel('support_phone') ); ?>" class="btn btn-white btn-lg bn">📞 সাপোর্টে কল করুন</a>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  "use strict";
  var btn = document.getElementById("st-btn");
  if (!btn || !window.fetch) return;

  var DOWN = "https://speed.cloudflare.com/__down?bytes=";
  var UP = "https://speed.cloudflare.com/__up";
  var needle = document.getElementById("st-needle");
  var numEl = document.getElementById("st-num");
  var phase = document.getElementById("st-phase");
  var running = false;

  function setPhase(t) { phase.textContent = t; }
  function setGauge(mbps) {
    var pct = Math.min(mbps, 250) / 250;
    needle.style.transform = "rotate(" + (-96 + pct * 192).toFixed(1) + "deg)";
    numEl.innerHTML = (mbps >= 100 ? Math.round(mbps) : mbps.toFixed(1)) +
      '<tspan font-size="17" fill="#2f8f27"> Mbps</tspan>';
  }
  function put(id, val) { document.getElementById(id).textContent = val; }

  function timedFetch(url, opts, ms) {
    var ctl = new AbortController();
    var t = setTimeout(function () { ctl.abort(); }, ms);
    opts = opts || {};
    opts.signal = ctl.signal;
    opts.cache = "no-store";
    return fetch(url, opts).finally(function () { clearTimeout(t); });
  }

  async function pingPhase() {
    setPhase("পিং মাপা হচ্ছে…");
    var times = [], fails = 0, N = 8;
    for (var i = 0; i < N; i++) {
      var t0 = performance.now();
      try {
        await timedFetch(DOWN + "0&r=" + Math.random(), {}, 4000);
        times.push(performance.now() - t0);
      } catch (e) { fails++; }
    }
    var ping = times.length ? Math.round(Math.min.apply(null, times)) : null;
    var jit = null;
    if (times.length > 1) {
      var d = 0;
      for (var j = 1; j < times.length; j++) d += Math.abs(times[j] - times[j - 1]);
      jit = (d / (times.length - 1)).toFixed(1);
    }
    return { ping: ping, jitter: jit, loss: ((fails / N) * 100).toFixed(0) };
  }

  async function downloadPhase() {
    setPhase("ডাউনলোড স্পিড মাপা হচ্ছে…");
    var sizes = [1e6, 5e6, 15e6, 30e6], best = 0, spent = 0;
    for (var i = 0; i < sizes.length; i++) {
      var t0 = performance.now();
      try {
        var r = await timedFetch(DOWN + sizes[i] + "&r=" + Math.random(), {}, 15000);
        await r.arrayBuffer();
        var dur = (performance.now() - t0) / 1000;
        spent += dur;
        var mbps = (sizes[i] * 8) / dur / 1e6;
        if (mbps > best) best = mbps;
        setGauge(best);
        if (spent > 16) break;
      } catch (e) { break; }
    }
    return best;
  }

  async function uploadPhase() {
    setPhase("আপলোড স্পিড মাপা হচ্ছে…");
    var sizes = [3e5, 1e6, 4e6], best = 0;
    for (var i = 0; i < sizes.length; i++) {
      var body = new Blob([new Uint8Array(sizes[i])]);
      var t0 = performance.now();
      try {
        await timedFetch(UP + "?r=" + Math.random(), { method: "POST", body: body }, 15000);
        var dur = (performance.now() - t0) / 1000;
        var mbps = (sizes[i] * 8) / dur / 1e6;
        if (mbps > best) best = mbps;
      } catch (e) { break; }
    }
    return best || null;
  }

  btn.addEventListener("click", async function () {
    if (running) return;
    running = true;
    btn.disabled = true;
    btn.style.opacity = ".55";
    ["st-dl", "st-ul", "st-ping", "st-jit", "st-loss"].forEach(function (id) { put(id, "…"); });
    setGauge(0);
    try {
      var p = await pingPhase();
      put("st-ping", p.ping !== null ? p.ping + " ms" : "–");
      put("st-jit", p.jitter !== null ? p.jitter + " ms" : "–");
      put("st-loss", p.loss + "%");
      var dl = await downloadPhase();
      put("st-dl", dl ? dl.toFixed(1) + " Mbps" : "–");
      var ul = await uploadPhase();
      put("st-ul", ul ? ul.toFixed(1) + " Mbps" : "–");
      if (dl) setGauge(dl);
      setPhase(dl ? "টেস্ট শেষ ✓" : "টেস্ট সম্পন্ন হয়নি। ইন্টারনেট সংযোগ দেখে আবার চেষ্টা করুন।");
    } catch (e) {
      setPhase("টেস্ট চালানো যায়নি। সংযোগ বা ব্রাউজার সেটিংস দেখে আবার চেষ্টা করুন।");
    }
    btn.disabled = false;
    btn.style.opacity = "1";
    btn.textContent = "⚡ আবার টেস্ট করুন";
    running = false;
  });
})();
</script>

<?php get_footer(); ?>
