/* ==========================================================================
   Dawn Bridge® NURA-FIX Landing Page - Data & Interactive Logic
   Verified against:
   - Nura-Fix - Gioi thieu san pham.pdf (14 pages, VN internal deck)
   - Nura-Fix - Brochure EN.pdf
   - Nura-Fix - Hop san pham (Viet Nam) 2025-04-29.pdf
   - Ho so Tu cong bo 02/NPF/2023 (000.02.19.H26-240112-0002)
   - Viet Tin Test Report 10376.2505/KQ-VTT (02/05/2025) & COA OMNF2306001
   - ING-008_L-theanine.md (evidence nuance)
   ========================================================================== */

(function () {
  'use strict';

  const ASSETS_BASE = (window.nurafixTheme && window.nurafixTheme.assetsUri)
    ? window.nurafixTheme.assetsUri.replace(/\/+$/, '')
    : 'assets';

  /* ---------------- 1. VERIFIED DATA ---------------- */

  const CHALLENGES = {
    adhd: {
      eyebrow: 'Bối cảnh khoa học · Nhóm 01/04',
      title: 'Rối loạn tăng động, giảm chú ý',
      desc: 'Tình trạng trẻ gặp khó khăn trong việc duy trì tập trung, kiểm soát hành vi bốc đồng hoặc hoạt động quá mức không phù hợp với bối cảnh. Trẻ thường dễ phân tâm, mất kiên nhẫn và khó hoàn thành nhiệm vụ.',
      rangeLabel: '30% – 80%',
      leftPct: 30,
      widthPct: 50,
      meterCaption: 'Ước tính ở trẻ tự kỷ có biểu hiện tăng động, giảm chú ý đi kèm (theo tài liệu nội bộ).',
      doiHtml: 'Nguồn trích dẫn: <a href="https://www.chop.edu/news/rates-adhd-remain-high-into-adulthood-among-patients-with-autism" target="_blank" rel="noopener noreferrer">CHOP</a> · EPINED study, DOI: <a href="https://doi.org/10.1002/aur.3146" target="_blank" rel="noopener noreferrer">10.1002/aur.3146</a>',
      impacts: [
        { head: 'Không duy trì được sự chú ý', text: 'Dễ bị xao nhãng, bỏ dở giữa chừng khi học hoặc trong buổi trị liệu.' },
        { head: 'Hành vi bốc đồng', text: 'Hành động trước khi suy nghĩ, dễ cắt lời, xô đẩy hoặc gây gián đoạn lớp học.' },
        { head: 'Khó kiểm soát hành vi', text: 'Dễ bị kích thích quá mức, khó kiềm chế cảm xúc, ảnh hưởng bầu không khí trị liệu.' },
        { head: 'Chậm tiến bộ trong can thiệp', text: 'Thiếu tập trung và ổn định khiến việc lặp lại kỹ năng khó đạt hiệu quả như mong muốn.' }
      ]
    },
    sensory: {
      eyebrow: 'Bối cảnh khoa học · Nhóm 02/04',
      title: 'Rối loạn điều hòa cảm giác',
      desc: 'Hệ thần kinh cảm giác của trẻ xử lý chưa đồng đều các thông tin từ môi trường. Trẻ có thể quá nhạy cảm (dễ kích động bởi âm thanh, ánh sáng, chạm nhẹ...) hoặc phản ứng chậm với các kích thích quan trọng.',
      rangeLabel: '60% – 95%',
      leftPct: 60,
      widthPct: 35,
      meterCaption: 'Ước tính ở trẻ tự kỷ có dấu hiệu rối loạn điều hòa cảm giác (theo tài liệu nội bộ).',
      doiHtml: 'Nguồn trích dẫn: DOI: <a href="https://doi.org/10.1016/j.braindev.2007.03.002" target="_blank" rel="noopener noreferrer">10.1016/j.braindev.2007.03.002</a>',
      impacts: [
        { head: 'Phản ứng quá mức với môi trường', text: 'Bịt tai, la hét, né tránh ánh sáng mạnh, khó chịu với chất liệu quần áo mới.' },
        { head: 'Từ chối tương tác hoặc bỏ trị liệu', text: 'Né tránh tiếp xúc vật lý như chơi cát, trò chơi vận động hay bài tập chạm.' },
        { head: 'Hành vi tự gây tổn thương', text: 'Một số trẻ tự cắn hoặc đập đầu khi quá tải kích thích cảm giác.' },
        { head: 'Khó tiếp nhận học tập – can thiệp', text: 'Ảnh hưởng đến các hoạt động có yếu tố cảm giác như viết, vận động tinh và vận động thô.' }
      ]
    },
    language: {
      eyebrow: 'Bối cảnh khoa học · Nhóm 03/04',
      title: 'Rối loạn ngôn ngữ',
      desc: 'Khó khăn trong việc hiểu ngôn ngữ (tiếp nhận) hoặc diễn đạt bằng lời (biểu đạt). Trẻ có thể chậm nói, dùng từ chưa đúng ngữ cảnh hoặc khó kết nối thành câu hoàn chỉnh.',
      rangeLabel: '70% – 90%',
      leftPct: 70,
      widthPct: 20,
      meterCaption: 'Ước tính ở trẻ tự kỷ gặp khó khăn ngôn ngữ ở mức độ khác nhau.',
      doiHtml: 'Nguồn trích dẫn: DOI: <a href="https://doi.org/10.1007/s00702-023-02592-y" target="_blank" rel="noopener noreferrer">10.1007/s00702-023-02592-y</a> · <a href="https://leader.pubs.asha.org/doi/10.1044/leader.FTR2.22042017.54" target="_blank" rel="noopener noreferrer">ASHA Leader</a>',
      impacts: [
        { head: 'Khó giao tiếp với chuyên viên trị liệu', text: 'Khó hiểu yêu cầu hoặc chưa thể diễn đạt rõ nhu cầu cơ bản của bản thân.' },
        { head: 'Tăng hành vi bùng nổ tiêu cực', text: 'Do không nói ra được cảm xúc, trẻ dễ la hét, khóc hoặc phản ứng mạnh.' },
        { head: 'Hạn chế kỹ năng xã hội', text: 'Khó hỏi – đáp tự nhiên hoặc tham gia các trò chơi phối hợp theo nhóm.' },
        { head: 'Khó theo kịp chương trình học', text: 'Ngôn ngữ là cầu nối tiếp nhận kiến thức và thể hiện năng lực của trẻ.' }
      ]
    },
    motor: {
      eyebrow: 'Bối cảnh khoa học · Nhóm 04/04',
      title: 'Rối loạn vận động',
      desc: 'Khó khăn trong thực hiện kỹ năng vận động tinh (cầm nắm, viết, cài nút) hoặc vận động thô (chạy, nhảy, leo trèo). Trẻ có thể dễ mỏi, phản xạ chậm hoặc phối hợp chưa nhịp nhàng.',
      rangeLabel: '30% – 50%',
      leftPct: 30,
      widthPct: 20,
      meterCaption: 'Ước tính ở trẻ có rối loạn phát triển (ASD, ADHD, chậm phát triển) gặp biểu hiện đi kèm.',
      doiHtml: 'Nguồn trích dẫn: DOI: <a href="https://doi.org/10.1007/s10803-023-05948-1" target="_blank" rel="noopener noreferrer">10.1007/s10803-023-05948-1</a> · SPARK: <code>10.1177/1362361323119319</code>',
      impacts: [
        { head: 'Khó khăn trong hoạt động học tập cơ bản', text: 'Cầm bút, tô màu, ngồi đúng tư thế hoặc luyện viết còn hạn chế.' },
        { head: 'Trở ngại trong buổi trị liệu vận động', text: 'Thiếu phối hợp và phản xạ chậm khiến tiến trình luyện tập cần nhiều thời gian hơn.' },
        { head: 'Ảnh hưởng kỹ năng tự phục vụ', text: 'Gặp khó khi tự mặc quần áo, cài nút, xúc ăn uống độc lập hằng ngày.' }
      ]
    }
  };

  const SYNAPSE_STATES = {
    balanced: {
      badge: 'Trạng thái: Cân bằng ổn định',
      title: 'Tín hiệu truyền êm mượt, kết nối rõ ràng',
      desc: 'Khi các chất dẫn truyền thần kinh cân bằng, thông điệp đi qua khe synapse thuận lợi để gắn vào thụ thể, tạo nền tảng sinh lý giúp các vùng chức năng não bộ phối hợp tốt hơn.',
      isImbalanced: false,
      impacts: [
        'Hỗ trợ duy trì sự tập trung và chú ý ổn định hơn',
        'Phản ứng cảm giác và hành vi hài hòa hơn với bối cảnh',
        'Thuận lợi cho phối hợp vận động tinh – thô và giao tiếp',
        'Góp phần hỗ trợ học tập và tiếp nhận trị liệu tích cực'
      ]
    },
    imbalanced: {
      badge: 'Trạng thái: Mất cân bằng',
      title: 'Tín hiệu gián đoạn, khó gắn kết thụ thể',
      desc: 'Khi chất dẫn truyền thần kinh mất cân bằng, kết nối giữa các tế bào thần kinh kém hiệu quả hơn và có thể liên quan đến nhiều khó khăn thường gặp:',
      isImbalanced: true,
      impacts: [
        'Vấn đề hành vi và điều chỉnh tâm trạng',
        'Khó khăn khi thực hiện các hành động phối hợp',
        'Tương tác xã hội và giao tiếp hạn chế hơn',
        'Khó khăn trong học tập, nhận thức, trí nhớ và sức khỏe tinh thần'
      ]
    }
  };

  const MOTOR_SKILLS = {
    jumping: {
      en: 'Jumping · Vận động thô',
      title: 'Bật nhảy & giữ thăng bằng',
      desc: 'Đòi hỏi sự phối hợp nhanh giữa hệ tiền đình, cảm giác bản thể và tín hiệu thần kinh – cơ chân để nhún, bật lên và tiếp đất an toàn.',
      svg: '<svg viewBox="0 0 64 64" fill="none"><circle cx="34" cy="14" r="5" fill="currentColor"/><path d="M24 27l10-4 10 6M34 23l-4 14 10 8M30 37l-8 10M20 53h28" stroke="currentColor" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 42l-4-6M18 30l-6-2" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" opacity="0.55"/></svg>'
    },
    crawling: {
      en: 'Crawling · Phối hợp chéo',
      title: 'Bò trườn phối hợp hai bán cầu',
      desc: 'Vận động tay – chân đối xứng kích hoạt kết nối chéo giữa hai bán cầu não, nền tảng quan trọng cho giữ thăng bằng và đọc – viết sau này.',
      svg: '<svg viewBox="0 0 64 64" fill="none"><circle cx="46" cy="24" r="5" fill="currentColor"/><path d="M18 34c8-6 18-6 24-2M42 32l4 14M20 34l-4 12M28 32l6 14M10 50h44" stroke="currentColor" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/></svg>'
    },
    throwing: {
      en: 'Throwing ball · Phối hợp tay – mắt',
      title: 'Ném bóng & ước lượng lực',
      desc: 'Kết nối thị giác, ước lượng khoảng cách và điều khiển lực cơ vai – tay – ngón để ném bóng đúng hướng về phía người đối diện.',
      svg: '<svg viewBox="0 0 64 64" fill="none"><circle cx="48" cy="16" r="6" stroke="currentColor" stroke-width="3.2"/><path d="M14 48c8-18 18-26 28-30" stroke="currentColor" stroke-width="3" stroke-dasharray="5 5" stroke-linecap="round"/><circle cx="18" cy="44" r="4.5" fill="currentColor"/><path d="M12 52h40" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" opacity="0.35"/></svg>'
    },
    eyecontact: {
      en: 'Eye contacts · Kết nối xã hội',
      title: 'Giao tiếp ánh mắt',
      desc: 'Giúp trẻ tập trung vào biểu cảm khuôn mặt người nói, tiếp nhận tín hiệu giao tiếp không lời và duy trì kết nối cảm xúc với ba mẹ.',
      svg: '<svg viewBox="0 0 64 64" fill="none"><path d="M8 32s9-14 24-14 24 14 24 14-9 14-24 14S8 32 8 32Z" stroke="currentColor" stroke-width="3.4" stroke-linejoin="round"/><circle cx="32" cy="32" r="7" fill="currentColor" opacity="0.22" stroke="currentColor" stroke-width="3"/><circle cx="32" cy="32" r="3" fill="currentColor"/></svg>'
    },
    gesture: {
      en: 'Hand gesture · Vận động tinh',
      title: 'Cử chỉ tay & chỉ trỏ biểu đạt',
      desc: 'Phối hợp các nhóm cơ nhỏ ở cổ tay – ngón tay để vẫy chào, chỉ vào vật muốn nói hoặc cầm nắm đồ vật chính xác hơn.',
      svg: '<svg viewBox="0 0 64 64" fill="none"><path d="M24 34V18a3 3 0 0 1 6 0v12m0-6a3 3 0 0 1 6 0v8m0-5a3 3 0 0 1 6 0v14c0 8-5.5 13-13 13h-3c-7 0-12-5-12-12v-7a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>'
    }
  };

  const FREEFROM_ITEMS = [
    { label: 'chất bảo quản', title: 'Không chất bảo quản', desc: 'Bảo quản tự nhiên nhờ công thức bột khô và đóng gói màng nhôm từng gói 3g kín ẩm (No preservative).' },
    { label: 'phẩm màu', title: 'Không phẩm màu nhân tạo', desc: 'Giữ màu sắc tự nhiên từ nguyên liệu nền thực vật, không thêm chất tạo màu tổng hợp (No colouring).' },
    { label: 'hương liệu', title: 'Không hương liệu tổng hợp', desc: 'Không bổ sung hương liệu nhân tạo để giảm nguy cơ kích ứng mùi vị ở trẻ nhạy cảm cảm giác (No flavouring).' },
    { label: 'đường sucrose', title: 'Không đường sucrose bổ sung', desc: 'Sử dụng Isomalt thay cho đường mía tinh luyện (No added sucrose). Đường tổng tự nhiên là 0,1g / gói 3g.' },
    { label: 'Gluten', title: 'Không chứa Gluten', desc: 'Phù hợp cho trẻ đang áp dụng chế độ ăn hạn chế đạm lúa mì, lúa mạch (Gluten free).' },
    { label: 'Lactose', title: 'Không chứa Lactose', desc: 'Dịu nhẹ hơn với trẻ nhạy cảm hoặc bất dung nạp đường sữa (Lactose free).' },
    { label: 'đậu nành', title: 'Không chứa đậu nành', desc: 'Không sử dụng nguồn đạm hay phụ gia từ đậu nành (Soy free).' },
    { label: 'sữa động vật', title: 'Không sữa động vật', desc: 'Không chứa thành phần từ sữa bò/động vật, phù hợp chế độ kiêng Casein/Dairy (Dairy free).' }
  ];

  const NUTRITION_ROWS = [
    { name: 'Năng lượng (Energy)', per100: '343 kcal (1.441 kJ)', per3: '10 kcal (43 kJ)', hi: true },
    { name: 'Chất béo (Fat)', per100: '1,2 g', per3: '0,04 g' },
    { name: 'Carbohydrate', per100: '58,4 g', per3: '1,8 g' },
    { name: 'Đường tổng (Total Sugars)*', per100: '4,1 g', per3: '0,1 g' },
    { name: 'Chất đạm (Protein)', per100: '24,7 g', per3: '0,7 g' },
    { name: 'Natri (Sodium)', per100: '12,2 mg', per3: '0,4 mg' },
    { name: 'Vitamin D3', per100: '33.333 IU', per3: '1.000 IU', hi: true }
  ];

  const INGREDIENTS_DEEP = {
    gbr: {
      title: 'Gạo lứt nảy mầm (Germinated Brown Rice)',
      subtitle: '',
      img: `${ASSETS_BASE}/img/ing-gbr.jpg`,
      imgAlt: 'Gạo lứt nảy mầm giàu GABA tự nhiên',
      body: 'Gạo lứt sau quá trình nảy mầm có hàm lượng dưỡng chất và γ-aminobutyric acid (GABA) tự nhiên cao hơn gạo thông thường. Thành phần này đóng vai trò nền thực vật dịu nhẹ, hỗ trợ thư giãn và giấc ngủ.',
      points: [
        'Hỗ trợ cảm giác thư giãn, giảm căng thẳng nhẹ trước giờ học',
        'Thân thiện tiêu hóa, không chứa gluten, sữa động vật hay đậu nành',
        'Tạo nền vị ngũ cốc tự nhiên giúp trẻ dễ tiếp nhận khi ăn trực tiếp hoặc pha nước'
      ]
    },
    theanine: {
      title: 'L-Theanine',
      subtitle: 'Axit amin tự nhiên từ lá trà xanh · Tỉnh táo thư giãn',
      img: `${ASSETS_BASE}/img/ing-theanine.jpg`,
      imgAlt: 'Lá trà xanh và tinh chất L-Theanine tự nhiên',
      body: 'L-theanine (γ-glutamylethylamide) là axit amin không cấu tạo protein thường gặp trong lá trà xanh. Được quan tâm rộng rãi vì liên quan đến cảm giác thư thái, tỉnh táo nhẹ nhàng mà không gây buồn ngủ.',
      points: [
        'Liên quan đến hoạt động sóng não alpha (thư giãn trong tỉnh táo)',
        'Hỗ trợ giảm căng thẳng nhẹ và duy trì sự chú ý khi học tập',
        'Tách biệt với trà chứa caffeine, không có tác dụng kích thích mạnh của caffeine'
      ]
    },
    d3: {
      title: 'Vitamin D3 (Cholecalciferol)',
      subtitle: 'Vi chất thiết yếu cho xương, miễn dịch & hệ thần kinh – cơ',
      img: `${ASSETS_BASE}/img/ing-d3.jpg`,
      imgAlt: 'Nguồn thực phẩm giàu Vitamin D3 thiết yếu',
      body: 'Ngoài vai trò quen thuộc giúp hấp thu canxi cho xương và răng chắc khỏe, Vitamin D3 tham gia nhiều quá trình sinh học trong hệ thần kinh trung ương, độ dẻo khớp thần kinh và điều phối thần kinh – cơ.',
      points: [
        'Cung cấp 1.000 IU / khẩu phần 3g (tương đương 33.333 IU / 100g)',
        'Hỗ trợ duy trì hoạt động bình thường của cơ bắp và hệ miễn dịch',
        'Góp phần bổ sung dự trữ Vitamin D cho trẻ ít tiếp xúc ánh nắng mặt trời'
      ]
    }
  };

  const USAGE_MODES = {
    direct: [
      { title: 'Chuẩn bị gói NURA-FIX 3g sau bữa ăn', text: 'Liều dùng khuyến nghị 1 - 2 gói mỗi ngày sau bữa ăn.' },
      { title: 'Xé nhẹ đầu gói màng nhôm', text: 'Giữ sạch tay và kiểm tra gói nguyên vẹn, bột khô tơi, không vón ẩm.' },
      { title: 'Đổ từ từ vào miệng để thưởng thức', text: 'Có thể chia làm 2 - 3 ngụm nhỏ để bé dễ nuốt và tránh sặc; có thể nhấp thêm một chút nước lọc nếu cần.' }
    ],
    mix: [
      { title: 'Chuẩn bị nước sạch vừa đủ', text: 'Dùng khoảng 50 - 150 ml nước ấm (50 - 60°C) hoặc nước lọc tùy khẩu vị của bé.' },
      { title: 'Đổ 1 gói bột NURA-FIX (3g) vào ly', text: 'Thực hiện sau bữa ăn để cơ thể dễ hấp thu và êm dịu với dạ dày trẻ.' },
      { title: 'Khuấy đều & dùng ngay', text: 'Khuấy tan hoàn toàn bột trong nước rồi cho bé uống ngay khi còn ấm/mát dịu.' }
    ]
  };

  const DOC_MODALS = {
    tcb1: {
      badge: 'HỒ SƠ CÔNG BỐ · TRANG 1',
      title: 'Bản tự công bố sản phẩm số 02/NPF/2023',
      html: `<img src="${ASSETS_BASE}/img/tcb-page-1.jpg" alt="Trang 1 - Bản tự công bố sản phẩm NURA-FIX số 02/NPF/2023" class="modal-scan-img" />`
    },
    tcb2: {
      badge: 'HỒ SƠ CÔNG BỐ · TIÊU CHUẨN SẢN PHẨM',
      title: "Manufacturer's Product Specification - NURA-FIX",
      html: `<img src="${ASSETS_BASE}/img/tcb-page-20.jpg" alt="Tiêu chuẩn sản phẩm nhà sản xuất NURA-FIX" class="modal-scan-img" />`
    }
  };

  /* ---------------- 2. HEADER & MOBILE DRAWER ---------------- */
  const header = document.getElementById('siteHeader');
  const menuToggle = document.getElementById('menuToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const navLinks = Array.from(document.querySelectorAll('.nav-link[href^="#"]'));

  const onScroll = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
    // Scroll-spy active nav link
    const scrollPos = window.scrollY + 130;
    let current = '#home';
    navLinks.forEach((link) => {
      const id = link.getAttribute('href');
      const sec = document.querySelector(id);
      if (sec && sec.offsetTop <= scrollPos) current = id;
    });
    navLinks.forEach((link) => {
      link.classList.toggle('active', link.getAttribute('href') === current);
    });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('is-open');
      menuToggle.classList.toggle('is-open', open);
      menuToggle.setAttribute('aria-expanded', String(open));
      mobileDrawer.setAttribute('aria-hidden', String(!open));
    });
    mobileDrawer.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => {
        mobileDrawer.classList.remove('is-open');
        menuToggle.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
        mobileDrawer.setAttribute('aria-hidden', 'true');
      });
    });
  }

  /* ---------------- 3. HERO CAROUSEL ---------------- */
  const heroEl = document.getElementById('home');
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = Array.from(document.querySelectorAll('.hero-dot'));
  const heroPauseBtn = document.getElementById('heroPause');
  let activeSlide = 0;
  let slideTimer = null;
  let isUserPaused = false;
  let isHoverPaused = false;

  function goToSlide(idx) {
    activeSlide = (idx + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle('is-active', i === activeSlide));
    dots.forEach((d, i) => {
      d.classList.toggle('is-active', i === activeSlide);
      d.setAttribute('aria-selected', String(i === activeSlide));
    });
  }
  function stopAutoSlide() {
    clearInterval(slideTimer);
    slideTimer = null;
  }
  function startAutoSlide() {
    stopAutoSlide();
    if (isUserPaused || isHoverPaused) return;
    slideTimer = setInterval(() => goToSlide(activeSlide + 1), 7200);
  }
  function updatePauseUI() {
    if (!heroPauseBtn) return;
    heroPauseBtn.classList.toggle('is-paused', isUserPaused);
    heroPauseBtn.setAttribute('aria-pressed', String(isUserPaused));
    heroPauseBtn.setAttribute('aria-label', isUserPaused ? 'Tiếp tục chuyển slide' : 'Tạm dừng chuyển slide');
    const pIcon = heroPauseBtn.querySelector('.icon-pause');
    const plIcon = heroPauseBtn.querySelector('.icon-play');
    if (pIcon) pIcon.style.display = isUserPaused ? 'none' : '';
    if (plIcon) plIcon.style.display = isUserPaused ? '' : 'none';
  }

  heroPauseBtn?.addEventListener('click', () => {
    isUserPaused = !isUserPaused;
    updatePauseUI();
    if (isUserPaused) stopAutoSlide();
    else startAutoSlide();
  });
  heroEl?.addEventListener('mouseenter', () => {
    isHoverPaused = true;
    stopAutoSlide();
  });
  heroEl?.addEventListener('mouseleave', () => {
    isHoverPaused = false;
    startAutoSlide();
  });
  document.getElementById('heroPrev')?.addEventListener('click', () => { goToSlide(activeSlide - 1); startAutoSlide(); });
  document.getElementById('heroNext')?.addEventListener('click', () => { goToSlide(activeSlide + 1); startAutoSlide(); });
  dots.forEach((dot) => {
    dot.addEventListener('click', () => {
      goToSlide(Number(dot.dataset.goto));
      startAutoSlide();
    });
  });
  startAutoSlide();

  /* ---------------- 4. 4 CO-OCCURRING CHALLENGES ---------------- */
  const chTabs = Array.from(document.querySelectorAll('.ch-tab'));
  function renderChallenge(key) {
    const data = CHALLENGES[key];
    if (!data) return;
    document.getElementById('cpEyebrow').textContent = data.eyebrow;
    document.getElementById('cpTitle').textContent = data.title;
    document.getElementById('cpDesc').textContent = data.desc;
    document.getElementById('cpRangeLabel').textContent = data.rangeLabel;
    const fill = document.getElementById('cpMeterFill');
    fill.style.left = data.leftPct + '%';
    fill.style.width = data.widthPct + '%';
    document.getElementById('cpMeterCaption').textContent = data.meterCaption;
    document.getElementById('cpDoi').innerHTML = data.doiHtml;
    const list = document.getElementById('cpImpactList');
    list.innerHTML = data.impacts.map((imp, i) => `
      <li>
        <span class="cp-impact-idx">${i + 1}</span>
        <div>
          <strong>${imp.head}</strong>
          <span class="cp-imp-text">${imp.text}</span>
        </div>
      </li>
    `).join('');
  }
  chTabs.forEach((btn) => {
    btn.addEventListener('click', () => {
      chTabs.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });
      renderChallenge(btn.dataset.challenge);
    });
  });
  renderChallenge('adhd');

  /* ---------------- 5. SYNAPSE SIMULATOR ---------------- */
  const synBtns = Array.from(document.querySelectorAll('.syn-btn'));
  function renderSynapse(state) {
    const s = SYNAPSE_STATES[state];
    const stage = document.getElementById('synapseStage');
    const badge = document.getElementById('synStatusBadge');
    const impacts = document.getElementById('synImpacts');
    stage.classList.toggle('is-balanced', !s.isImbalanced);
    stage.classList.toggle('is-imbalanced', s.isImbalanced);
    badge.classList.toggle('is-imbalanced', s.isImbalanced);
    impacts.classList.toggle('is-imbalanced', s.isImbalanced);
    badge.textContent = s.badge;
    document.getElementById('synTitle').textContent = s.title;
    document.getElementById('synDesc').textContent = s.desc;
    impacts.innerHTML = s.impacts.map((txt) => `
      <li><span class="imp-dot">${s.isImbalanced ? '!' : '✓'}</span><span>${txt}</span></li>
    `).join('');
  }
  synBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      synBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });
      renderSynapse(btn.dataset.state);
    });
  });
  renderSynapse('balanced');

  /* ---------------- 6. MOTOR SKILLS EXPLORER ---------------- */
  const motorBtns = Array.from(document.querySelectorAll('.motor-pill'));
  function renderMotor(key) {
    const m = MOTOR_SKILLS[key];
    document.getElementById('motorIconStage').innerHTML = m.svg;
    document.getElementById('motorEn').textContent = m.en;
    document.getElementById('motorTitle').textContent = m.title;
    document.getElementById('motorDesc').textContent = m.desc;
  }
  motorBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      motorBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });
      renderMotor(btn.dataset.motor);
    });
  });
  renderMotor('jumping');

  /* ---------------- 7. ORBITAL 8-FREE ---------------- */
  const orbitalStage = document.getElementById('orbitalStage');
  const orbitalNodes = document.getElementById('orbitalNodes');
  let activeOrbitalIdx = 0;

  function selectOrbitalNode(i) {
    activeOrbitalIdx = i;
    const item = FREEFROM_ITEMS[i];
    document.getElementById('odcBadge').textContent = '✓';
    document.getElementById('odcTitle').textContent = item.title;
    document.getElementById('odcDesc').textContent = item.desc;
    Array.from(orbitalNodes.querySelectorAll('.orbital-node')).forEach((el, idx) => {
      el.classList.toggle('is-active', idx === i);
      el.setAttribute('aria-pressed', String(idx === i));
    });
  }

  function renderOrbital() {
    const stageW = orbitalStage.clientWidth || 640;
    const radius = stageW * 0.365;
    orbitalNodes.innerHTML = '';

    FREEFROM_ITEMS.forEach((item, i) => {
      const angle = (-Math.PI / 2) + (i * (2 * Math.PI / FREEFROM_ITEMS.length));
      const x = Math.cos(angle) * radius;
      const y = Math.sin(angle) * radius;
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'orbital-node';
      btn.style.transform = `translate(${x.toFixed(1)}px, ${y.toFixed(1)}px)`;
      btn.innerHTML = `<span class="on-no">KHÔNG</span><strong>${item.label}</strong>`;
      btn.addEventListener('click', () => selectOrbitalNode(i));
      orbitalNodes.appendChild(btn);
    });
    selectOrbitalNode(activeOrbitalIdx);
  }

  window.addEventListener('resize', () => {
    clearTimeout(window.__orbResize);
    window.__orbResize = setTimeout(() => renderOrbital(), 140);
  });
  renderOrbital();

  /* ---------------- 8. 3-TAB PRODUCT SPEC & NUTRITION TABLE ---------------- */
  const tabBtns = Array.from(document.querySelectorAll('.tab-btn'));
  const tabPanels = Array.from(document.querySelectorAll('.tab-panel'));
  tabBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('aria-controls');
      tabBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });
      tabPanels.forEach((p) => {
        const active = p.id === target;
        p.classList.toggle('is-active', active);
        p.hidden = !active;
      });
    });
  });

  document.getElementById('nutriTableBody').innerHTML = NUTRITION_ROWS.map((r) => `
    <tr class="${r.hi ? 'is-highlight' : ''}">
      <td>${r.name}</td>
      <td class="col-100g">${r.per100}</td>
      <td class="col-serving">${r.per3}</td>
    </tr>
  `).join('');

  const nutriTable = document.getElementById('nutriTable');
  const unitPills = Array.from(document.querySelectorAll('.unit-pill'));
  unitPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      unitPills.forEach((p) => p.classList.toggle('is-active', p === pill));
      nutriTable.dataset.mode = pill.dataset.unit;
    });
  });

  /* ---------------- 9. INGREDIENT DEEP-DIVE ---------------- */
  const ingPills = Array.from(document.querySelectorAll('.ing-pill'));
  const ingVisualImg = document.getElementById('ingVisualImg');
  function renderIngredient(key, animate = true) {
    const d = INGREDIENTS_DEEP[key];
    if (!d) return;
    document.getElementById('idbTitle').textContent = d.title;
    const subEl = document.getElementById('idbSubtitle');
    subEl.textContent = d.subtitle;
    subEl.style.display = d.subtitle ? '' : 'none';
    document.getElementById('idbBody').textContent = d.body;
    document.getElementById('idbPoints').innerHTML = d.points.map((pt) => `<li>${pt}</li>`).join('');
    if (ingVisualImg && d.img) {
      if (animate) {
        ingVisualImg.classList.add('is-swapping');
        setTimeout(() => {
          ingVisualImg.src = d.img;
          ingVisualImg.alt = d.imgAlt || d.title;
          ingVisualImg.classList.remove('is-swapping');
        }, 120);
      } else {
        ingVisualImg.src = d.img;
        ingVisualImg.alt = d.imgAlt || d.title;
      }
    }
  }
  ingPills.forEach((btn) => {
    btn.addEventListener('click', () => {
      ingPills.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });
      renderIngredient(btn.dataset.ing, true);
    });
  });
  renderIngredient('gbr', false);

  /* ---------------- 10. USAGE TOGGLE ---------------- */
  const usageBtns = Array.from(document.querySelectorAll('.usage-btn'));
  function renderUsage(mode) {
    const steps = USAGE_MODES[mode];
    document.getElementById('usageSteps').innerHTML = steps.map((s, i) => `
      <li>
        <span class="step-num">${i + 1}</span>
        <div>
          <strong>${s.title}</strong>
          <p>${s.text}</p>
        </div>
      </li>
    `).join('');
  }
  usageBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      usageBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', String(active));
      });
      renderUsage(btn.dataset.usage);
    });
  });
  renderUsage('direct');

  /* ---------------- 11. FAQ ACCORDION ---------------- */
  document.querySelectorAll('.faq-q').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const answer = item.querySelector('.faq-a');
      const isOpen = item.classList.contains('is-open');
      document.querySelectorAll('.faq-item').forEach((other) => {
        other.classList.remove('is-open');
        other.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
        other.querySelector('.faq-a').style.maxHeight = '0px';
      });
      if (!isOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });

  /* ---------------- 13. MODALS & CONTACT FORM ---------------- */
  const docModal = document.getElementById('docModal');
  const contactModal = document.getElementById('contactModal');

  function openModal(el) {
    el.hidden = false;
    document.body.style.overflow = 'hidden';
  }
  function closeModal(el) {
    el.hidden = true;
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-doc]').forEach((card) => {
    card.addEventListener('click', () => {
      const data = DOC_MODALS[card.dataset.doc];
      if (!data) return;
      document.getElementById('docModalBadge').textContent = data.badge;
      document.getElementById('docModalTitle').textContent = data.title;
      document.getElementById('docModalBody').innerHTML = data.html;
      openModal(docModal);
    });
  });

  document.getElementById('docModalClose')?.addEventListener('click', () => closeModal(docModal));
  document.getElementById('contactModalClose')?.addEventListener('click', () => closeModal(contactModal));

  ['openContactModalBtn', 'openContactIconBtn', 'openContactAudBtn'].forEach((id) => {
    document.getElementById(id)?.addEventListener('click', () => openModal(contactModal));
  });

  [docModal, contactModal].forEach((overlay) => {
    overlay?.addEventListener('click', (e) => {
      if (e.target === overlay) closeModal(overlay);
    });
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (!docModal.hidden) closeModal(docModal);
      if (!contactModal.hidden) closeModal(contactModal);
    }
  });

  const contactForm = document.getElementById('contactForm');
  const formFeedback = document.getElementById('formFeedback');
  contactForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    const fd = new FormData(contactForm);
    const fullname = String(fd.get('fullname') || '').trim();
    const phone = String(fd.get('phone') || '').trim();
    if (!fullname || !phone) {
      formFeedback.style.color = '#C93B37';
      formFeedback.textContent = 'Vui lòng nhập đầy đủ họ tên và số điện thoại.';
      return;
    }
    const payload = {
      fullname,
      phone,
      topic: String(fd.get('topic') || 'parent'),
      note: String(fd.get('note') || '').trim(),
      createdAt: new Date().toISOString()
    };
    try {
      const list = JSON.parse(localStorage.getItem('nurafix_demo_leads') || '[]');
      list.push(payload);
      localStorage.setItem('nurafix_demo_leads', JSON.stringify(list));
    } catch (_) { /* ignore storage restrictions */ }

    formFeedback.style.color = '#1D8A7B';
    formFeedback.textContent = `Cảm ơn ${fullname}! Thông tin đã được ghi nhận (bản demo cục bộ trên trình duyệt).`;
    contactForm.reset();
  });

  /* ---------------- 14. SCROLL REVEAL ---------------- */
  const revealEls = Array.from(document.querySelectorAll('.reveal'));
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }
})();
