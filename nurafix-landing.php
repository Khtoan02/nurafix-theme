<?php
/**
 * Template Name: Trang NURA-FIX
 * Template Post Type: page
 * Description: Trang Landing Page Dawn Bridge® NURA-FIX đầy đủ
 *
 * @package Nurafix
 */

if (!defined('ABSPATH')) {
    exit;
}

$assets_uri = get_template_directory_uri() . '/assets';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta
    name="description"
    content="Dawn Bridge® NURA-FIX – Thực phẩm bổ sung dạng bột từ gạo lứt nảy mầm, L-theanine và Vitamin D3 (1.000 IU theo nhãn hộp &amp; TCB 02/NPF/2023). Hỗ trợ tập trung chú ý, điều hòa cảm giác, ngôn ngữ và vận động. Đạt chuẩn 8-Không, GMP, MeSTI Malaysia."
  />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <!-- ========== HEADER ========== -->
  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="#home" class="brand-logo" aria-label="Dawn Bridge Nura-Fix - Trang chủ">
        <img src="<?php echo esc_url($assets_uri . '/img/dawnbridge-logo-white.png'); ?>" alt="Dawn Bridge - Lift Lives, Spread Love" class="db-logo-img" />
        <span class="brand-sep" aria-hidden="true"></span>
        <span class="brand-wordmark">
          <strong>DAWN BRIDGE<sup>®</sup></strong>
          <small>NURA-FIX</small>
        </span>
      </a>

      <nav class="main-nav" aria-label="Điều hướng chính">
        <a href="#home" class="nav-link active">Trang chủ</a>
        <a href="#challenges" class="nav-link">Thách thức</a>
        <a href="#neuroscience" class="nav-link">Khoa học</a>
        <a href="#detail-formula" class="nav-link">Công thức</a>
        <a href="#usage" class="nav-link">Cách dùng</a>
      </nav>

      <button
        class="menu-toggle"
        id="menuToggle"
        type="button"
        aria-label="Mở menu điều hướng"
        aria-expanded="false"
        aria-controls="mobileDrawer"
      >
        <span></span><span></span><span></span>
      </button>
    </div>

    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
      <a href="#home" class="mobile-link">Trang chủ</a>
      <a href="#story" class="mobile-link">Câu chuyện NURA-FIX</a>
      <a href="#challenges" class="mobile-link">4 Rối loạn đi kèm ở trẻ</a>
      <a href="#neuroscience" class="mobile-link">Cơ chế dẫn truyền thần kinh</a>
      <a href="#highlights" class="mobile-link">Tiêu chuẩn 8-Không</a>
      <a href="#detail-formula" class="mobile-link">Thành phần &amp; Bảng dinh dưỡng</a>
      <a href="#ingredients" class="mobile-link">Chi tiết 3 hoạt chất</a>
      <a href="#usage" class="mobile-link">Hướng dẫn sử dụng</a>
      <a href="#faq" class="mobile-link">Tài liệu tham khảo</a>
    </div>
  </header>

  <main>
    <!-- ========== HERO CAROUSEL (#home) ========== -->
    <section class="hero" id="home" aria-label="Giới thiệu sản phẩm Nura-Fix">
      <div class="hero-bubbles" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span><span></span>
      </div>

      <div class="hero-slides" id="heroSlides">
        <!-- Slide 1 -->
        <article class="hero-slide is-active" data-slide="0">
          <div class="hero-bg">
            <img
              src="<?php echo esc_url($assets_uri . '/img/hero-slide1-box.jpg'); ?>"
              alt="Hộp sản phẩm Dawn Bridge NURA-FIX 90g cùng các khối gỗ màu sắc"
              class="hero-bg-img"
            />
            <div class="hero-scrim hero-scrim-box"></div>
          </div>
          <div class="container hero-content">
            <div class="hero-copy">
              <div class="hero-eyebrow-group">
                <span class="pill-badge pill-amber-solid">Hộp 90g · 30 Gói × 3g</span>
                <span class="pill-badge pill-glass">GMP · MeSTI · Malaysia</span>
              </div>
              <h1 class="hero-title">
                <span class="hero-brand-line">THỰC PHẨM BỔ SUNG · DAWN BRIDGE<sup>®</sup></span>
                <span class="hero-product-name">NURA-FIX</span>
                <span class="hero-tagline">Con tập trung hơn – Học hỏi nhanh hơn</span>
              </h1>
              <p class="hero-desc">
                Bột dinh dưỡng từ <strong>gạo lứt nảy mầm giàu GABA tự nhiên</strong>,
                <strong>L-theanine</strong> và <strong>Vitamin D3</strong>.
              </p>
              <div class="hero-actions">
                <a href="#detail-formula" class="btn btn-amber">
                  Khám phá công thức
                  <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-4.5-4.5L16 10l-4.5 4.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
              <ul class="hero-stats" aria-label="Thông số nổi bật">
                <li><strong>3 g / gói</strong><span>Dùng trực tiếp hoặc pha nước</span></li>
                <li><strong>8-Không</strong><span>Thân thiện trẻ nhạy cảm</span></li>
              </ul>
            </div>
          </div>
        </article>

        <!-- Slide 2 -->
        <article class="hero-slide" data-slide="1">
          <div class="hero-bg">
            <img
              src="<?php echo esc_url($assets_uri . '/img/hero-nura-fix.jpg'); ?>"
              alt="Nura-Fix công thức tinh giản từ 3 hoạt chất thiết yếu"
              class="hero-bg-img hero-bg-img-alt"
            />
            <div class="hero-scrim hero-scrim-deep"></div>
          </div>
          <div class="container hero-content">
            <div class="hero-copy">
              <h2 class="hero-title">
                <span class="hero-brand-line">CÔNG THỨC 3 TRONG 1</span>
                <span class="hero-product-name hero-product-name-sm">Gạo Mầm · L-Theanine · Vitamin D3</span>
                <span class="hero-tagline">An toàn, dễ dung nạp,<br />thuận tiện khi sử dụng</span>
              </h2>
              <p class="hero-desc">
                Không chất bảo quản, không phẩm màu, không hương liệu tổng hợp, không đường sucrose bổ sung.
                An toàn cho chế độ ăn kiêng <strong>gluten, lactose, đậu nành và sữa động vật</strong>.
              </p>
              <div class="hero-actions">
                <a href="#usage" class="btn btn-amber">
                  Hướng dẫn cách dùng
                  <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-4.5-4.5L16 10l-4.5 4.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          </div>
        </article>
      </div>

      <div class="hero-controls" aria-label="Điều khiển banner">
        <button class="hero-arrow" id="heroPrev" type="button" aria-label="Slide trước">
          <svg viewBox="0 0 24 24" fill="none"><path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="hero-dots" role="tablist" aria-label="Chọn banner">
          <button class="hero-dot is-active" type="button" data-goto="0" role="tab" aria-selected="true" aria-label="Banner 1"></button>
          <button class="hero-dot" type="button" data-goto="1" role="tab" aria-selected="false" aria-label="Banner 2"></button>
        </div>
        <button class="hero-arrow" id="heroNext" type="button" aria-label="Slide tiếp theo">
          <svg viewBox="0 0 24 24" fill="none"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <button class="hero-arrow hero-pause" id="heroPause" type="button" aria-label="Tạm dừng chuyển slide" aria-pressed="false" title="Tạm dừng / Tiếp tục chuyển slide">
          <svg class="icon-pause" viewBox="0 0 24 24" fill="none"><path d="M9 6v12M15 6v12" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
          <svg class="icon-play" viewBox="0 0 24 24" fill="none" style="display:none"><path d="M8 6.5l10 5.5-10 5.5V6.5Z" fill="currentColor"/></svg>
        </button>
      </div>

      <div class="wave-divider wave-hero-bottom" aria-hidden="true">
        <svg viewBox="0 0 1440 150" preserveAspectRatio="none">
          <path d="M0,84 C240,144 480,26 780,78 C1080,130 1260,40 1440,68 L1440,150 L0,150 Z" fill="rgba(255,251,244,0.52)"/>
          <path d="M0,102 C280,38 560,144 860,92 C1120,48 1300,116 1440,90 L1440,150 L0,150 Z" fill="#FFFBF4"/>
        </svg>
      </div>
    </section>

    <!-- ========== BRAND STORY + 5 MAIN FUNCTIONS SHELF (#story) ========== -->
    <section class="story-section" id="story">
      <div class="story-glow story-glow-right" aria-hidden="true"></div>
      <div class="story-glow story-glow-left" aria-hidden="true"></div>

      <div class="container story-top reveal">
        <div class="story-copy-col">
          <p class="eyebrow">CÂU CHUYỆN SẢN PHẨM</p>
          <div class="nurafix-lockup">
            <span class="lockup-node" aria-hidden="true">
              <svg viewBox="0 0 32 32" fill="none">
                <circle cx="9" cy="18" r="3.5" fill="currentColor"/>
                <circle cx="23" cy="9" r="3.5" fill="currentColor"/>
                <circle cx="22" cy="24" r="3.5" fill="currentColor"/>
                <path d="M12.2 16.2 19.8 10.9M12.4 19.6l6.4 3" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
              </svg>
            </span>
            <span class="lockup-text">NURA-FIX</span>
          </div>
          <h2 class="story-subtitle">
            Thực phẩm bổ sung hỗ trợ tập trung chú ý,<br />
            cảm giác, ngôn ngữ &amp; phối hợp vận động
          </h2>
          <p>
            Với nhiều trẻ em có nhu cầu đặc biệt, hành trình học tập và can thiệp mỗi ngày đòi hỏi
            một nền tảng dinh dưỡng tinh gọn, dễ dung nạp và nhẹ nhàng với hệ thần kinh.
          </p>
          <p>
            <strong>Dawn Bridge<sup>®</sup> NURA-FIX</strong> kết hợp 3 thành phần được nghiên cứu rộng rãi:
            <strong>gạo lứt nảy mầm</strong> (nguồn GABA tự nhiên), <strong>L-theanine</strong> (axit amin từ lá trà xanh)
            và <strong>Vitamin D3</strong>, hướng tới mục tiêu hỗ trợ kết nối tín hiệu giữa các tế bào thần kinh,
            để mỗi giờ học và buổi trị liệu của con trở nên bình tĩnh và trọn vẹn hơn.
          </p>
          <div class="story-quote">
            <strong>Sứ mệnh Dawn Bridge<sup>®</sup> - Lift Lives, Spread Love:</strong><br />
            &ldquo;Kết nối tế bào não ổn định bắt đầu từ sự cân bằng các chất dẫn truyền thần kinh.&rdquo;
            <em>(Maximo et al., 2014; University of Cambridge, 2020)</em>
          </div>
        </div>

        <div class="story-media-col">
          <div class="story-photo-frame">
            <img
              src="<?php echo esc_url($assets_uri . '/img/story-child-focus.jpg'); ?>"
              alt="Bé tập trung xếp khối gỗ cầu vồng cùng mẹ trong không gian sáng ấm"
            />
            <div class="floating-chip chip-top">
              <span class="chip-dot chip-dot-teal"></span>
              Dịu nhẹ · Thân thiện dị ứng
            </div>
            <div class="floating-chip chip-bottom">
              <span class="chip-dot chip-dot-amber"></span>
              Gói 3g tiện mang đi học &amp; trị liệu
            </div>
          </div>
        </div>
      </div>

      <!-- 5 Main Functions Shelf (from Brochure EN + VN Deck p.3) -->
      <div class="function-shelf-wrap">
        <div class="container">
          <div class="function-shelf" role="list">
            <a href="#neuroscience" class="fn-card reveal" role="listitem">
              <div class="fn-icon fn-amber">
                <svg viewBox="0 0 36 36" fill="none" aria-hidden="true">
                  <circle cx="9" cy="18" r="4" stroke="currentColor" stroke-width="2.4"/>
                  <circle cx="27" cy="10" r="4" stroke="currentColor" stroke-width="2.4"/>
                  <circle cx="27" cy="26" r="4" stroke="currentColor" stroke-width="2.4"/>
                  <path d="M12.7 16.4 23.3 11.6M12.7 19.6l10.6 4.8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
              </div>
              <h3>Kết nối tế bào não</h3>
              <p>Hỗ trợ truyền tín hiệu hiệu quả giữa các vùng chức năng của não bộ.</p>
              <span class="fn-en">Brain Cell Connectivity</span>
            </a>

            <a href="#challenges" class="fn-card reveal" role="listitem">
              <div class="fn-icon fn-teal">
                <svg viewBox="0 0 36 36" fill="none" aria-hidden="true">
                  <circle cx="18" cy="18" r="11" stroke="currentColor" stroke-width="2.4" stroke-dasharray="4 3"/>
                  <circle cx="18" cy="18" r="4.5" fill="currentColor" opacity="0.22" stroke="currentColor" stroke-width="2.4"/>
                  <path d="M18 4v4M18 28v4M4 18h4M28 18h4" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
              </div>
              <h3>Cảm giác &amp; Vận động</h3>
              <p>Hỗ trợ phối hợp vận động tinh, vận động thô và điều hòa giác quan.</p>
              <span class="fn-en">Motor Skills &amp; Sensory</span>
            </a>

            <a href="#ingredients" class="fn-card reveal" role="listitem">
              <div class="fn-icon fn-slate">
                <svg viewBox="0 0 36 36" fill="none" aria-hidden="true">
                  <circle cx="18" cy="18" r="11" stroke="currentColor" stroke-width="2.4"/>
                  <circle cx="18" cy="18" r="6" stroke="currentColor" stroke-width="2.2"/>
                  <circle cx="18" cy="18" r="2.2" fill="currentColor"/>
                </svg>
              </div>
              <h3>Tập trung &amp; Tỉnh táo</h3>
              <p>Hỗ trợ duy trì chú ý ổn định, tỉnh táo thư giãn mà không gây buồn ngủ.</p>
              <span class="fn-en">Focus &amp; Alertness</span>
            </a>

            <a href="#ingredients" class="fn-card reveal" role="listitem">
              <div class="fn-icon fn-coral">
                <svg viewBox="0 0 36 36" fill="none" aria-hidden="true">
                  <path d="M7 10h22a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H16l-6 5v-5H7a2 2 0 0 1-2-2V12a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
                  <path d="M12 16h12M12 20h8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
              </div>
              <h3>Ngôn ngữ &amp; Biểu đạt</h3>
              <p>Đồng hành quá trình nghe hiểu, phản xạ giao tiếp và biểu đạt lời nói.</p>
              <span class="fn-en">Verbal Fluency</span>
            </a>

            <a href="#neuroscience" class="fn-card reveal" role="listitem">
              <div class="fn-icon fn-honey">
                <svg viewBox="0 0 36 36" fill="none" aria-hidden="true">
                  <path d="M6 20c3-8 6 8 9 0s6 8 9 0 4-4 6-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                  <path d="M18 7v22" stroke="currentColor" stroke-width="1.8" stroke-dasharray="3 3" opacity="0.5"/>
                </svg>
              </div>
              <h3>Cân bằng dẫn truyền</h3>
              <p>Góp phần duy trì cân bằng tín hiệu thần kinh và ổn định cảm xúc.</p>
              <span class="fn-en">Healthy Neurotransmitter</span>
            </a>
          </div>
          <p class="tiny-note" style="text-align:center; margin-top:16px;">
            * NURA-FIX là thực phẩm bổ sung dinh dưỡng, không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh hoặc can thiệp y khoa chuyên sâu.
          </p>
        </div>
        <div class="shelf-wave-bottom" aria-hidden="true">
          <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path d="M0,42 C320,86 640,0 980,46 C1220,78 1340,24 1440,38 L1440,80 L0,80 Z" fill="#FFF6E8"/>
          </svg>
        </div>
      </div>
    </section>

    <!-- ========== 4 CO-OCCURRING CHALLENGES (#challenges - from Nura-Fix Deck p.4-8) ========== -->
    <section class="challenges-section" id="challenges" aria-label="4 rối loạn đi kèm thường gặp ở trẻ có nhu cầu đặc biệt">
      <div class="container">
        <div class="section-heading-center reveal">
          <h2 class="section-title">4 khó khăn đi kèm thường gặp<br />ở trẻ có nhu cầu đặc biệt</h2>
          <p class="section-desc">
            Theo các nghiên cứu tổng hợp, nhiều trẻ có rối loạn phát triển đồng thời
            gặp các thách thức về chú ý, cảm giác, ngôn ngữ và vận động, chọn từng mục để xem số liệu và tác động thực tế.
          </p>
        </div>

        <div class="challenge-tabs reveal" role="tablist" aria-label="Chọn nhóm khó khăn đi kèm">
          <button type="button" class="ch-tab is-active" data-challenge="adhd" role="tab" aria-selected="true">
            <span class="ch-stat">30–80%</span>
            <strong>Tăng động, giảm chú ý</strong>
            <small>Biểu hiện ở trẻ tự kỷ (CHOP)</small>
          </button>
          <button type="button" class="ch-tab" data-challenge="sensory" role="tab" aria-selected="false">
            <span class="ch-stat">60–95%</span>
            <strong>Rối loạn điều hòa cảm giác</strong>
            <small>Dấu hiệu ở trẻ tự kỷ</small>
          </button>
          <button type="button" class="ch-tab" data-challenge="language" role="tab" aria-selected="false">
            <span class="ch-stat">70–90%</span>
            <strong>Rối loạn ngôn ngữ</strong>
            <small>Mức độ khác nhau ở trẻ tự kỷ</small>
          </button>
          <button type="button" class="ch-tab" data-challenge="motor" role="tab" aria-selected="false">
            <span class="ch-stat">30–50%</span>
            <strong>Rối loạn vận động</strong>
            <small>Trẻ rối loạn phát triển</small>
          </button>
        </div>

        <div class="challenge-panel reveal" id="challengePanel" aria-live="polite">
          <div class="cp-left">
            <p class="cp-eyebrow" id="cpEyebrow">Bối cảnh khoa học · Nhóm 01/04</p>
            <h3 id="cpTitle">Rối loạn tăng động, giảm chú ý</h3>
            <p id="cpDesc">
              Tình trạng trẻ gặp khó khăn trong việc duy trì tập trung, kiểm soát hành vi bốc đồng hoặc hoạt động quá mức
              không phù hợp với bối cảnh. Trẻ thường dễ phân tâm, mất kiên nhẫn và khó hoàn thành nhiệm vụ.
            </p>
            <div class="cp-meter-wrap">
              <div class="cp-meter-head">
                <span>Khoảng tỷ lệ ghi nhận trong nghiên cứu</span>
                <strong id="cpRangeLabel">30% – 80%</strong>
              </div>
              <div class="cp-meter-track" role="presentation">
                <div class="cp-meter-fill" id="cpMeterFill" style="left: 30%; width: 50%;"></div>
              </div>
              <span class="cp-meter-caption" id="cpMeterCaption">Ước tính ở trẻ tự kỷ có biểu hiện tăng động, giảm chú ý đi kèm.</span>
            </div>
            <p class="cp-doi" id="cpDoi"></p>
          </div>
          <div class="cp-right">
            <ul class="cp-impact-list" id="cpImpactList"></ul>
          </div>
        </div>
      </div>

      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
          <path d="M0,48 C280,96 620,4 960,54 C1220,92 1340,28 1440,42 L1440,96 L0,96 Z" fill="#FFFBF4"/>
        </svg>
      </div>
    </section>

    <!-- ========== INTERACTIVE NEUROSCIENCE / SYNAPSE SIMULATOR (#neuroscience) ========== -->
    <section class="neuro-section" id="neuroscience" aria-label="Cơ chế chất dẫn truyền thần kinh và vận động">
      <div class="container">
        <div class="section-heading-center reveal">
          <h2 class="section-title">Chất dẫn truyền thần kinh là gì?</h2>
          <p class="section-desc">
            Là các &ldquo;sứ giả hóa học&rdquo; giúp tế bào thần kinh (neuron) truyền tín hiệu đến nhau và đến các vùng chức năng não bộ,
            từ đó cơ thể thực hiện hành động, giao tiếp và phản ứng phù hợp.
          </p>
        </div>

        <div class="synapse-card reveal">
          <div class="synapse-toolbar">
            <div>
              <strong style="font-family:var(--font-display); font-size:19px; color:var(--slate);">
                So sánh dẫn truyền tín hiệu tại khớp thần kinh (Synapse)
              </strong>
              <p class="tiny-note" style="margin:2px 0 0;">Chuyển đổi giữa hai trạng thái để quan sát luồng tín hiệu minh họa.</p>
            </div>
            <div class="synapse-toggle" role="tablist" aria-label="Chọn trạng thái dẫn truyền">
              <button type="button" class="syn-btn is-active" data-state="balanced" role="tab" aria-selected="true">
                <span class="syn-dot dot-balanced"></span> Cân bằng ổn định
              </button>
              <button type="button" class="syn-btn" data-state="imbalanced" role="tab" aria-selected="false">
                <span class="syn-dot dot-imbalanced"></span> Mất cân bằng
              </button>
            </div>
          </div>

          <div class="synapse-grid">
            <div class="synapse-stage is-balanced" id="synapseStage">
              <figure class="synapse-figure">
                <div class="synapse-media-wrap">
                  <img
                    src="<?php echo esc_url($assets_uri . '/img/synapse-3d.jpg'); ?>"
                    alt="Minh họa 3D khớp thần kinh và các chất dẫn truyền thần kinh giữa hai tế bào thần kinh"
                    class="synapse-photo"
                  />
                  <!-- Live Motion Overlay aligned to the 3D synapse cleft (lower-left -> upper-right) -->
                  <svg class="synapse-fx" viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                    <defs>
                      <radialGradient id="fxOrbCyan" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="1"/>
                        <stop offset="40%" stop-color="#64FFDA" stop-opacity="0.95"/>
                        <stop offset="100%" stop-color="#00B4D8" stop-opacity="0"/>
                      </radialGradient>
                      <radialGradient id="fxOrbPink" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="1"/>
                        <stop offset="45%" stop-color="#FF7BF2" stop-opacity="0.95"/>
                        <stop offset="100%" stop-color="#D946EF" stop-opacity="0"/>
                      </radialGradient>
                      <radialGradient id="fxOrbCoral" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FFE3E3" stop-opacity="0.95"/>
                        <stop offset="50%" stop-color="#FF5A5F" stop-opacity="0.85"/>
                        <stop offset="100%" stop-color="#D9383A" stop-opacity="0"/>
                      </radialGradient>
                      <filter id="fxGlow" x="-40%" y="-40%" width="180%" height="180%">
                        <feGaussianBlur stdDeviation="4" result="b"/>
                        <feMerge>
                          <feMergeNode in="b"/>
                          <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                      </filter>
                    </defs>

                    <!-- Incoming presynaptic wave (bottom-left bulb) -->
                    <path class="fx-axon fx-axon-in" d="M 40,560 Q 170,455 310,360" fill="none" stroke-width="5" stroke-linecap="round" filter="url(#fxGlow)"/>

                    <!-- Outgoing postsynaptic axon impulses (upper-right filaments) -->
                    <path class="fx-axon fx-axon-out" d="M 455,275 Q 585,175 765,40" fill="none" stroke-width="5" stroke-linecap="round" filter="url(#fxGlow)"/>
                    <path class="fx-axon fx-axon-out fx-axon-out-2" d="M 490,320 Q 625,215 785,95" fill="none" stroke-width="3.5" stroke-linecap="round" filter="url(#fxGlow)"/>

                    <!-- Receptor landing rings on postsynaptic membrane -->
                    <circle class="fx-ring fx-ring-1" cx="410" cy="245" r="14" fill="none" stroke-width="2.5"/>
                    <circle class="fx-ring fx-ring-2" cx="452" cy="295" r="16" fill="none" stroke-width="2.5"/>
                    <circle class="fx-ring fx-ring-3" cx="494" cy="345" r="14" fill="none" stroke-width="2.5"/>

                    <!-- Travelling neurotransmitter particles crossing the synaptic cleft -->
                    <circle class="fx-orb fx-orb-1" r="11" fill="url(#fxOrbPink)"/>
                    <circle class="fx-orb fx-orb-2" r="9" fill="url(#fxOrbCyan)"/>
                    <circle class="fx-orb fx-orb-3" r="12" fill="url(#fxOrbPink)"/>
                    <circle class="fx-orb fx-orb-4" r="9" fill="url(#fxOrbCyan)"/>
                    <circle class="fx-orb fx-orb-5" r="10" fill="url(#fxOrbPink)"/>
                    <circle class="fx-orb fx-orb-6" r="8" fill="url(#fxOrbCyan)"/>
                    <circle class="fx-orb fx-orb-7" r="10" fill="url(#fxOrbPink)"/>
                  </svg>
                </div>
                <figcaption class="synapse-caption">
                  Minh họa khớp thần kinh (Synapse) và các chất dẫn truyền thần kinh
                </figcaption>
              </figure>
            </div>

            <div class="synapse-info" aria-live="polite">
              <span class="syn-status-badge" id="synStatusBadge">Trạng thái: Cân bằng ổn định</span>
              <h3 id="synTitle">Tín hiệu truyền êm mượt, kết nối rõ ràng</h3>
              <p id="synDesc">
                Khi các chất dẫn truyền thần kinh cân bằng, thông điệp đi qua khe synapse thuận lợi để gắn vào thụ thể,
                tạo nền tảng sinh lý giúp vùng chức năng não bộ phối hợp tốt hơn.
              </p>
              <ul class="syn-impacts" id="synImpacts"></ul>
            </div>
          </div>
        </div>

        <!-- 5 Motor Skills Explorer (Brochure EN!) -->
        <div class="motor-explorer reveal">
          <div class="motor-copy">
            <span class="pill-badge pill-glass">Kết nối thần kinh – vận động</span>
            <h3>Vì sao trẻ cần cân bằng tín hiệu thần kinh cho kỹ năng vận động?</h3>
            <p>
              Chọn một hoạt động hằng ngày bên dưới để xem cách kết nối thần kinh – cơ hỗ trợ từng bước tiến nhỏ của trẻ:
            </p>
            <div class="motor-pills" role="tablist" aria-label="Chọn kỹ năng vận động">
              <button type="button" class="motor-pill is-active" data-motor="jumping" role="tab" aria-selected="true">Bật nhảy</button>
              <button type="button" class="motor-pill" data-motor="crawling" role="tab" aria-selected="false">Bò trườn</button>
              <button type="button" class="motor-pill" data-motor="throwing" role="tab" aria-selected="false">Ném bóng</button>
              <button type="button" class="motor-pill" data-motor="eyecontact" role="tab" aria-selected="false">Giao tiếp mắt</button>
              <button type="button" class="motor-pill" data-motor="gesture" role="tab" aria-selected="false">Cử chỉ tay</button>
            </div>
          </div>
          <div class="motor-display" aria-live="polite">
            <div class="motor-icon-stage" id="motorIconStage"></div>
            <div>
              <small id="motorEn">Jumping · Vận động thô</small>
              <h4 id="motorTitle">Bật nhảy &amp; giữ thăng bằng</h4>
              <p id="motorDesc">
                Đòi hỏi sự phối hợp nhanh giữa hệ tiền đình, cảm giác bản thể và tín hiệu thần kinh – cơ chân để nhún, bật lên và tiếp đất an toàn.
              </p>
            </div>
          </div>
        </div>

        <!-- 4 Synergy Pillars (Deck p.12–13) -->
        <div class="synergy-grid reveal">
          <article class="syn-pillar-card">
            <div class="syn-pillar-head">
              <span class="syn-pillar-num">1</span>
              <h4>Hỗ trợ tập trung &amp; kiểm soát tăng động</h4>
            </div>
            <p>
              L-Theanine liên quan đến trạng thái sóng não alpha (tỉnh táo thư giãn, không buồn ngủ). Gạo mầm giàu GABA tự nhiên
              được nghiên cứu về vai trò điều hòa kích thích thần kinh quá mức, hỗ trợ giờ học và buổi trị liệu ổn định hơn.
            </p>
          </article>

          <article class="syn-pillar-card">
            <div class="syn-pillar-head">
              <span class="syn-pillar-num">2</span>
              <h4>Hỗ trợ điều hòa kích thích cảm giác</h4>
            </div>
            <p>
              Sự phối hợp giữa GABA tự nhiên và L-theanine hướng tới hỗ trợ làm dịu phản ứng căng thẳng trước âm thanh,
              ánh sáng hoặc va chạm lạ, giúp trẻ dễ thích nghi hơn với môi trường mới và hoạt động trị liệu.
            </p>
          </article>

          <article class="syn-pillar-card">
            <div class="syn-pillar-head">
              <span class="syn-pillar-num">3</span>
              <h4>Đồng hành kết nối ngôn ngữ &amp; biểu đạt</h4>
            </div>
            <p>
              Khi hệ thần kinh ổn định và chú ý được duy trì, trẻ có điều kiện thuận lợi hơn để tập trung lắng nghe,
              xử lý thông tin, bắt chước âm thanh và phản xạ giao tiếp cùng phụ huynh, giáo viên.
            </p>
          </article>

          <article class="syn-pillar-card">
            <div class="syn-pillar-head">
              <span class="syn-pillar-num">4</span>
              <h4>Hỗ trợ vận động &amp; phối hợp cơ thể</h4>
            </div>
            <p>
              Vitamin D3 thiết yếu cho sự phát triển và duy trì hoạt động bình thường của hệ thần kinh – cơ,
              phối hợp cùng gạo mầm hỗ trợ sự linh hoạt trong các thao tác vận động tinh và thô hằng ngày.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- ========== ORBITAL 8-FREE INFOGRAPHIC (#highlights) ========== -->
    <section class="orbital-section" id="highlights" aria-label="Tiêu chuẩn 8 Không">
      <div class="container">
        <div class="orbital-header reveal">
          <h2 class="section-title">TIÊU CHUẨN 8 KHÔNG</h2>
        </div>

        <div class="orbital-stage reveal" id="orbitalStage">
          <svg class="orbital-ring-svg" viewBox="0 0 640 640" aria-hidden="true">
            <defs>
              <linearGradient id="nfOrbitGrad" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#F28C28" />
                <stop offset="50%" stop-color="#F7B542" />
                <stop offset="100%" stop-color="#1D8A7B" />
              </linearGradient>
            </defs>
            <circle cx="320" cy="320" r="228" fill="none" stroke="url(#nfOrbitGrad)" stroke-width="4.5" stroke-dasharray="12 10" opacity="0.6" />
            <circle cx="320" cy="320" r="176" fill="none" stroke="#FFFFFF" stroke-width="10" opacity="0.82" />
          </svg>

          <div class="orbital-center">
            <span class="orbital-num" id="orbitalNum">8</span>
            <span class="orbital-center-title" id="orbitalCenterTitle">TIÊU CHUẨN<br />KHÔNG CHỨA</span>
            <small>Chạm từng huy hiệu<br />để xem chi tiết</small>
          </div>

          <div class="orbital-nodes" id="orbitalNodes"></div>
        </div>

        <div class="orbital-detail-card reveal" aria-live="polite">
          <div class="odc-badge" id="odcBadge">✓</div>
          <div>
            <h3 id="odcTitle">Không chất bảo quản</h3>
            <p id="odcDesc">Sản phẩm dạng bột đóng gói màng nhôm từng gói 3g kín ẩm, không sử dụng chất bảo quản (No preservative).</p>
          </div>
        </div>
      </div>

      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
          <path d="M0,44 C300,104 620,-4 960,56 C1220,102 1340,28 1440,42 L1440,96 L0,96 Z" fill="#FFF5E6"/>
        </svg>
      </div>
    </section>

    <!-- ========== CORE PRODUCT DETAIL + 2-TAB SPEC PANEL (#detail-formula) ========== -->
    <section class="product-detail detail-bg-apricot" id="detail-formula">
      <div class="container detail-grid">
        <div class="detail-visual reveal">
          <div class="amber-halo amber-halo-seamless">
            <div class="real-box-frame">
              <img
                src="<?php echo esc_url($assets_uri . '/img/nura-fix-box-real.png'); ?>"
                alt="Hộp sản phẩm thực tế Dawn Bridge Nura-Fix 90g bên các khối gỗ giáo dục màu sắc"
              />
            </div>
          </div>

          <div class="cert-badge-strip" aria-label="Chứng nhận chất lượng sản phẩm">
            <img src="<?php echo esc_url($assets_uri . '/img/cert-gmp.png'); ?>" alt="Chứng nhận GMP Malaysia" />
            <img src="<?php echo esc_url($assets_uri . '/img/cert-mesti.png'); ?>" alt="Chứng nhận MeSTI an toàn thực phẩm Malaysia" />
            <img src="<?php echo esc_url($assets_uri . '/img/cert-malaysia.png'); ?>" alt="Made in Malaysia - Buatan Malaysia" />
          </div>
        </div>

        <div class="detail-info reveal">
          <h2 class="detail-title">
            NURA-FIX
            <span class="title-sub">Germinated Rice Beverage with L-theanine &amp; Vitamin D3</span>
          </h2>

          <div class="nf-tabs" data-tab-group="nurafix-spec">
            <div class="tab-bar" role="tablist" aria-label="Thông số sản phẩm Nura-Fix">
              <button class="tab-btn is-active" type="button" role="tab" aria-selected="true" aria-controls="panel-nutrition" id="tab-nutrition" data-tab="nutrition">
                Thông tin dinh dưỡng
              </button>
              <button class="tab-btn" type="button" role="tab" aria-selected="false" aria-controls="panel-legal" id="tab-legal" data-tab="legal">
                Hồ sơ công bố
              </button>
            </div>

            <!-- TAB 1: NUTRITION FACTS -->
            <div class="tab-panel is-active" id="panel-nutrition" role="tabpanel" aria-labelledby="tab-nutrition">
              <div class="nutri-toolbar">
                <span>Chọn cột hiển thị:</span>
                <div class="nutri-unit-pills" role="group" aria-label="Chọn đơn vị bảng dinh dưỡng">
                  <button type="button" class="unit-pill is-active" data-unit="both">Cả hai</button>
                  <button type="button" class="unit-pill" data-unit="serving">3g / gói</button>
                  <button type="button" class="unit-pill" data-unit="100g">100g bột</button>
                </div>
              </div>
              <div class="nutri-table-wrap">
                <table class="nutri-table" id="nutriTable" data-mode="both">
                  <thead>
                    <tr>
                      <th>Chỉ tiêu dinh dưỡng</th>
                      <th class="col-100g">Trên 100 g</th>
                      <th class="col-serving">Khẩu phần 3 g (1 gói)</th>
                    </tr>
                  </thead>
                  <tbody id="nutriTableBody"></tbody>
                </table>
              </div>
            </div>

            <!-- TAB 2: TCB SCANS (2 FIRST PAGES) -->
            <div class="tab-panel" id="panel-legal" role="tabpanel" aria-labelledby="tab-legal" hidden>
              <div class="tcb-scan-grid">
                <button type="button" class="tcb-scan-card" data-doc="tcb1" aria-label="Xem phóng to Trang 1 Bản tự công bố sản phẩm">
                  <div class="tcb-scan-thumb">
                    <img src="<?php echo esc_url($assets_uri . '/img/tcb-page-1.jpg'); ?>" alt="Trang 1 - Bản tự công bố sản phẩm NURA-FIX số 02/NPF/2023" />
                    <span class="tcb-zoom-pill">Xem phóng to</span>
                  </div>
                  <strong>Trang 1 - Bản tự công bố 02/NPF/2023</strong>
                </button>

                <button type="button" class="tcb-scan-card" data-doc="tcb2" aria-label="Xem phóng to Tiêu chuẩn sản phẩm nhà sản xuất">
                  <div class="tcb-scan-thumb">
                    <img src="<?php echo esc_url($assets_uri . '/img/tcb-page-20.jpg'); ?>" alt="Tiêu chuẩn sản phẩm nhà sản xuất - Manufacturer's Product Specification NURA-FIX" />
                    <span class="tcb-zoom-pill">Xem phóng to</span>
                  </div>
                  <strong>Tiêu chuẩn sản phẩm (Product Specification)</strong>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
          <path d="M0,62 C340,8 680,108 1040,42 C1260,4 1370,56 1440,48 L1440,96 L0,96 Z" fill="#FFFBF4"/>
        </svg>
      </div>
    </section>

    <!-- ========== INTERACTIVE INGREDIENT DEEP-DIVE (#ingredients) ========== -->
    <section class="product-detail detail-bg-cream" id="ingredients">
      <div class="container detail-grid detail-grid-reverse">
        <div class="detail-info reveal">
          <h2 class="detail-title">
            Khám phá từng thành phần<br />
            <span class="title-sub">trong mỗi gói NURA-FIX 3g</span>
          </h2>

          <div class="ing-switcher" role="tablist" aria-label="Chọn thành phần để xem chi tiết">
            <button type="button" class="ing-pill is-active" data-ing="gbr" role="tab" aria-selected="true">
              <span class="ing-dot dot-amber"></span> Gạo mầm
            </button>
            <button type="button" class="ing-pill" data-ing="theanine" role="tab" aria-selected="false">
              <span class="ing-dot dot-teal"></span> L-Theanine
            </button>
            <button type="button" class="ing-pill" data-ing="d3" role="tab" aria-selected="false">
              <span class="ing-dot dot-honey"></span> Vitamin D3
            </button>
          </div>

          <div class="ing-detail-box" id="ingDetailBox" aria-live="polite">
            <div class="idb-top">
              <div>
                <h3 id="idbTitle">Gạo lứt nảy mầm (Germinated Brown Rice)</h3>
                <p class="idb-subtitle" id="idbSubtitle"></p>
              </div>
            </div>
            <p class="idb-body" id="idbBody"></p>
            <ul class="idb-points" id="idbPoints"></ul>
          </div>
        </div>

        <div class="detail-visual reveal">
          <div class="amber-halo amber-halo-teal">
            <img
              id="ingVisualImg"
              src="<?php echo esc_url($assets_uri . '/img/ing-gbr.jpg'); ?>"
              alt="Gạo lứt nảy mầm giàu GABA tự nhiên"
              class="visual-rounded-img"
            />
          </div>
        </div>
      </div>

      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 96" preserveAspectRatio="none">
          <path d="M0,40 C340,104 680,0 1060,64 C1260,96 1360,44 1440,36 L1440,96 L0,96 Z" fill="#FFF5E6"/>
        </svg>
      </div>
    </section>

    <!-- ========== SERVING SUGGESTION (#usage) ========== -->
    <section class="product-detail detail-bg-apricot" id="usage">
      <div class="container detail-grid detail-grid-reverse">
        <div class="detail-info reveal">
          <h2 class="detail-title">Hướng dẫn sử dụng và Bảo quản</h2>

          <div class="usage-toggle" role="tablist" aria-label="Chọn cách dùng Nura-Fix">
            <button type="button" class="usage-btn is-active" data-usage="direct" role="tab" aria-selected="true">
              Dùng trực tiếp
            </button>
            <button type="button" class="usage-btn" data-usage="mix" role="tab" aria-selected="false">
              Pha cùng nước
            </button>
          </div>

          <ol class="prep-steps" id="usageSteps" aria-live="polite"></ol>

          <div class="dose-source-card">
            <div class="dose-single-row">
              <div class="dose-mini is-primary">
                <small>Liều dùng khuyến nghị</small>
                <strong>1 - 2 gói / ngày</strong>
                <span>Dùng sau bữa ăn · Uống trực tiếp hoặc pha với nước</span>
              </div>
              <div class="dose-mini">
                <small>Bảo quản &amp; Hạn dùng</small>
                <strong>24 tháng kể từ NSX</strong>
                <span>Để nơi khô ráo, thoáng mát, tránh ẩm và ánh nắng trực tiếp</span>
              </div>
            </div>
          </div>
        </div>

        <div class="detail-visual reveal">
          <div class="prep-photo-frame">
            <img
              src="<?php echo esc_url($assets_uri . '/img/usage-sachet.jpg'); ?>"
              alt="Bàn tay nhẹ nhàng đổ bột từ gói trắng tối giản vào ly nước ấm tạo vòng xoáy vàng kem"
            />
            <span class="prep-float pf-1">Dùng trực tiếp hoặc pha nước</span>
            <span class="prep-float pf-2">Dùng sau bữa ăn</span>
          </div>
        </div>
      </div>

      <div class="wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 84" preserveAspectRatio="none">
          <path d="M0,40 C360,92 700,4 1080,56 C1280,82 1380,32 1440,36 L1440,84 L0,84 Z" fill="#FFFBF4"/>
        </svg>
      </div>
    </section>

    <!-- ========== SCIENTIFIC REFERENCES (#faq) ========== -->
    <section class="faq-section" id="faq">
      <div class="container faq-container">
        <div class="references-box reveal">
          <h3>Tài liệu tham khảo</h3>
          <p class="tiny-note" style="margin:0 0 12px;">
            Các công trình bên dưới đề cập đến bối cảnh rối loạn đi kèm và thành phần đơn lẻ, <strong>không phải</strong> nghiên cứu lâm sàng trực tiếp trên thành phẩm NURA-FIX.
          </p>
          <ol>
            <li>University of Cambridge (2020) – <em>Learning difficulties due to poor connectivity, not specific brain regions</em>, ScienceDaily; Maximo, Cadena &amp; Kana (2014) – <em>Neuropsychology Review</em>, 24(1), 16–31.</li>
            <li>CHOP – <em>Rates of ADHD Remain High into Adulthood Among Patients with Autism</em>; EPINED study – DOI: <a href="https://doi.org/10.1002/aur.3146" target="_blank" rel="noopener noreferrer">10.1002/aur.3146</a>.</li>
            <li>Rối loạn điều hòa cảm giác / vận động ở trẻ tự kỷ – DOI: <a href="https://doi.org/10.1016/j.braindev.2007.03.002" target="_blank" rel="noopener noreferrer">10.1016/j.braindev.2007.03.002</a>; DOI: <a href="https://doi.org/10.1007/s10803-023-05948-1" target="_blank" rel="noopener noreferrer">10.1007/s10803-023-05948-1</a>; SPARK analysis – DOI: <code>10.1177/1362361323119319</code> (cần kiểm tra lại số DOI đầy đủ).</li>
            <li>Ngôn ngữ trong tự kỷ – DOI: <a href="https://doi.org/10.1007/s00702-023-02592-y" target="_blank" rel="noopener noreferrer">10.1007/s00702-023-02592-y</a>; ASHA Leader – <a href="https://leader.pubs.asha.org/doi/10.1044/leader.FTR2.22042017.54" target="_blank" rel="noopener noreferrer">10.1044/leader.FTR2.22042017.54</a>.</li>
            <li>Gạo mầm &amp; GABA – DOI: <a href="https://doi.org/10.1007/s13197-011-0232-4" target="_blank" rel="noopener noreferrer">10.1007/s13197-011-0232-4</a>; <a href="https://doi.org/10.3988/jcn.2018.14.3.291" target="_blank" rel="noopener noreferrer">10.3988/jcn.2018.14.3.291</a>; <a href="https://doi.org/10.1001/archgenpsychiatry.2011.2280" target="_blank" rel="noopener noreferrer">10.1001/archgenpsychiatry.2011.2280</a>; <a href="https://doi.org/10.1016/j.neubiorev.2012.07.005" target="_blank" rel="noopener noreferrer">10.1016/j.neubiorev.2012.07.005</a>.</li>
            <li>Vitamin D3 &amp; L-Theanine – DOI: <a href="https://doi.org/10.5772/intechopen.100055" target="_blank" rel="noopener noreferrer">10.5772/intechopen.100055</a>; <a href="https://doi.org/10.1016/j.jsbmb.2018.10.017" target="_blank" rel="noopener noreferrer">10.1016/j.jsbmb.2018.10.017</a>; <a href="https://doi.org/10.1186/s12888-024-06285-y" target="_blank" rel="noopener noreferrer">10.1186/s12888-024-06285-y</a>.</li>
          </ol>
        </div>
      </div>
    </section>

    <!-- ========== PRE-FOOTER FAMILY CUTOUT ========== -->
    <section class="prefooter-family" aria-label="Gia đình đồng hành cùng Nura-Fix">
      <div class="container prefooter-inner">
        <div class="prefooter-cta-banner reveal">
          <span class="pf-brand">NURA-FIX</span>
          <h3>Con tập trung hơn<br />Học hỏi nhanh hơn</h3>
        </div>
        <img
          src="<?php echo esc_url($assets_uri . '/img/footer-family-warm.jpg'); ?>"
          alt="Gia đình Việt Nam rạng rỡ đập tay cùng nhau trên nền kem ấm"
          class="family-cutout-img"
        />
      </div>
    </section>
  </main>

  <!-- ========== FOOTER (#contact) ========== -->
  <footer class="site-footer" id="contact">
    <div class="container footer-grid">
      <!-- Brand & Contact (Left - 4 cols) -->
      <div class="footer-brand-col">
        <div class="footer-brand-lockup">
          <a href="#home" class="footer-product-mark">NURA-<span>FIX</span></a>
          <span class="footer-brand-pipe" aria-hidden="true">|</span>
          <a href="https://www.dawnbridge.vn" target="_blank" rel="noopener noreferrer" aria-label="Dawn Bridge Vietnam">
            <img src="<?php echo esc_url($assets_uri . '/img/dawnbridge-logo-white.png'); ?>" alt="Dawn Bridge - Lift Lives, Spread Love" class="footer-logo-img" />
          </a>
        </div>

        <div class="footer-hotline-card">
          <p class="footer-hotline-label">Tổng đài CSKH</p>
          <a href="tel:0869858268" class="footer-hotline-phone">0869 858 268</a>
          <a href="mailto:cskh.dawnbridge@gmail.com" class="footer-hotline-email">cskh.dawnbridge@gmail.com</a>
        </div>

        <div class="circle-btn-row">
          <a href="https://www.dawnbridge.vn" target="_blank" rel="noopener noreferrer" class="circle-btn" aria-label="Website Dawn Bridge" title="Website chính thức">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M3 12h18M12 3c2.6 2.8 4 5.9 4 9s-1.4 6.2-4 9c-2.6-2.8-4-5.9-4-9s1.4-6.2 4-9Z" stroke="currentColor" stroke-width="2"/></svg>
          </a>
          <a href="mailto:cskh.dawnbridge@gmail.com" class="circle-btn" aria-label="Email Dawn Bridge" title="Gửi email CSKH">
            <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </a>
          <button type="button" class="circle-btn" id="openContactIconBtn" aria-label="Gửi yêu cầu tư vấn" title="Đăng ký tư vấn">
            <svg viewBox="0 0 24 24" fill="none"><path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>

      <!-- Distributor & Manufacturer Info (Middle - 5 cols) -->
      <div class="footer-info-col">
        <div class="footer-info-block">
          <h4 class="footer-col-title">Nhập Khẩu &amp; Phân Phối Tại Việt Nam</h4>
          <p class="footer-company-name">CÔNG TY TNHH THỰC PHẨM NP (NP FOOD COMPANY LIMITED)</p>
          <p class="footer-meta-line">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 18s6-4.6 6-9.5a6 6 0 1 0-12 0C4 13.4 10 18 10 18Z" stroke="currentColor" stroke-width="1.8"/><circle cx="10" cy="8.5" r="2" stroke="currentColor" stroke-width="1.8"/></svg>
            <span>Tổ 4, Quang Minh, Hà Nội, Việt Nam.</span>
          </p>
          <p class="footer-meta-line">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="2.5" y="4.5" width="15" height="11" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M6 9h3.5M6 12h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            <span>MST / TIN: 0109082378</span>
          </p>
        </div>

        <div class="footer-info-block footer-info-divider">
          <h4 class="footer-col-subtitle">Chủ Sở Hữu &amp; Sản Xuất (Malaysia)</h4>
          <p><strong>Owner:</strong> DAWN BRIDGE SDN BHD</p>
          <p class="footer-small-addr">29 &amp; 29-01, Jalan Kempas Utama 1/3, Taman Kempas Utama, 81300 Johor Bahru, Johor, Malaysia.</p>
          <p class="footer-mfg-line"><strong>Manufacturer:</strong> OMEGA HEALTH PRODUCTS SDN BHD</p>
          <p class="footer-small-addr">No. 30, Jalan Mega A, Bandar Teknologi Kajang, 43500 Semenyih, Selangor, Malaysia.</p>
        </div>
      </div>

      <!-- Certifications & QR (Right - 3 cols) -->
      <div class="footer-cert-col">
        <h4 class="footer-col-title">Chứng Nhận Quốc Tế</h4>
        <div class="footer-cert-badges">
          <div class="footer-cert-circle" title="GMP Certified Malaysia">
            <img src="<?php echo esc_url($assets_uri . '/img/cert-gmp.png'); ?>" alt="Chứng nhận GMP Malaysia" />
          </div>
          <div class="footer-cert-circle" title="MeSTI Food Safety Malaysia">
            <img src="<?php echo esc_url($assets_uri . '/img/cert-mesti.png'); ?>" alt="Chứng nhận MeSTI Malaysia" />
          </div>
          <div class="footer-cert-circle" title="Made in Malaysia">
            <img src="<?php echo esc_url($assets_uri . '/img/cert-malaysia.png'); ?>" alt="Made in Malaysia" />
          </div>
        </div>
        <div class="footer-qr-card">
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&amp;data=https://www.dawnbridge.vn" alt="QR Code Dawn Bridge" width="84" height="84" loading="lazy" />
          <span>Scan for info</span>
        </div>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>© 2026 DawnBridge Vietnam. All rights reserved.</p>
      <p class="footer-disclaimer">
        Thực phẩm này không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh.
      </p>
    </div>
  </footer>

  <!-- ========== MODAL: DOCUMENT PREVIEW ========== -->
  <div class="modal-overlay" id="docModal" role="dialog" aria-modal="true" aria-labelledby="docModalTitle" hidden>
    <div class="modal-card">
      <button type="button" class="modal-close" id="docModalClose" aria-label="Đóng cửa sổ">×</button>
      <span class="pill-badge pill-amber" id="docModalBadge">HỒ SƠ SẢN PHẨM</span>
      <h3 id="docModalTitle">Chi tiết hồ sơ</h3>
      <div id="docModalBody" class="modal-body-content"></div>
    </div>
  </div>

  <!-- ========== MODAL: CONTACT / CONSULTATION ========== -->
  <div class="modal-overlay" id="contactModal" role="dialog" aria-modal="true" aria-labelledby="contactModalTitle" hidden>
    <div class="modal-card">
      <button type="button" class="modal-close" id="contactModalClose" aria-label="Đóng biểu mẫu liên hệ">×</button>
      <span class="pill-badge pill-teal">TƯ VẤN NURA-FIX</span>
      <h3 id="contactModalTitle">Đăng ký nhận thông tin &amp; tư vấn</h3>
      <p class="modal-lead">
        Để lại thông tin liên hệ (bản demo lưu cục bộ trên trình duyệt, có thể kết nối CRM/API khi triển khai thực tế).
      </p>
      <form id="contactForm" class="contact-form" novalidate>
        <label>
          <span>Họ và tên phụ huynh / đối tác *</span>
          <input type="text" name="fullname" required placeholder="Ví dụ: Trần Minh Thu" />
        </label>
        <div class="form-row-2">
          <label>
            <span>Số điện thoại *</span>
            <input type="tel" name="phone" required placeholder="09xx xxx xxx" />
          </label>
          <label>
            <span>Nhu cầu quan tâm</span>
            <select name="topic">
              <option value="parent">Tư vấn dinh dưỡng cho bé</option>
              <option value="dossier">Tài liệu TCB &amp; kiểm nghiệm 2025</option>
              <option value="partner">Hợp tác đại lý / trung tâm trị liệu</option>
            </select>
          </label>
        </div>
        <label>
          <span>Ghi chú thêm</span>
          <textarea name="note" rows="3" placeholder="Độ tuổi của bé hoặc câu hỏi của bạn..."></textarea>
        </label>
        <button type="submit" class="btn btn-amber btn-full">Gửi yêu cầu tư vấn</button>
        <p class="form-feedback" id="formFeedback" aria-live="polite"></p>
      </form>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>
