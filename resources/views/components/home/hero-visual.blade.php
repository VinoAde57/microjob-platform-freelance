<style>
  .mj-hero-stage {
    position: relative;
    width: 100%;
    max-width: 520px;
    margin: 0 auto;
    padding: 46px 14px 40px;
  }

  .mj-hero-glow {
    position: absolute;
    inset: 14% 16% 12% 16%;
    border-radius: 999px;
    background: radial-gradient(circle, rgba(186, 230, 253, 0.48) 0%, rgba(96, 165, 250, 0.18) 54%, rgba(15, 23, 42, 0) 76%);
    pointer-events: none;
    z-index: 1;
  }

  .mj-hero-char {
    position: relative;
    z-index: 2;
    display: block;
    width: 80%;
    max-width: 390px;
    height: auto;
    margin: 0 auto;
    filter: drop-shadow(0 14px 28px rgba(7, 14, 34, 0.36));
    user-select: none;
  }

  /* Di desktop, wrapper jadi transparan agar kartu mengambang bebas di stage */
  .mj-pills-wrap,
  .mj-cards-wrap {
    display: contents;
  }

  .mj-win {
    position: absolute;
    z-index: 10;
    background: rgba(255, 255, 255, 0.96);
    color: #0f172a;
    border-radius: 12px;
    box-shadow: 0 14px 28px rgba(7, 14, 34, 0.30);
    border: 1px solid rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(8px);
    animation: mjFloat 4.6s ease-in-out infinite;
  }

  .mj-win-dots {
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 5px 9px 4px;
    border-bottom: 1px solid #e2e8f0;
  }

  .mj-win-dots i {
    width: 5.5px;
    height: 5.5px;
    border-radius: 999px;
    display: inline-block;
  }

  .mj-win-body {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 10px;
    font-size: 11.5px;
    line-height: 1.25;
  }

  .mj-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
  }

  .mj-icon {
    width: 24px;
    height: 24px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .mj-t {
    display: block;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
  }

  .mj-s {
    display: block;
    font-size: 10.5px;
    color: #475569;
    white-space: nowrap;
  }

  .mj-s-green {
    color: #059669;
    font-weight: 600;
  }

  /* Posisi desktop di zona kosong (jauh dari wajah & kacamata) */
  .mj-pos-rating   { top: 2%; left: 6%; animation-delay: 0s; }
  .mj-pos-ppt      { top: 24%; left: 0%; animation-delay: 0.8s; }
  .mj-pos-print    { top: 4%; right: 0%; animation-delay: 1.4s; }
  .mj-pos-verified { bottom: 10%; right: 0%; animation-delay: 2.0s; }
  .mj-pos-makalah  { bottom: 0%; left: 4%; animation-delay: 2.6s; }

  @keyframes mjFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
  }

  /* Tampilan HP: rapi, bebas tumpang tindih, wajah 100% bersih */
  @media (max-width: 640px) {
    .mj-hero-stage {
      padding: 8px 0 4px;
    }

    .mj-hero-glow {
      inset: 14% 12% 32% 12%;
    }

    .mj-hero-char {
      width: 86%;
      max-width: 290px;
      margin: 4px auto 12px;
    }

    .mj-pills-wrap {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 4px;
    }

    .mj-cards-wrap {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 8px;
    }

    .mj-win {
      position: static;
      animation: none;
      box-shadow: 0 8px 18px rgba(7, 14, 34, 0.22);
    }

    .mj-pos-makalah {
      grid-column: span 2;
    }

    .mj-win-body {
      padding: 7px 9px;
      font-size: 11px;
      gap: 7px;
    }

    .mj-t,
    .mj-s {
      white-space: normal;
    }
  }
</style>

<div class="mj-hero-stage" aria-label="Ilustrasi bantuan tugas mahasiswa Microjob">
  <div class="mj-hero-glow"></div>

  <!-- Badge atas (di desktop mengambang, di HP sejajar rapi di atas) -->
  <div class="mj-pills-wrap">
    <div class="mj-win mj-pill mj-pos-rating">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="#f59e0b" aria-hidden="true">
        <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/>
      </svg>
      <span>4.9 (120+ Tugas)</span>
    </div>

    <div class="mj-win mj-pill mj-pos-verified">
      <span class="mj-icon" style="width:18px; height:18px; border-radius:999px; background:#dbeafe; color:#2563eb;">
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          <polyline points="9 12 11 14 15 10"/>
        </svg>
      </span>
      <span>Pekerja Terverifikasi</span>
    </div>
  </div>

  <!-- Karakter Wanita Transparan -->
  <img
    src="{{ asset('images/hero-worker.png') }}"
    alt="Ilustrasi mahasiswa bekerja di laptop"
    class="mj-hero-char"
    loading="eager"
  >

  <!-- Kartu tugas (di desktop mengambang, di HP jadi grid 2+1 rapi di bawah) -->
  <div class="mj-cards-wrap">
    <div class="mj-win mj-pos-ppt">
      <div class="mj-win-dots">
        <i style="background:#f87171;"></i>
        <i style="background:#fbbf24;"></i>
        <i style="background:#34d399;"></i>
      </div>
      <div class="mj-win-body">
        <span class="mj-icon" style="background:#dbeafe; color:#2563eb;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="3" width="20" height="14" rx="2"/>
            <line x1="8" y1="21" x2="16" y2="21"/>
            <line x1="12" y1="17" x2="12" y2="21"/>
          </svg>
        </span>
        <div>
          <span class="mj-t">Rapikan PPT</span>
          <span class="mj-s"><span class="mj-s-green">&#10003; Selesai</span> &bull; Rp 25rb</span>
        </div>
      </div>
    </div>

    <div class="mj-win mj-pos-print">
      <div class="mj-win-dots">
        <i style="background:#f87171;"></i>
        <i style="background:#fbbf24;"></i>
        <i style="background:#34d399;"></i>
      </div>
      <div class="mj-win-body">
        <span class="mj-icon" style="background:#e0e7ff; color:#4f46e5;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 6 2 18 2 18 9"/>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
            <rect x="6" y="14" width="12" height="8"/>
          </svg>
        </span>
        <div>
          <span class="mj-t">Print &amp; Jilid</span>
          <span class="mj-s">Rp 15.000</span>
        </div>
      </div>
    </div>

    <div class="mj-win mj-pos-makalah">
      <div class="mj-win-body">
        <span class="mj-icon" style="background:#ccfbf1; color:#0d9488;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
          </svg>
        </span>
        <div>
          <span class="mj-t">Format &amp; Ketik Makalah</span>
          <span class="mj-s">Rp 30.000</span>
        </div>
      </div>
    </div>
  </div>
</div>
